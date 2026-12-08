/* Online consultation: slots by date, then pay first (Razorpay), then confirm. */
(function () {
    'use strict';
    var form = document.getElementById('consultForm');
    if (!form) { return; }

    var timeSel = document.getElementById('cfTime');
    var msg = document.getElementById('cfMsg');
    var payBtn = document.getElementById('cfPay');
    var payLabel = payBtn.querySelector('span');
    var payLabelText = payLabel.textContent;
    var allowedDays = (form.dataset.days || '').split(',').map(Number);   // 1=Mon..7=Sun
    var busy = false;

    function show(text, type) { msg.textContent = text || ''; msg.className = 'cf-msg ' + (type || ''); }
    function setBusy(state, label) {
        busy = state; payBtn.disabled = state;
        payLabel.textContent = state ? (label || 'Please wait...') : payLabelText;
    }
    function post(url, data) {
        return fetch(url, { method: 'POST', body: data, credentials: 'same-origin' })
            .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Unexpected server reply.' }; }); });
    }

    // ---- slots -------------------------------------------------
    function isoDow(dateStr) { var d = new Date(dateStr + 'T00:00:00'); return d.getDay() === 0 ? 7 : d.getDay(); }

    function loadSlots() {
        var date = form.elements.preferred_date.value;
        timeSel.innerHTML = '<option value="">Pick a date first</option>'; timeSel.disabled = true;
        if (!date) { return; }
        if (allowedDays.indexOf(isoDow(date)) === -1) { show('The doctor is not available on that day. Please pick another date.', 'err'); return; }
        show('');
        timeSel.innerHTML = '<option value="">Loading...</option>';
        fetch('consultation-slots.php?date=' + encodeURIComponent(date), { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!res.ok || !res.day_ok) { timeSel.innerHTML = '<option value="">Not available</option>'; show('No slots on that date. Please pick another.', 'err'); return; }
                var free = res.slots.filter(function (s) { return s.available; });
                if (!free.length) { timeSel.innerHTML = '<option value="">Fully booked</option>'; show('All slots are booked for that date. Please pick another date.', 'err'); return; }
                var html = '<option value="">Select a time</option>';
                res.slots.forEach(function (s) {
                    html += '<option value="' + s.time + '"' + (s.available ? '' : ' disabled') + '>' + s.time + (s.available ? '' : ' (booked)') + '</option>';
                });
                timeSel.innerHTML = html; timeSel.disabled = false;
            })
            .catch(function () { timeSel.innerHTML = '<option value="">Error</option>'; show('Could not load time slots. Please refresh.', 'err'); });
    }
    form.elements.preferred_date.addEventListener('change', loadSlots);

    form.addEventListener('input', function (e) { e.target.classList.remove('cf-bad'); });
    form.addEventListener('change', function (e) { e.target.classList.remove('cf-bad'); });

    // ---- validation --------------------------------------------
    function validate() {
        var bad = null;
        ['patient_name', 'phone', 'email', 'preferred_date', 'preferred_time', 'concern'].forEach(function (n) {
            var el = form.elements[n]; el.classList.remove('cf-bad');
            if (!el.value.trim()) { el.classList.add('cf-bad'); bad = bad || el; }
        });
        if (bad) { show('Please fill in the highlighted fields.', 'err'); bad.focus(); return false; }
        if (!/^\S+@\S+\.\S+$/.test(form.elements.email.value)) { form.elements.email.classList.add('cf-bad'); show('Please enter a valid email address.', 'err'); return false; }
        var digits = form.elements.phone.value.replace(/\D/g, '');
        if (digits.length < 10) { form.elements.phone.classList.add('cf-bad'); show('Please enter a valid mobile number.', 'err'); return false; }
        if (!form.elements.consent.checked) { show('Please tick the box to accept the terms.', 'err'); return false; }
        return true;
    }

    // ---- pay, then verify --------------------------------------
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (busy || !validate()) { return; }
        show(''); setBusy(true, 'Preparing secure payment...');

        post('consultation-create.php', new FormData(form)).then(function (res) {
            if (!res.ok) {
                setBusy(false); show(res.error || 'Could not start the payment.', 'err');
                if (res.refresh_slots) { loadSlots(); }
                return;
            }
            if (typeof Razorpay === 'undefined') { setBusy(false); show('Payment window could not load. Please check your internet and try again.', 'err'); return; }

            var rz = new Razorpay({
                key: res.key, amount: res.amount, currency: res.currency, order_id: res.order_id,
                name: 'NephroCare', description: 'Online consultation with ' + res.doctor + ' (' + res.ref + ')',
                prefill: { name: res.name, email: res.email, contact: res.contact },
                theme: { color: '#008E7E' },
                modal: { ondismiss: function () { setBusy(false); show('Payment was not completed. Your slot is held for 15 minutes - click the button to try again.', 'err'); } },
                handler: function (r) {
                    setBusy(true, 'Confirming your booking...');
                    var d = new FormData();
                    d.append('razorpay_order_id', r.razorpay_order_id);
                    d.append('razorpay_payment_id', r.razorpay_payment_id);
                    d.append('razorpay_signature', r.razorpay_signature);
                    post('consultation-verify.php', d).then(function (v) {
                        if (v.ok) { window.location.href = v.redirect; }
                        else { setBusy(false); show(v.error || 'Could not confirm the booking.', 'err'); }
                    }).catch(function () { setBusy(false); show('Network problem while confirming. Do not pay again - please contact us with your payment ID ' + r.razorpay_payment_id + '.', 'err'); });
                }
            });
            rz.on('payment.failed', function (r) { setBusy(false); show((r.error && r.error.description) || 'Payment failed. Please try again.', 'err'); });
            rz.open();
        }).catch(function () { setBusy(false); show('Network error. Please try again.', 'err'); });
    });
})();
