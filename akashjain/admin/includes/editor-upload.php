<?php
// Image upload endpoint used by the TinyMCE editors on the
// Add/Edit Blog and Add/Edit Service admin pages (images_upload_url).
// Expects a POST with a single file under the "file" field and an
// admin session (same login TinyMCE's parent page already has).

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_login();

header('Content-Type: application/json');

$folder = isset($_GET['folder']) ? preg_replace('/[^a-z]/', '', $_GET['folder']) : 'blogs';
if (!in_array($folder, ['blogs', 'services'], true)) {
    $folder = 'blogs';
}

if (empty($_FILES['file'])) {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded.']);
    exit;
}

try {
    $rel = handle_image_upload($_FILES['file'], $folder);
    echo json_encode(['location' => UPLOAD_URL . '/' . $rel]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
