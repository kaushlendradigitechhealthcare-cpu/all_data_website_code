<?php
require_once __DIR__ . '/admin/includes/consultation.php';
consult_ensure_tables();

$pageTitle = 'Online Consultation with Dr. Akash Jain | Book & Pay Online - NephroCare';
$pageDesc  = 'Consult nephrologist Dr. Akash Jain online from home. Choose a slot, pay securely and get instant confirmation on email, WhatsApp and SMS.';

$cs       = consult_settings();
$fee      = consult_fee();
$open     = $cs['enabled'] === '1';
$ready    = consult_razorpay_ready();
$slotsAll = consult_slot_list();
$days     = array_map('intval', array_filter(explode(',', $cs['available_days']), 'strlen'));
$minDate  = date('Y-m-d');
$maxDate  = date('Y-m-d', strtotime('+' . (int) $cs['advance_days'] . ' days'));
$dayNames = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
$daysText = implode(', ', array_map(fn($d) => $dayNames[$d] ?? '', $days));

$extraHead = '<link rel="stylesheet" href="css/consultation.css?v=1">';
$extraScripts = '<script src="https://checkout.razorpay.com/v1/checkout.js"></script>'
              . '<script src="js/consultation.js?v=1"></script>';

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<section class="consult-page">
  <div class="container">
    <div class="consult-card">

      <!-- Left: info -->
      <aside class="consult-info">
        <span class="consult-badge"><i class="fa-solid fa-video"></i> Online Consultation</span>
        <h1>Consult <?= e($cs['doctor_name']) ?> <span>from home</span></h1>
        <p class="consult-lead">Kidney care advice, report review and treatment guidance over a secure video or phone call.</p>

        <div class="consult-fee">
          <div>
            <small>Consultation fee</small>
            <strong><?= e(consult_money($fee)) ?></strong>
          </div>
          <div class="consult-fee-meta"><i class="fa-regular fa-clock"></i> <?= (int) $cs['duration_minutes'] ?> min session<br><i class="fa-regular fa-calendar"></i> <?= e($daysText) ?></div>
        </div>

        <ol class="consult-steps">
          <li><b>1</b><span>Fill in the form &amp; pick a slot</span></li>
          <li><b>2</b><span>Pay securely online first</span></li>
          <li><b>3</b><span>Booking confirmed instantly on <u>Email, WhatsApp &amp; SMS</u></span></li>
        </ol>

        <p class="consult-safe"><i class="fa-solid fa-lock"></i> Payments are processed by Razorpay (UPI, cards, net banking, wallets). We never see your card details.</p>
      </aside>

      <!-- Right: form -->
      <div class="consult-form-wrap">
<?php if (!$open || !$ready): ?>
        <div class="consult-closed">
          <i class="fa-solid fa-circle-info"></i>
          <h3>Online booking is not available right now</h3>
          <p>Please call us to book your consultation.</p>
          <a class="consult-btn" href="tel:8800110084"><i class="fa-solid fa-phone"></i> +91 8800110084</a>
          <a class="consult-btn consult-btn-alt" href="contact.php">Contact page</a>
        </div>
<?php else: ?>
        <form id="consultForm" novalidate autocomplete="on"
              data-days="<?= e(implode(',', $days)) ?>" data-min="<?= e($minDate) ?>" data-max="<?= e($maxDate) ?>">
          <h2>Book your slot</h2>
          <div class="cf-grid">
            <label class="cf-field cf-span2"><span>Patient name *</span>
              <input type="text" name="patient_name" maxlength="150" placeholder="Full name" required autocomplete="name"></label>
            <label class="cf-field"><span>Mobile / WhatsApp *</span>
              <input type="tel" name="phone" maxlength="20" placeholder="98XXXXXXXX" inputmode="tel" required autocomplete="tel"></label>

            <label class="cf-field cf-span2"><span>Email *</span>
              <input type="email" name="email" maxlength="150" placeholder="you@example.com" required autocomplete="email"></label>
            <label class="cf-field"><span>Age</span>
              <input type="number" name="age" min="0" max="120" placeholder="Age"></label>

            <label class="cf-field"><span>Gender</span>
              <select name="gender"><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></label>
            <label class="cf-field"><span>City</span>
              <input type="text" name="city" maxlength="100" placeholder="City" autocomplete="address-level2"></label>
            <label class="cf-field"><span>Consult by *</span>
              <select name="consult_mode" required>
                <?php foreach (consult_modes() as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
              </select></label>

            <label class="cf-field cf-span2"><span>Preferred date *</span>
              <input type="date" name="preferred_date" min="<?= e($minDate) ?>" max="<?= e($maxDate) ?>" required></label>
            <label class="cf-field"><span>Time slot *</span>
              <select name="preferred_time" id="cfTime" required disabled><option value="">Pick a date first</option></select></label>

            <label class="cf-field cf-span3"><span>Health concern *</span>
              <textarea name="concern" rows="2" maxlength="2000" placeholder="e.g. high creatinine, swelling in feet, dialysis queries, report review..." required></textarea></label>

            <input type="text" name="website" tabindex="-1" autocomplete="off" class="cf-hp" aria-hidden="true">
          </div>

          <label class="cf-consent"><input type="checkbox" name="consent" value="1" required>
            <span>I understand this is an online consultation, not for emergencies, and I agree to the fee of <?= e(consult_money($fee)) ?>.</span></label>

          <div id="cfMsg" class="cf-msg" role="alert" aria-live="polite"></div>
          <button type="submit" id="cfPay" class="consult-btn"><i class="fa-solid fa-lock"></i> <span>Pay <?= e(consult_money($fee)) ?> &amp; Book Consultation</span></button>
        </form>
<?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>
