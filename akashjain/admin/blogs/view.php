<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM blogs WHERE id = :id");
$stmt->execute(['id' => $id]);
$blog = $stmt->fetch();
if (!$blog) {
    set_flash('danger', 'Blog not found.');
    header('Location: index.php');
    exit;
}

$pageTitle = 'View Blog';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel p-4">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h3><?= e($blog['title']) ?></h3>
      <p class="text-muted mb-0">By <?= e($blog['author'] ?: 'Unknown') ?> · <?= date('d M Y', strtotime($blog['created_at'])) ?>
      · <span class="badge-status status-<?= $blog['status']==='published'?'active':'inactive' ?>"><?= e(ucfirst($blog['status'])) ?></span></p>
    </div>
    <a href="edit.php?id=<?= (int)$blog['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Edit</a>
  </div>

  <?php if ($blog['featured_image']): ?>
    <img src="<?= UPLOAD_URL.'/'.e(upload_rel($blog['featured_image'],'blogs')) ?>" class="img-fluid rounded mb-3" style="max-height:320px;object-fit:cover">
  <?php endif; ?>

  <div class="blog-content"><?= $blog['content'] ?></div>

  <hr class="my-4">
  <h5>SEO Meta Preview</h5>
  <div class="seo-preview-box">
    <pre class="mb-0"><code>&lt;title&gt;<?= e($blog['seo_title'] ?: $blog['title']) ?>&lt;/title&gt;
&lt;meta name="description" content="<?= e($blog['seo_description']) ?>"&gt;
&lt;meta name="keywords" content="<?= e($blog['seo_keywords']) ?>"&gt;
&lt;link rel="canonical" href="<?= e($blog['canonical_url'] ?: SITE_URL.'/blog/'.$blog['slug']) ?>"&gt;
&lt;meta name="robots" content="<?= e($blog['robots_meta']) ?>"&gt;</code></pre>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
