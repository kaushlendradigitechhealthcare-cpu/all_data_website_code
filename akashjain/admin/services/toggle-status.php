<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = db()->prepare("SELECT status, name FROM services WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $service = $stmt->fetch();
    if ($service) {
        $newStatus = $service['status'] === 'active' ? 'inactive' : 'active';
        db()->prepare("UPDATE services SET status = :s, updated_at = NOW() WHERE id = :id")
            ->execute(['s' => $newStatus, 'id' => $id]);
        log_activity('Set service "' . $service['name'] . '" status to ' . $newStatus);
        set_flash('success', 'Service status updated.');
    }
}
header('Location: index.php');
exit;
