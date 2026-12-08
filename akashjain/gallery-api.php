<?php
/**
 * gallery-api.php
 * Public read-only endpoint used by image-gallery.php to render live
 * photo gallery items. Only "active" images are exposed. Data comes
 * straight from the admin panel.
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';

try {
    $stmt = db()->prepare(
        "SELECT image, title, alt_text, category
         FROM gallery
         WHERE status = 'active'
         ORDER BY created_at DESC"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $images = array_map(function ($g) {
        return [
            'title'    => $g['title'],
            'alt_text' => $g['alt_text'],
            'category' => $g['category'],
            'image'    => 'uplode/' . upload_rel($g['image'], 'gallery'),
        ];
    }, $rows);

    echo json_encode(['success' => true, 'images' => $images]);
} catch (Throwable $e) {
    error_log('gallery-api.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load the gallery right now.']);
}
