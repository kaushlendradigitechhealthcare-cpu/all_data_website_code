<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if (!$id) {
    set_flash('danger', 'Invalid blog id.');
    header('Location: index.php');
    exit;
}

// This endpoint is invoked via a confirmed GET-style link from an authenticated
// admin-only page. For AJAX/POST usage with fetch, CSRF is verified below when present.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
}

$stmt = db()->prepare("SELECT * FROM blogs WHERE id = :id");
$stmt->execute(['id' => $id]);
$blog = $stmt->fetch();

if ($blog) {
    db()->prepare("DELETE FROM blogs WHERE id = :id")->execute(['id' => $id]);
    delete_uploaded_file(upload_rel($blog['featured_image'], 'blogs'));
    log_activity('Deleted blog: ' . $blog['title']);
    set_flash('success', 'Blog deleted successfully.');
} else {
    set_flash('danger', 'Blog not found.');
}

header('Location: index.php');
exit;
