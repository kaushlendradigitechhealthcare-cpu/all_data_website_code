<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/mailer.php';
require_login();

$email = get_settings_group('email');
$testResult = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    csrf_verify_or_die();
    foreach (['smtp_host','smtp_port','smtp_username','from_name','from_email'] as $f) {
        set_setting('email', $f, clean_input($_POST[$f] ?? ''));
    }
    // Only update password if a new one was actually entered (avoid blanking it out)
    if (!empty($_POST['smtp_password'])) {
        set_setting('email', 'smtp_password', $_POST['smtp_password']);
    }
    set_setting('email', 'smtp_encryption', in_array($_POST['smtp_encryption'] ?? '', ['ssl','tls','none']) ? $_POST['smtp_encryption'] : 'tls');

    log_activity('Updated email/SMTP settings');
    set_flash('success', 'Email settings saved. SMTP credentials are stored server-side only.');
    header('Location: email.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_email'])) {
    csrf_verify_or_die();
    $to = clean_input($_POST['test_to'] ?? '');
    if ($to) {
        $ok = send_smtp_email($to, 'Test Email from Admin Panel', '<p>This is a test email to confirm your SMTP configuration is working correctly.</p>');
        $testResult = $ok ? 'success' : 'fail';
        log_activity('Sent test email to ' . $to . ' (' . ($ok ? 'success' : 'failed') . ')');
    }
}

$email = get_settings_group('email'); // reload after possible save

$pageTitle = 'Email Configuration';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
?>

<?php if ($testResult === 'success'): ?><div class="alert alert-success">Test email sent successfully.</div><?php endif; ?>
<?php if ($testResult === 'fail'): ?><div class="alert alert-danger">Failed to send test email. Check your SMTP settings and server error log.</div><?php endif; ?>

<form method="POST" class="panel p-4">
  <?= csrf_field() ?>
  <div class="alert alert-info small">
    SMTP credentials are stored server-side and never exposed in frontend code or API responses.
  </div>
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">SMTP Host</label><input type="text" name="smtp_host" class="form-control" value="<?= e($email['smtp_host'] ?? '') ?>" placeholder="smtp.gmail.com"></div>
    <div class="col-md-4"><label class="form-label">SMTP Port</label><input type="number" name="smtp_port" class="form-control" value="<?= e($email['smtp_port'] ?? '587') ?>"></div>
    <div class="col-md-6"><label class="form-label">SMTP Username</label><input type="text" name="smtp_username" class="form-control" value="<?= e($email['smtp_username'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">SMTP Password</label><input type="password" name="smtp_password" class="form-control" placeholder="<?= !empty($email['smtp_password']) ? '•••••••• (leave blank to keep)' : '' ?>"></div>
    <div class="col-md-6">
      <label class="form-label">Encryption</label>
      <select name="smtp_encryption" class="form-select">
        <option value="tls" <?= ($email['smtp_encryption'] ?? '')==='tls'?'selected':'' ?>>TLS (STARTTLS)</option>
        <option value="ssl" <?= ($email['smtp_encryption'] ?? '')==='ssl'?'selected':'' ?>>SSL</option>
        <option value="none" <?= ($email['smtp_encryption'] ?? '')==='none'?'selected':'' ?>>None</option>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">From Name</label><input type="text" name="from_name" class="form-control" value="<?= e($email['from_name'] ?? '') ?>"></div>
    <div class="col-md-12"><label class="form-label">From Email</label><input type="email" name="from_email" class="form-control" value="<?= e($email['from_email'] ?? '') ?>"></div>
  </div>
  <div class="mt-4"><button type="submit" name="save" value="1" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button></div>
</form>

<form method="POST" class="panel p-4 mt-3">
  <?= csrf_field() ?>
  <h6>Send a Test Email</h6>
  <div class="d-flex gap-2 flex-wrap">
    <input type="email" name="test_to" class="form-control" style="max-width:320px" placeholder="you@example.com" required>
    <button type="submit" name="test_email" value="1" class="btn btn-outline-primary"><i class="fa-solid fa-paper-plane"></i> Send Test Email</button>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
