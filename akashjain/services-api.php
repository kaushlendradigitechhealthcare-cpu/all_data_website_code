<?php
/**
 * services-api.php
 * Public read-only endpoint used by the website's navigation (js/services-menu.js),
 * by services.php / index.php to render live service cards, and by
 * service-single.php (via ?slug=) to render a single service's detail page.
 * Only "active" services are exposed. Data comes straight from the admin panel.
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';

try {
    $slug = isset($_GET['slug']) ? trim($_GET['slug']) : null;

    if ($slug !== null && $slug !== '') {
        // Single service detail (for service-single.php?slug=...)
        $stmt = db()->prepare(
            "SELECT name, slug, image, short_description, full_description,
                    seo_title, seo_description, seo_keywords
             FROM services
             WHERE slug = :slug AND status = 'active'
             LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $s = $stmt->fetch();

        if (!$s) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Service not found.']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'service' => [
                'name'              => $s['name'],
                'slug'              => $s['slug'],
                'short_description' => $s['short_description'],
                'full_description'  => $s['full_description'],
                'image'             => $s['image'] ? 'uplode/' . upload_rel($s['image'], 'services') : null,
                'seo_title'         => $s['seo_title'],
                'seo_description'  => $s['seo_description'],
            ],
        ]);
        exit;
    }

    // List of all active services (for nav dropdown, services.php, index.php cards)
    $stmt = db()->prepare(
        "SELECT name, slug, short_description, image
         FROM services
         WHERE status = 'active'
         ORDER BY created_at DESC"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $services = array_map(function ($s) {
        return [
            'name'              => $s['name'],
            'slug'              => $s['slug'],
            'short_description' => $s['short_description'],
            'image'             => $s['image'] ? 'uplode/' . upload_rel($s['image'], 'services') : null,
            'link'              => 'service-single.php?slug=' . urlencode($s['slug']),
        ];
    }, $rows);

    echo json_encode(['success' => true, 'services' => $services]);
} catch (Throwable $e) {
    error_log('services-api.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load services right now.']);
}
