<?php
/**
 * blogs-api.php
 * Public read-only endpoint that lets the website pull live blog data
 * straight from the admin panel's database. Mirrors services-api.php.
 * Only "published" blogs are exposed. Used by blog.php / index.php
 * to render blog cards, and by blog-single.php (via ?slug=) for detail.
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';

try {
    $slug = isset($_GET['slug']) ? trim($_GET['slug']) : null;

    if ($slug !== null && $slug !== '') {
        $stmt = db()->prepare(
            "SELECT title, slug, featured_image, short_description, content, author,
                    seo_title, seo_description, created_at
             FROM blogs
             WHERE slug = :slug AND status = 'published'
             LIMIT 1"
        );
        $stmt->execute(['slug' => $slug]);
        $b = $stmt->fetch();

        if (!$b) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Blog post not found.']);
            exit;
        }

        echo json_encode([
            'success' => true,
            'blog' => [
                'title'              => $b['title'],
                'slug'               => $b['slug'],
                'short_description'  => $b['short_description'],
                'content'            => $b['content'],
                'author'             => $b['author'] ?: 'Admin',
                'image'              => $b['featured_image'] ? 'uplode/' . upload_rel($b['featured_image'], 'blogs') : null,
                'date'               => $b['created_at'],
                'seo_title'          => $b['seo_title'],
                'seo_description'    => $b['seo_description'],
            ],
        ]);
        exit;
    }

    $stmt = db()->prepare(
        "SELECT title, slug, featured_image, short_description, author, created_at
         FROM blogs
         WHERE status = 'published'
         ORDER BY created_at DESC"
    );
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $blogs = array_map(function ($b) {
        return [
            'title'              => $b['title'],
            'slug'               => $b['slug'],
            'short_description'  => $b['short_description'],
            'author'             => $b['author'] ?: 'Admin',
            'image'              => $b['featured_image'] ? 'uplode/' . upload_rel($b['featured_image'], 'blogs') : null,
            'date'               => $b['created_at'],
            'link'               => 'blog-single.php?slug=' . urlencode($b['slug']),
        ];
    }, $rows);

    echo json_encode(['success' => true, 'blogs' => $blogs]);
} catch (Throwable $e) {
    error_log('blogs-api.php error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to load blog posts right now.']);
}
