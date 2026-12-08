<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/mailer.php';

if (is_logged_in()) {
    header('Location: ' . ADMIN_URL . '/dashboard/index.php');
    exit;
}

$errors = [];
$emailOld = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $emailOld = clean_input($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $identifier = strtolower($emailOld);

    $lockoutMinutes = login_lockout_remaining_minutes($identifier);

    if ($lockoutMinutes > 0) {
        $errors[] = "Too many failed attempts. Please try again in {$lockoutMinutes} minute(s).";
    } elseif ($emailOld === '' || $password === '') {
        $errors[] = 'Please enter both email and password.';
    } else {
        $stmt = db()->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $emailOld]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password'])) {
            record_login_attempt($identifier, false);
            $errors[] = 'Invalid email or password.';
        } else {
            record_login_attempt($identifier, true);

            // OTP verification step removed: log the admin in directly after
            // a valid email/password check.
            log_admin_in($admin);
            log_activity('Admin logged in');
            header('Location: ' . ADMIN_URL . '/dashboard/index.php');
            exit;
        }
    }
}

$pageTitle = 'Admin Login';
$siteName = get_setting('general', 'website_name', 'Admin Panel');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> - <?= e($siteName) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= e(ADMIN_URL) ?>/assets/css/style.css">
</head>
<body class="d-flex align-items-center" style="min-height:100vh; background:#f4f6f9;">
<div class="container" style="max-width:420px;">
  <div class="panel bg-white p-4 rounded shadow-sm">
    <h4 class="mb-3 text-center"><?= e($siteName) ?> Admin</h4>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= e($emailOld) ?>" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Log In</button>
    </form>
  </div>
</div>
</body>
</html>