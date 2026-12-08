<?php
/**
 * check-images.php  (admin only)
 * Lists every image stored in the database, the URL the website will use,
 * and whether the file really exists on disk. Open it after logging in:
 *   http://localhost/site/admin/check-images.php
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$sets = [
    ['Services',     'services',     'image',         'services'],
    ['Blogs',        'blogs',        'featured_image','blogs'],
    ['Testimonials', 'testimonials', 'profile_image', 'testimonials'],
    ['Gallery',      'gallery',      'image',         'gallery'],
    ['Videos',       'videos',       'thumbnail',     'video'],
];
$rows = [];
foreach ($sets as [$label, $table, $col, $sub]) {
    foreach (db()->query("SELECT id, $col AS img FROM $table")->fetchAll() as $r) {
        $img = (string) $r['img'];
        if ($img === '' ) { $rows[] = [$label, $r['id'], '(empty)', '', null]; continue; }
        if (preg_match('#^https?://#i', $img)) { $rows[] = [$label, $r['id'], $img, $img, 'external']; continue; }
        $rel = upload_rel($img, $sub);
        $rows[] = [$label, $r['id'], $img, UPLOAD_URL . '/' . $rel, is_file(UPLOAD_ROOT . '/' . $rel)];
    }
}
?><!doctype html><meta charset="utf-8"><title>Image check</title>
<style>body{font:14px Arial;margin:30px}table{border-collapse:collapse}td,th{border:1px solid #ccc;padding:6px 10px}.ok{color:green}.bad{color:#c00;font-weight:bold}</style>
<h2>Image check</h2>
<p>Upload folder on disk: <code><?= e(UPLOAD_ROOT) ?></code> (exists: <?= is_dir(UPLOAD_ROOT) ? 'yes' : 'NO' ?>)<br>
Site URL detected: <code><?= e(SITE_URL) ?></code></p>
<table><tr><th>Type</th><th>ID</th><th>Stored in DB</th><th>URL used</th><th>File on disk?</th></tr>
<?php foreach ($rows as [$t,$id,$stored,$url,$ok]): ?>
<tr><td><?= e($t) ?></td><td><?= (int)$id ?></td><td><?= e($stored) ?></td>
<td><?php if ($url): ?><a href="<?= e($url) ?>" target="_blank"><?= e($url) ?></a><?php endif; ?></td>
<td class="<?= $ok === false ? 'bad' : 'ok' ?>"><?= $ok === null ? '-' : ($ok === 'external' ? 'external' : ($ok ? 'yes' : 'MISSING')) ?></td></tr>
<?php endforeach; ?></table>
