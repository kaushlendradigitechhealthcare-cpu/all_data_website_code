<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify_or_die(); }

$stmt = db()->prepare("SELECT name, profile_image FROM testimonials WHERE id = :id");
$stmt->execute(['id' => $id]);
$t = $stmt->fetch();

if ($t) {
    db()->prepare("DELETE FROM testimonials WHERE id = :id")->execute(['id' => $id]);
    delete_uploaded_file(upload_rel($t['profile_image'], 'testimonials'));
    log_activity('Deleted testimonial: ' . $t['name']);
    set_flash('success', 'Testimonial deleted.');
} else {
    set_flash('danger', 'Testimonial not found.');
}
header('Location: index.php');
exit;
