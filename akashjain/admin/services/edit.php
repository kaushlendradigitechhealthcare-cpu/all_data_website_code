<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM services WHERE id = :id");
$stmt->execute(['id' => $id]);
$service = $stmt->fetch();
if (!$service) { set_flash('danger', 'Service not found.'); header('Location: index.php'); exit; }

$errors = [];
$old = $service;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach (['name','short_description','full_description','seo_title','seo_description','seo_keywords','canonical_url','status'] as $key) {
        $old[$key] = $_POST[$key] ?? $old[$key];
    }
    $old['name'] = clean_input($old['name']);
    if ($old['name'] === '') { $errors[] = 'Service name is required.'; }

    $image = $service['image'];
    if (!empty($_FILES['image']['name'])) {
        try {
            $newImg = handle_image_upload($_FILES['image'], 'services');
            delete_uploaded_file(upload_rel($image, 'services'));
            $image = $newImg;
        } catch (Exception $e) { $errors[] = $e->getMessage(); }
    }

    if (!$errors) {
        $slug = $old['name'] !== $service['name'] ? unique_slug('services', generate_slug($old['name']), $id) : $service['slug'];
        $stmt = db()->prepare(
            "UPDATE services SET name=:name, slug=:slug, image=:img, short_description=:short, full_description=:full,
             seo_title=:seo_title, seo_description=:seo_desc, seo_keywords=:seo_kw, canonical_url=:canonical,
             status=:status, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            'name' => $old['name'], 'slug' => $slug, 'img' => $image,
            'short' => clean_input($old['short_description']), 'full' => $old['full_description'],
            'seo_title' => clean_input($old['seo_title']), 'seo_desc' => clean_input($old['seo_description']),
            'seo_kw' => clean_input($old['seo_keywords']), 'canonical' => clean_input($old['canonical_url']),
            'status' => in_array($old['status'], ['active','inactive']) ? $old['status'] : 'active', 'id' => $id,
        ]);
        log_activity('Updated service: ' . $old['name']);
        set_flash('success', 'Service updated successfully.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Service';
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
      <?php if ($service['image']): ?><div class="mb-2"><img src="<?= UPLOAD_URL.'/'.e(upload_rel($service['image'],'services')) ?>" class="thumb-img-lg"></div><?php endif; ?>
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
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Update Service</button>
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
