<?php
require_once __DIR__ . '/admin/includes/consultation.php';

$ref = clean_input($_GET['ref'] ?? '');
$tok = clean_input($_GET['t'] ?? '');
$c = null;
try {
    $c = $ref !== '' ? consult_get_by_ref($ref) : null;
    if ($c && !hash_equals((string) $c['access_token'], $tok)) { $c = null; }
} catch (Throwable $e) { $c = null; }

$pageTitle = 'Booking Confirmation | NephroCare';
$pageDesc  = 'Your online consultation booking.';
$robots    = 'noindex,nofollow';
$extraHead = '<link rel="stylesheet" href="css/consultation.css?v=1">';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
$cs = consult_settings();
$paid = $c && $c['payment_status'] === 'paid';
?>
<section class="consult-page">
  <div class="container">
<?php if (!$c): ?>
    <div class="consult-done">
      <div class="tick wait"><i class="fa-solid fa-circle-question"></i></div>
      <h1>Booking not found</h1>
      <p class="sub">This confirmation link is invalid or has expired.</p>
      <div class="consult-actions"><a class="consult-btn" href="online-consultation.php">Book a consultation</a></div>
    </div>
<?php elseif (!$paid): ?>
    <div class="consult-done">
      <div class="tick wait"><i class="fa-solid fa-hourglass-half"></i></div>
      <h1>Waiting for payment</h1>
      <p class="sub">We have not received the payment for booking <b><?= e($c['booking_ref']) ?></b> yet. If you have just paid, refresh this page in a minute.</p>
      <div class="consult-actions">
        <a class="consult-btn" href="">Refresh</a>
        <a class="consult-btn consult-btn-alt" href="online-consultation.php">Book again</a>
      </div>
    </div>
<?php else:
    $join = $c['meeting_link'] ?: $cs['default_meeting_link'];
    $waText = rawurlencode('Hello, my online consultation booking ID is ' . $c['booking_ref'] . '.');
    $waNum = preg_replace('/\D+/', '', (string) get_setting('contact', 'whatsapp_country_code', '91') . get_setting('contact', 'whatsapp_number', ''));
?>
    <div class="consult-done">
      <div class="tick"><i class="fa-solid fa-check"></i></div>
      <h1>Booking confirmed!</h1>
      <p class="sub">Thank you, <?= e($c['patient_name']) ?>. Your payment was received. A confirmation has been sent to your email, WhatsApp and mobile.</p>
      <div class="consult-sum">
        <div><span>Booking ID</span><b><?= e($c['booking_ref']) ?></b></div>
        <div><span>Doctor</span><b><?= e($cs['doctor_name']) ?></b></div>
        <div><span>Date &amp; time</span><b><?= e(consult_when($c)) ?></b></div>
        <div><span>Consult by</span><b><?= e(consult_mode_label($c['consult_mode'])) ?></b></div>
        <div><span>Amount paid</span><b><?= e(consult_money((float) $c['amount'])) ?></b></div>
      </div>
      <div class="consult-actions">
<?php if ($join): ?>
        <a class="consult-btn" href="<?= e($join) ?>" target="_blank" rel="noopener"><i class="fa-solid fa-video"></i> Join link</a>
<?php endif; ?>
<?php if ($waNum !== ''): ?>
        <a class="consult-btn consult-btn-alt" href="https://wa.me/<?= e($waNum) ?>?text=<?= $waText ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Share reports on WhatsApp</a>
<?php endif; ?>
        <a class="consult-btn consult-btn-alt" href="index.php">Back to home</a>
      </div>
      <p class="consult-note"><?= e($cs['patient_instructions']) ?></p>
    </div>
<?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>
