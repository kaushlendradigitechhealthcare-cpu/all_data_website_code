<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$errors = [];
$old = ['title' => '', 'description' => '', 'youtube_url' => '', 'seo_title' => '', 'seo_description' => '', 'seo_keywords' => '', 'status' => 'active'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach ($old as $key => $default) { $old[$key] = $_POST[$key] ?? $default; }
    $old['title'] = clean_input($old['title']);
    $old['youtube_url'] = clean_input($old['youtube_url']);

    $videoId = extract_youtube_id($old['youtube_url']);
    if ($old['title'] === '') { $errors[] = 'Video title is required.'; }
    if (!$videoId) { $errors[] = 'Please provide a valid YouTube URL.'; }

    $thumbnail = 'https://img.youtube.com/vi/' . $videoId . '/mqdefault.jpg';
    if (!$errors && !empty($_FILES['thumbnail']['name'])) {
        try { $thumbnail = handle_image_upload($_FILES['thumbnail'], 'video'); }
        catch (Exception $e) { $errors[] = $e->getMessage(); }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            "INSERT INTO videos (title, description, youtube_url, youtube_video_id, thumbnail,
             seo_title, seo_description, seo_keywords, status, created_at, updated_at)
             VALUES (:title,:desc,:url,:vid,:thumb,:seo_title,:seo_desc,:seo_kw,:status,NOW(),NOW())"
        );
        $stmt->execute([
            'title' => $old['title'], 'desc' => clean_input($old['description']),
            'url' => $old['youtube_url'], 'vid' => $videoId, 'thumb' => $thumbnail,
            'seo_title' => clean_input($old['seo_title']), 'seo_desc' => clean_input($old['seo_description']),
            'seo_kw' => clean_input($old['seo_keywords']), 'status' => in_array($old['status'],['active','inactive']) ? $old['status'] : 'active',
        ]);
        log_activity('Added video: ' . $old['title']);
        set_flash('success', 'Video added successfully.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Video';
require_once __DIR__ . '/../includes/header.php';
?>
<form method="POST" enctype="multipart/form-data" class="panel p-4">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label">Video Title *</label>
      <input type="text" name="title" class="form-control" value="<?= e($old['title']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="active" <?= $old['status']==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $old['status']==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
    </div>
    <div class="col-md-12">
      <label class="form-label">YouTube URL *</label>
      <input type="text" name="youtube_url" class="form-control" value="<?= e($old['youtube_url']) ?>" placeholder="https://www.youtube.com/watch?v=..." required>
    </div>
    <div class="col-md-12">
      <label class="form-label">Thumbnail Image <span class="text-muted">(optional)</span></label>
      <input type="file" name="thumbnail" class="form-control" accept=".jpg,.jpeg,.png,.webp">
      <div class="form-text">JPG, PNG or WEBP, max 5 MB. Leave empty to use the YouTube thumbnail automatically.</div>
    </div>
    <div class="col-md-12">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3"><?= e($old['description']) ?></textarea>
    </div>
  </div>

  <hr class="my-4">
  <h5 class="mb-3">SEO Settings</h5>
  <div class="row g-3">
    <div class="col-md-12"><label class="form-label">SEO Title</label><input type="text" name="seo_title" class="form-control" value="<?= e($old['seo_title']) ?>"></div>
    <div class="col-md-12"><label class="form-label">SEO Description</label><textarea name="seo_description" class="form-control" rows="2"><?= e($old['seo_description']) ?></textarea></div>
    <div class="col-md-12"><label class="form-label">SEO Keywords</label><input type="text" name="seo_keywords" class="form-control" value="<?= e($old['seo_keywords']) ?>"></div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Video</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
