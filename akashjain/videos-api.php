<?php
/**
 * videos-api.php
 * Public read-only endpoint used by video-gallery.php to render live
 * video items. Only "active" videos are exposed. Data comes straight
 * from the admin panel.
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';

try {
    $stmt = db()->prepare(
        "SELECT title, description, youtube_url, youtube_video_id, thumbnail
         FROM videos
         WHERE status = 'active'
         ORDER BY created_at DESC"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $videos = array_map(function ($v) {
        $t = $v['thumbnail'] ?? '';
        if ($t === '') {
            $t = 'https://img.youtube.com/vi/' . $v['youtube_video_id'] . '/mqdefault.jpg';
        } elseif (!preg_match('#^https?://#i', $t)) {
            $t = 'uplode/' . upload_rel($t, 'video');   // custom uploaded thumbnail (site-relative)
        }
        return [
            'title'       => $v['title'],
            'description' => $v['description'],
            'youtube_url' => $v['youtube_url'],
            'thumbnail'   => $t,
        ];
    }, $rows);

    echo json_encode(['success' => true, 'videos' => $videos]);
} catch (Throwable $e) {
    error_log('videos-api.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load videos right now.']);
}
