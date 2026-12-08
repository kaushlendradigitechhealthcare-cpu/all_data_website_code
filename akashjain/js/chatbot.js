// Floating chat widget: quick actions + simple keyword answers (no external API).
(function () {
    'use strict';
    var cfg = window.NC_CHAT || {};
    var root = document.getElementById('nc-chat');
    if (!root) return;

    var toggle = document.getElementById('nc-chat-toggle');
    var panel = document.getElementById('nc-chat-panel');
    var log = document.getElementById('nc-chat-log');
    var form = document.getElementById('nc-chat-form');
    var input = document.getElementById('nc-chat-input');
    var quick = document.getElementById('nc-chat-quick');
    var wa = document.getElementById('nc-chat-wa');
    var greeted = false;
    var servicesPromise = null;

    var waHref = 'https://wa.me/' + encodeURIComponent(cfg.whatsapp || '') +
        '?text=' + encodeURIComponent('Hello ' + (cfg.doctor || '') + ', I would like to book an appointment.');
    if (wa) wa.href = waHref;

    var links = {
        book: { label: 'Book online', href: 'contact.php' },
        call: { label: 'Call ' + (cfg.phone || ''), href: 'tel:' + (cfg.phoneTel || '') },
        wa: { label: 'WhatsApp us', href: waHref, blank: true },
        mail: { label: 'Email us', href: 'mailto:' + (cfg.email || '') },
        services: { label: 'All services', href: 'services.php' }
    };

    function scroll() { log.scrollTop = log.scrollHeight; }

    function say(text, who) {
        var d = document.createElement('div');
        d.className = 'nc-msg nc-msg--' + (who || 'bot');
        d.textContent = text;
        log.appendChild(d);
        scroll();
    }

    function chips(list) {
        var wrap = document.createElement('div');
        wrap.className = 'nc-chips';
        list.forEach(function (l) {
            var a = document.createElement('a');
            a.className = 'nc-chip';
            a.href = l.href;
            a.textContent = l.label;
            if (l.blank) { a.target = '_blank'; a.rel = 'noopener'; }
            wrap.appendChild(a);
        });
        log.appendChild(wrap);
        scroll();
    }

    function loadServices() {
        if (!servicesPromise) {
            servicesPromise = fetch('services-api.php')
                .then(function (r) { return r.json(); })
                .then(function (d) { return (d && d.success && d.services) ? d.services : []; })
                .catch(function () { return []; });
        }
        return servicesPromise;
    }

    function serviceLink(s) {
        return { label: s.name, href: 'service-single.php?slug=' + encodeURIComponent(s.slug) };
    }

    function showServices() {
        loadServices().then(function (list) {
            if (!list.length) {
                say('You can see everything we offer on our services page.');
                chips([links.services]);
                return;
            }
            say('Here are our services. Tap one to read more:');
            chips(list.map(serviceLink).concat([links.services]));
        });
    }

    var actions = {
        appointment: function () {
            say('You can book an appointment with ' + cfg.doctor + ' online, or call or message us.');
            chips([links.book, links.call, links.wa]);
        },
        contact: function () {
            say('Phone: ' + cfg.phone + (cfg.email ? '\nEmail: ' + cfg.email : '') + (cfg.hours ? '\nTimings: ' + cfg.hours : ''));
            chips([links.call, links.wa, links.mail]);
        },
        services: showServices
    };

    function answer(q) {
        var t = q.toLowerCase();
        if (/emergenc|urgent|severe|unconscious|chest pain|can'?t breathe/.test(t)) {
            say('This sounds urgent. Please call 112 or go to the nearest hospital right away.');
            return;
        }
        if (/appoint|book|consult|visit|slot/.test(t)) { actions.appointment(); return; }
        if (/phone|call|number|contact|email|mail/.test(t)) { actions.contact(); return; }
        if (/whats/.test(t)) { say('Message us on WhatsApp:'); chips([links.wa]); return; }
        if (/time|timing|hour|open|close|when/.test(t)) {
            say(cfg.hours ? 'Our clinic timings: ' + cfg.hours : 'Please call us to confirm current timings.');
            chips([links.call, links.book]);
            return;
        }
        if (/address|location|where|direction|map|reach/.test(t)) {
            say(cfg.address ? cfg.address : 'You will find our address and map on the contact page.');
            chips([links.book]);
            return;
        }
        if (/fee|cost|price|charge|rate/.test(t)) {
            say('Fees depend on the consultation and tests needed. Please call or message us and we will guide you.');
            chips([links.call, links.wa]);
            return;
        }
        if (/service|treat|what do you|offer/.test(t)) { showServices(); return; }

        loadServices().then(function (list) {
            var words = t.split(/[^a-z0-9]+/).filter(function (w) { return w.length > 3; });
            var hits = list.filter(function (s) {
                var n = (s.name || '').toLowerCase();
                return words.some(function (w) { return n.indexOf(w) !== -1; });
            });
            if (hits.length) {
                say('These pages may help:');
                chips(hits.slice(0, 4).map(serviceLink));
            } else {
                say('I am not sure about that one. Our team can answer it directly:');
                chips([links.wa, links.call, links.book]);
            }
        });
    }

    function openPanel() {
        root.classList.add('is-open');
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        if (!greeted) {
            greeted = true;
            say('Hello! I am the ' + cfg.brand + ' assistant. How can I help you today?');
        }
        input.focus();
    }

    function closePanel() {
        root.classList.remove('is-open');
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
    }

    toggle.addEventListener('click', function () {
        if (panel.hidden) openPanel(); else closePanel();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.hidden) closePanel();
    });

    quick.addEventListener('click', function (e) {
        var b = e.target.closest('button[data-action]');
        if (!b) return;
        say(b.textContent, 'user');
        actions[b.getAttribute('data-action')]();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var q = input.value.trim();
        if (!q) return;
        say(q, 'user');
        input.value = '';
        answer(q);
    });
})();
