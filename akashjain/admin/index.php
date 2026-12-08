<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: ' . ADMIN_URL . '/dashboard/index.php');
} else {
    header('Location: ' . ADMIN_URL . '/login.php');
}
exit;
