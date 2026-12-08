<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';

try {

    $stmt = db()->prepare(
        "SELECT
            name,
            designation,
            rating,
            content,
            profile_image
         FROM testimonials
         WHERE status = 'active'
         ORDER BY created_at DESC"
    );

    $stmt->execute();

    $rows = $stmt->fetchAll();

    $testimonials = array_map(function ($t) {

        return [
            'name'          => $t['name'] ?? '',
            'designation'   => $t['designation'] ?? '',
            'rating'        => (int) ($t['rating'] ?? 5),
            'content'       => $t['content'] ?? '',
            'profile_image' => $t['profile_image'] ?? '',
        ];

    }, $rows);

    echo json_encode([
        'success' => true,
        'testimonials' => $testimonials
    ]);

} catch (Throwable $e) {

    error_log('testimonials-api.php error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load testimonials right now.'
    ]);
}