<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify_or_die(); }

$stmt = db()->prepare("SELECT title, thumbnail FROM videos WHERE id = :id");
$stmt->execute(['id' => $id]);
$video = $stmt->fetch();

if ($video) {
    if (!empty($video['thumbnail']) && !preg_match('#^https?://#i', $video['thumbnail'])) { delete_uploaded_file($video['thumbnail']); }
    db()->prepare("DELETE FROM videos WHERE id = :id")->execute(['id' => $id]);
    log_activity('Deleted video: ' . $video['title']);
    set_flash('success', 'Video deleted.');
} else {
    set_flash('danger', 'Video not found.');
}
header('Location: index.php');
exit;
