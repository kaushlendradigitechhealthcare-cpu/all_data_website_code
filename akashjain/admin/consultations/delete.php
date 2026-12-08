<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

// Deleting is a POST-only action (the delete dialog submits a form with the CSRF token).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
csrf_verify_or_die();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id) {
    db()->prepare('DELETE FROM consultations WHERE id = :id')->execute(['id' => $id]);
    log_activity('Deleted consultation #' . $id);
    set_flash('success', 'Consultation deleted.');
}
header('Location: index.php');
exit;
