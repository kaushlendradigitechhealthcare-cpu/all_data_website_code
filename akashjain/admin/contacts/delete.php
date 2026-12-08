<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify_or_die(); }

if ($id) {
    db()->prepare("DELETE FROM contact_enquiries WHERE id = :id")->execute(['id' => $id]);
    log_activity('Deleted enquiry #' . $id);
    set_flash('success', 'Enquiry deleted.');
}
header('Location: index.php');
exit;
