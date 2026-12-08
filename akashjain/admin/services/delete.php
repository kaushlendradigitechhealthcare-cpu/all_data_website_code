<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
}
if (!$id) {
    set_flash('danger', 'Invalid service id.');
    header('Location: index.php');
    exit;
}

$stmt = db()->prepare("SELECT * FROM services WHERE id = :id");
$stmt->execute(['id' => $id]);
$service = $stmt->fetch();

if ($service) {
    db()->prepare("DELETE FROM services WHERE id = :id")->execute(['id' => $id]);
    delete_uploaded_file(upload_rel($service['image'], 'services'));
    log_activity('Deleted service: ' . $service['name']);
    set_flash('success', 'Service deleted successfully.');
} else {
    set_flash('danger', 'Service not found.');
}

header('Location: index.php');
exit;
