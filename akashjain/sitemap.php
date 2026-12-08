<?php
/**
 * Dynamic XML sitemap (served as /sitemap.xml via .htaccess).
 * Lists the static pages plus every published blog and active service.
 */
require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';
$cfg  = require __DIR__ . '/includes/site-config.php';
$base = rtrim($cfg['site_url'], '/');

header('Content-Type: application/xml; charset=utf-8');

$urls = [];
$add = function ($path, $lastmod = null, $prio = '0.6') use (&$urls, $base) {
    $urls[] = ['loc' => $base . '/' . ltrim($path, '/'), 'lastmod' => $lastmod, 'prio' => $prio];
};

$add('', null, '1.0');
foreach (['about.php' => '0.8', 'services.php' => '0.9', 'blog.php' => '0.8', 'contact.php' => '0.8', 'online-consultation.php' => '0.9',
          'faqs.php' => '0.6', 'testimonials.php' => '0.5', 'image-gallery.php' => '0.4', 'video-gallery.php' => '0.4'] as $p => $prio) {
    $add($p, null, $prio);
}

try {
    foreach (db()->query("SELECT slug, updated_at FROM services WHERE status = 'active'")->fetchAll() as $r) {
        $add('service-single.php?slug=' . rawurlencode($r['slug']), $r['updated_at'], '0.8');
    }
    foreach (db()->query("SELECT slug, updated_at FROM blogs WHERE status = 'published' AND robots_meta NOT LIKE '%noindex%'")->fetchAll() as $r) {
        $add('blog-single.php?slug=' . rawurlencode($r['slug']), $r['updated_at'], '0.7');
    }
} catch (Throwable $e) {
    error_log('sitemap.php: ' . $e->getMessage());
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    if ($u['lastmod']) { echo '    <lastmod>' . date('Y-m-d', strtotime($u['lastmod'])) . "</lastmod>\n"; }
    echo '    <priority>' . $u['prio'] . "</priority>\n  </url>\n";
}
echo "</urlset>\n";
