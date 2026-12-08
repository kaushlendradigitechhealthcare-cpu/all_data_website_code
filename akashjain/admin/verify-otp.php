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

if (empty($_SESSION['pending_admin_id'])) {
    header('Location: ' . ADMIN_URL . '/login.php');
    exit;
}

$adminId = (int) $_SESSION['pending_admin_id'];
$errors = [];
$info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    if (isset($_POST['resend'])) {
        $cooldown = OTP_RESEND_COOLDOWN_SECONDS - (time() - (int) ($_SESSION['otp_last_sent'] ?? 0));
        if ($cooldown > 0) {
            $errors[] = "Please wait {$cooldown} second(s) before requesting a new code.";
        } else {
            $stmt = db()->prepare("SELECT * FROM admins WHERE id = :id");
            $stmt->execute(['id' => $adminId]);
            $admin = $stmt->fetch();

            if ($admin) {
                $code = generate_otp($adminId);
                send_smtp_email($admin['email'], 'Your admin login code', '<p>Your new one-time code is:</p><h2>' . e($code) . '</h2>');
                $_SESSION['otp_last_sent'] = time();
                $info = 'A new code has been sent to your email.';
            }
        }
    } else {
        $code = trim((string) ($_POST['otp'] ?? ''));

        if ($code === '') {
            $errors[] = 'Please enter the verification code.';
        } elseif (verify_otp($adminId, $code)) {
            $stmt = db()->prepare("SELECT * FROM admins WHERE id = :id");
            $stmt->execute(['id' => $adminId]);
            $admin = $stmt->fetch();

            unset($_SESSION['pending_admin_id'], $_SESSION['otp_last_sent']);
            log_admin_in($admin);
            log_activity('Admin logged in (OTP verified)');
            header('Location: ' . ADMIN_URL . '/dashboard/index.php');
            exit;
        } else {
            $errors[] = 'Invalid or expired code. Please try again.';
        }
    }
}

$pageTitle = 'Verify Code';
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
    <h4 class="mb-3 text-center">Two-Step Verification</h4>
    <p class="text-muted small text-center">Enter the code we emailed you to finish logging in.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if ($info): ?><div class="alert alert-success"><?= e($info) ?></div><?php endif; ?>

    <form method="POST" class="mb-2">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Verification Code</label>
        <input type="text" name="otp" class="form-control text-center" maxlength="<?= (int) OTP_LENGTH ?>" autofocus required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Verify &amp; Log In</button>
    </form>

    <form method="POST">
      <?= csrf_field() ?>
      <button type="submit" name="resend" value="1" class="btn btn-link w-100">Resend code</button>
    </form>
  </div>
</div>
</body>
</html>
