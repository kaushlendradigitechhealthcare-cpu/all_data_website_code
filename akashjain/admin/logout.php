<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['admin_id'])) {
    log_activity('Admin logged out');
    // Clear remember token in DB
    db()->prepare("UPDATE admins SET remember_token = NULL WHERE id = :id")
        ->execute(['id' => $_SESSION['admin_id']]);
}

// Clear remember-me cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', ['expires' => time() - 3600, 'path' => '/']);
}

session_unset();
session_destroy();

header('Location: ' . ADMIN_URL . '/login.php');
exit;
