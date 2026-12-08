<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$errors = [];
$old = [
    'name' => '', 'short_description' => '', 'full_description' => '',
    'seo_title' => '', 'seo_description' => '', 'seo_keywords' => '', 'canonical_url' => '', 'status' => 'active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach ($old as $key => $default) { $old[$key] = $_POST[$key] ?? $default; }
    $old['name'] = clean_input($old['name']);

    if ($old['name'] === '') {
        $errors[] = 'Service name is required.';
    }

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        try { $image = handle_image_upload($_FILES['image'], 'services'); }
        catch (Exception $e) { $errors[] = $e->getMessage(); }
    }

    if (!$errors) {
        $slug = unique_slug('services', generate_slug($old['name']));
        $stmt = db()->prepare(
            "INSERT INTO services (name, slug, image, short_description, full_description,
             seo_title, seo_description, seo_keywords, canonical_url, status, created_at, updated_at)
             VALUES (:name,:slug,:img,:short,:full,:seo_title,:seo_desc,:seo_kw,:canonical,:status,NOW(),NOW())"
        );
        $stmt->execute([
            'name' => $old['name'], 'slug' => $slug, 'img' => $image,
            'short' => clean_input($old['short_description']), 'full' => $old['full_description'],
            'seo_title' => clean_input($old['seo_title']), 'seo_desc' => clean_input($old['seo_description']),
            'seo_kw' => clean_input($old['seo_keywords']), 'canonical' => clean_input($old['canonical_url']),
            'status' => in_array($old['status'], ['active','inactive']) ? $old['status'] : 'active',
        ]);
        log_activity('Added service: ' . $old['name']);
        set_flash('success', 'Service created successfully.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Service';
require_once __DIR__ . '/../includes/header.php';
?>
<form method="POST" enctype="multipart/form-data" class="panel p-4">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label">Service Name *</label>
      <input type="text" name="name" class="form-control" value="<?= e($old['name']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="active" <?= $old['status']==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $old['status']==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
    </div>
    <div class="col-md-12">
      <label class="form-label">Service Image</label>
      <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="col-md-12">
      <label class="form-label">Short Description</label>
      <textarea name="short_description" class="form-control" rows="2"><?= e($old['short_description']) ?></textarea>
    </div>
    <div class="col-md-12">
      <label class="form-label">Full Description</label>
      <textarea name="full_description" id="editor" rows="10"><?= $old['full_description'] ?></textarea>
    </div>
  </div>

  <hr class="my-4">
  <h5 class="mb-3">SEO Settings</h5>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">SEO Title</label><input type="text" name="seo_title" class="form-control" value="<?= e($old['seo_title']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Canonical URL</label><input type="text" name="canonical_url" class="form-control" value="<?= e($old['canonical_url']) ?>"></div>
    <div class="col-md-12"><label class="form-label">SEO Description</label><textarea name="seo_description" class="form-control" rows="2"><?= e($old['seo_description']) ?></textarea></div>
    <div class="col-md-12"><label class="form-label">SEO Keywords</label><input type="text" name="seo_keywords" class="form-control" value="<?= e($old['seo_keywords']) ?>"></div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Service</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#editor',
  height: 420,
  menubar: false,
  plugins: 'advlist autolink lists link image media table code fullscreen wordcount charmap',
  toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table charmap | removeformat code fullscreen',
  images_upload_url: '../includes/editor-upload.php?folder=services',
  automatic_uploads: true,
  images_reuse_filename: false,
  file_picker_types: 'image',
  branding: false
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
