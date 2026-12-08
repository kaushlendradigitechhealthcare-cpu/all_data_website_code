<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$errors = [];
$success = '';
$admin = current_admin();
$security = get_settings_group('security');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    if (isset($_POST['change_password'])) {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $stmt = db()->prepare("SELECT password FROM admins WHERE id = :id");
        $stmt->execute(['id' => $admin['id']]);
        $row = $stmt->fetch();

        if (!password_verify($current, $row['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $errors[] = 'New password and confirmation do not match.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            db()->prepare("UPDATE admins SET password = :p WHERE id = :id")->execute(['p' => $hash, 'id' => $admin['id']]);
            log_activity('Changed admin password');
            $success = 'Password changed successfully.';
        }
    }

    if (isset($_POST['save_security'])) {
        $twoFa = !empty($_POST['is_2fa_enabled']) ? 1 : 0;
        db()->prepare("UPDATE admins SET is_2fa_enabled = :v WHERE id = :id")->execute(['v' => $twoFa, 'id' => $admin['id']]);
        set_setting('security', '2fa_enabled', (string) $twoFa);
        set_setting('security', 'otp_expiry_minutes', (string) max(1, (int) ($_POST['otp_expiry_minutes'] ?? 10)));
        set_setting('security', 'session_timeout_minutes', (string) max(5, (int) ($_POST['session_timeout_minutes'] ?? 30)));
        log_activity('Updated security settings');
        $success = 'Security settings updated.';
        $security = get_settings_group('security');
    }
}

$pageTitle = 'Security Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
?>

<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<form method="POST" class="panel p-4 mb-3">
  <?= csrf_field() ?>
  <h5 class="mb-3">Change Password</h5>
  <div class="row g-3">
    <div class="col-md-4"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" minlength="8" required></div>
    <div class="col-md-4"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" minlength="8" required></div>
  </div>
  <div class="mt-3"><button type="submit" name="change_password" value="1" class="btn btn-primary">Update Password</button></div>
</form>

<form method="POST" class="panel p-4">
  <?= csrf_field() ?>
  <h5 class="mb-3">Two-Factor Authentication &amp; Session</h5>
  <div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" name="is_2fa_enabled" id="is2fa" <?= (int)$admin['is_2fa_enabled']===1 ? 'checked' : '' ?>>
    <label class="form-check-label" for="is2fa">Enable Two-Step (OTP) Verification on login</label>
  </div>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">OTP Expiry (minutes)</label><input type="number" name="otp_expiry_minutes" class="form-control" min="1" max="60" value="<?= e($security['otp_expiry_minutes'] ?? '10') ?>"></div>
    <div class="col-md-6"><label class="form-label">Session Timeout (minutes)</label><input type="number" name="session_timeout_minutes" class="form-control" min="5" max="240" value="<?= e($security['session_timeout_minutes'] ?? '30') ?>"></div>
  </div>
  <div class="mt-3"><button type="submit" name="save_security" value="1" class="btn btn-primary">Save Security Settings</button></div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
