<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/notify.php';
require_login();

$testResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    csrf_verify_or_die();
    $text = ['doctor_name', 'fee', 'duration_minutes', 'time_slots', 'advance_days', 'min_lead_hours', 'default_meeting_link',
             'patient_instructions', 'razorpay_key_id', 'admin_email', 'admin_whatsapp', 'admin_sms',
             'wa_phone_number_id', 'wa_template_patient', 'wa_template_admin', 'wa_template_lang',
             'sms_sender_id', 'sms_template_patient', 'sms_template_admin'];
    foreach ($text as $f) { set_setting('consultation', $f, clean_input($_POST[$f] ?? '')); }
    foreach (['enabled', 'email_enabled', 'wa_enabled', 'sms_enabled'] as $f) { set_setting('consultation', $f, !empty($_POST[$f]) ? '1' : '0'); }
    set_setting('consultation', 'sms_provider', in_array($_POST['sms_provider'] ?? '', ['fast2sms', 'msg91'], true) ? $_POST['sms_provider'] : 'fast2sms');
    $days = array_filter(array_map('intval', $_POST['available_days'] ?? []), fn($d) => $d >= 1 && $d <= 7);
    set_setting('consultation', 'available_days', implode(',', $days));
    // secrets: only overwrite when a new value is typed
    foreach (['razorpay_key_secret', 'razorpay_webhook_secret', 'wa_access_token', 'sms_api_key'] as $f) {
        if (trim((string) ($_POST[$f] ?? '')) !== '') { set_setting('consultation', $f, trim($_POST[$f])); }
    }
    log_activity('Updated online consultation settings');
    set_flash('success', 'Online consultation settings saved.');
    header('Location: consultation.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test'])) {
    csrf_verify_or_die();
    $to = clean_input($_POST['test_to'] ?? '');
    $channel = $_POST['channel'] ?? '';
    $sample = ['name' => 'Test Patient', 'ref' => 'OCTEST001', 'date' => date('d M Y', strtotime('+1 day')), 'time' => '10:00 AM', 'mode' => 'Video call', 'phone' => '9999999999'];
    $s = consult_settings();
    if ($to === '') { $testResult = [false, 'Enter a recipient first.']; }
    elseif ($channel === 'email') {
        $ok = send_smtp_email($to, 'Test - online consultation email', '<p>This is a test email from the Online Consultation settings page.</p>');
        $testResult = [$ok, $ok ? 'Email handed to the mail server.' : 'Email failed - check Settings > Email Configuration and the server error log.'];
    } elseif ($channel === 'whatsapp') {
        $testResult = notify_send_whatsapp($to, "Test message from NephroCare online consultation.", $s['wa_template_patient'],
            [$sample['name'], $sample['ref'], $sample['date'], $sample['time'], $sample['mode']]);
    } elseif ($channel === 'sms') {
        $testResult = notify_send_sms($to, 'patient', $sample);
    }
}

$cs = consult_settings();
$sel = array_map('intval', array_filter(explode(',', $cs['available_days']), 'strlen'));
$webhookUrl = rtrim(str_replace('/admin/', '/', ADMIN_URL), '/') . '/razorpay-webhook.php';
$secretSet = fn($k) => $cs[$k] !== '' ? 'Saved - leave blank to keep' : 'Not set';

$pageTitle = 'Online Consultation Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
$chk = fn($k) => $cs[$k] === '1' ? 'checked' : '';
?>
<form method="POST" class="panel p-4">
  <?= csrf_field() ?>

  <h6 class="text-uppercase text-muted small">Booking</h6>
  <div class="row g-3 mb-4">
    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="enabled" value="1" id="en" <?= $chk('enabled') ?>><label class="form-check-label" for="en">Accept online consultation bookings</label></div></div>
    <div class="col-md-4"><label class="form-label">Doctor name</label><input class="form-control" name="doctor_name" value="<?= e($cs['doctor_name']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Fee (₹)</label><input type="number" min="1" step="1" class="form-control" name="fee" value="<?= e($cs['fee']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Minutes / session</label><input type="number" min="5" class="form-control" name="duration_minutes" value="<?= e($cs['duration_minutes']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Book up to (days ahead)</label><input type="number" min="1" max="90" class="form-control" name="advance_days" value="<?= e($cs['advance_days']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Min. notice (hours)</label><input type="number" min="0" max="72" class="form-control" name="min_lead_hours" value="<?= e($cs['min_lead_hours']) ?>"></div>
    <div class="col-md-8"><label class="form-label">Time slots (comma separated)</label><input class="form-control" name="time_slots" value="<?= e($cs['time_slots']) ?>"><div class="form-text">Example: 10:00 AM, 11:00 AM, 02:00 PM. One patient per slot.</div></div>
    <div class="col-md-4"><label class="form-label d-block">Available days</label>
      <?php foreach ([1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'] as $n => $l): ?>
        <label class="me-2"><input type="checkbox" name="available_days[]" value="<?= $n ?>" <?= in_array($n, $sel, true) ? 'checked' : '' ?>> <?= $l ?></label>
      <?php endforeach; ?></div>
    <div class="col-md-6"><label class="form-label">Default meeting link (optional)</label><input type="url" class="form-control" name="default_meeting_link" value="<?= e($cs['default_meeting_link']) ?>" placeholder="https://meet.google.com/..."><div class="form-text">Sent to every patient unless you set a link on a specific booking.</div></div>
    <div class="col-md-6"><label class="form-label">Patient instructions</label><textarea class="form-control" rows="2" name="patient_instructions"><?= e($cs['patient_instructions']) ?></textarea></div>
  </div>

  <h6 class="text-uppercase text-muted small">Payment - Razorpay</h6>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><label class="form-label">Key ID</label><input class="form-control" name="razorpay_key_id" value="<?= e($cs['razorpay_key_id']) ?>" placeholder="rzp_live_xxxxxxxx"></div>
    <div class="col-md-4"><label class="form-label">Key Secret</label><input type="password" class="form-control" name="razorpay_key_secret" autocomplete="new-password" placeholder="<?= e($secretSet('razorpay_key_secret')) ?>"></div>
    <div class="col-md-4"><label class="form-label">Webhook secret (optional)</label><input type="password" class="form-control" name="razorpay_webhook_secret" autocomplete="new-password" placeholder="<?= e($secretSet('razorpay_webhook_secret')) ?>"></div>
    <div class="col-12 form-text">Get keys from Razorpay Dashboard &gt; Account &amp; Settings &gt; API Keys. Use <code>rzp_test_</code> keys to test. Optional webhook (events <code>payment.captured</code>, <code>order.paid</code>) URL: <code><?= e($webhookUrl) ?></code></div>
  </div>

  <h6 class="text-uppercase text-muted small">Who gets notified (admin)</h6>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><label class="form-label">Admin email(s)</label><input class="form-control" name="admin_email" value="<?= e($cs['admin_email']) ?>" placeholder="a@x.com, b@x.com"></div>
    <div class="col-md-4"><label class="form-label">Admin WhatsApp number(s)</label><input class="form-control" name="admin_whatsapp" value="<?= e($cs['admin_whatsapp']) ?>" placeholder="919876543210"></div>
    <div class="col-md-4"><label class="form-label">Admin mobile number(s) for SMS</label><input class="form-control" name="admin_sms" value="<?= e($cs['admin_sms']) ?>" placeholder="9876543210"></div>
    <div class="col-12 form-text">The patient always gets the confirmation on every channel that is switched on below. Separate several numbers with commas.</div>
  </div>

  <h6 class="text-uppercase text-muted small">Channels</h6>
  <div class="row g-3 mb-3">
    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="email_enabled" value="1" id="em" <?= $chk('email_enabled') ?>><label class="form-check-label" for="em"><i class="fa-solid fa-envelope"></i> Email (uses the <a href="email.php">Email Configuration</a> tab)</label></div></div>

    <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="wa_enabled" value="1" id="wa" <?= $chk('wa_enabled') ?>><label class="form-check-label" for="wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp (Meta WhatsApp Cloud API)</label></div></div>
    <div class="col-md-4"><label class="form-label">Phone number ID</label><input class="form-control" name="wa_phone_number_id" value="<?= e($cs['wa_phone_number_id']) ?>"></div>
    <div class="col-md-4"><label class="form-label">Permanent access token</label><input type="password" class="form-control" name="wa_access_token" autocomplete="new-password" placeholder="<?= e($secretSet('wa_access_token')) ?>"></div>
    <div class="col-md-4"><label class="form-label">Template language</label><input class="form-control" name="wa_template_lang" value="<?= e($cs['wa_template_lang']) ?>" placeholder="en"></div>
    <div class="col-md-6"><label class="form-label">Patient template name</label><input class="form-control" name="wa_template_patient" value="<?= e($cs['wa_template_patient']) ?>"><div class="form-text">Body variables: {{1}} name, {{2}} booking ID, {{3}} date, {{4}} time, {{5}} mode.</div></div>
    <div class="col-md-6"><label class="form-label">Admin template name</label><input class="form-control" name="wa_template_admin" value="<?= e($cs['wa_template_admin']) ?>"><div class="form-text">Body variables: {{1}} patient, {{2}} phone, {{3}} date, {{4}} time, {{5}} booking ID.</div></div>
    <div class="col-12 form-text">WhatsApp only delivers business-initiated messages through <strong>approved templates</strong>. With no template name the plain text is sent, which only arrives if the person messaged your number in the last 24 hours.</div>

    <div class="col-12 mt-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="sms_enabled" value="1" id="sm" <?= $chk('sms_enabled') ?>><label class="form-check-label" for="sm"><i class="fa-solid fa-message"></i> SMS</label></div></div>
    <div class="col-md-3"><label class="form-label">Provider</label><select class="form-select" name="sms_provider"><option value="fast2sms" <?= $cs['sms_provider'] === 'fast2sms' ? 'selected' : '' ?>>Fast2SMS (DLT)</option><option value="msg91" <?= $cs['sms_provider'] === 'msg91' ? 'selected' : '' ?>>MSG91 (Flow)</option></select></div>
    <div class="col-md-3"><label class="form-label">API key / Authkey</label><input type="password" class="form-control" name="sms_api_key" autocomplete="new-password" placeholder="<?= e($secretSet('sms_api_key')) ?>"></div>
    <div class="col-md-2"><label class="form-label">Sender ID</label><input class="form-control" name="sms_sender_id" value="<?= e($cs['sms_sender_id']) ?>" placeholder="NEPHRO"></div>
    <div class="col-md-2"><label class="form-label">Patient template ID</label><input class="form-control" name="sms_template_patient" value="<?= e($cs['sms_template_patient']) ?>"></div>
    <div class="col-md-2"><label class="form-label">Admin template ID</label><input class="form-control" name="sms_template_admin" value="<?= e($cs['sms_template_admin']) ?>"></div>
    <div class="col-12 form-text">Indian SMS must use a DLT-registered template. Fast2SMS variables in order - patient: name | booking ID | date | time | mode; admin: patient | phone | date | time | booking ID. MSG91 variables: <code>##name## ##ref## ##date## ##time## ##mode## ##phone##</code>.</div>
  </div>

  <button type="submit" name="save" value="1" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button>
</form>

<form method="POST" class="panel p-4 mt-3">
  <?= csrf_field() ?>
  <h6 class="mb-3">Send a test message (save settings first)</h6>
  <?php if ($testResult): ?>
    <div class="alert alert-<?= $testResult[0] ? 'success' : 'danger' ?> py-2"><?= e(is_array($testResult) ? $testResult[1] : '') ?></div>
  <?php endif; ?>
  <div class="d-flex gap-2 flex-wrap">
    <select name="channel" class="form-select" style="width:150px"><option value="email">Email</option><option value="whatsapp">WhatsApp</option><option value="sms">SMS</option></select>
    <input name="test_to" class="form-control" style="width:260px" placeholder="email or mobile number">
    <button type="submit" name="test" value="1" class="btn btn-outline-primary"><i class="fa-solid fa-paper-plane"></i> Send test</button>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
