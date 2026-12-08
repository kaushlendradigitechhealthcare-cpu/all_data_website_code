<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$errors = [];
$old = [
    'title' => '', 'short_description' => '', 'content' => '', 'author' => '',
    'seo_title' => '', 'seo_description' => '', 'seo_keywords' => '',
    'canonical_url' => '', 'robots_meta' => 'index,follow', 'status' => 'draft',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    foreach ($old as $key => $default) {
        $old[$key] = $_POST[$key] ?? $default;
    }
    $old['title'] = clean_input($old['title']);

    if ($old['title'] === '') {
        $errors[] = 'Blog title is required.';
    }
    if (trim(strip_tags($old['content'])) === '') {
        $errors[] = 'Blog content is required.';
    }

    $featuredImage = null;
    if (!empty($_FILES['featured_image']['name'])) {
        try {
            $featuredImage = handle_image_upload($_FILES['featured_image'], 'blogs');
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        $slug = unique_slug('blogs', generate_slug($old['title']));
        $stmt = db()->prepare(
            "INSERT INTO blogs
             (title, slug, featured_image, short_description, content, author,
              seo_title, seo_description, seo_keywords, canonical_url, robots_meta, status, admin_id, created_at, updated_at)
             VALUES
             (:title,:slug,:img,:short,:content,:author,:seo_title,:seo_desc,:seo_kw,:canonical,:robots,:status,:admin_id,NOW(),NOW())"
        );
        $stmt->execute([
            'title' => $old['title'], 'slug' => $slug, 'img' => $featuredImage,
            'short' => clean_input($old['short_description']), 'content' => $old['content'],
            'author' => clean_input($old['author']),
            'seo_title' => clean_input($old['seo_title']), 'seo_desc' => clean_input($old['seo_description']),
            'seo_kw' => clean_input($old['seo_keywords']), 'canonical' => clean_input($old['canonical_url']),
            'robots' => clean_input($old['robots_meta']), 'status' => in_array($old['status'], ['draft','published']) ? $old['status'] : 'draft',
            'admin_id' => $_SESSION['admin_id'],
        ]);

        log_activity('Added blog: ' . $old['title']);
        set_flash('success', 'Blog created successfully.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Add Blog';
require_once __DIR__ . '/../includes/header.php';
?>

<form method="POST" enctype="multipart/form-data" class="panel p-4">
  <?= csrf_field() ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label">Blog Title *</label>
      <input type="text" name="title" class="form-control" value="<?= e($old['title']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Author</label>
      <input type="text" name="author" class="form-control" value="<?= e($old['author']) ?>">
    </div>
    <div class="col-md-12">
      <label class="form-label">Short Description</label>
      <textarea name="short_description" class="form-control" rows="2"><?= e($old['short_description']) ?></textarea>
    </div>
    <div class="col-md-12">
      <label class="form-label">Featured Image</label>
      <input type="file" name="featured_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="col-md-12">
      <label class="form-label">Full Blog Content *</label>
      <textarea name="content" id="editor" rows="12"><?= $old['content'] ?></textarea>
    </div>
  </div>

  <hr class="my-4">
  <h5 class="mb-3">SEO Settings</h5>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">SEO Title</label>
      <input type="text" name="seo_title" class="form-control" value="<?= e($old['seo_title']) ?>">
    </div>
    <div class="col-md-6">
      <label class="form-label">Canonical URL</label>
      <input type="text" name="canonical_url" class="form-control" value="<?= e($old['canonical_url']) ?>">
    </div>
    <div class="col-md-12">
      <label class="form-label">SEO Description</label>
      <textarea name="seo_description" class="form-control" rows="2"><?= e($old['seo_description']) ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">SEO Keywords</label>
      <input type="text" name="seo_keywords" class="form-control" value="<?= e($old['seo_keywords']) ?>" placeholder="comma, separated, keywords">
    </div>
    <div class="col-md-3">
      <label class="form-label">Robots Meta</label>
      <select name="robots_meta" class="form-select">
        <?php foreach (['index,follow','noindex,follow','index,nofollow','noindex,nofollow'] as $opt): ?>
          <option value="<?= $opt ?>" <?= $old['robots_meta']===$opt?'selected':'' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="draft" <?= $old['status']==='draft'?'selected':'' ?>>Draft</option>
        <option value="published" <?= $old['status']==='published'?'selected':'' ?>>Published</option>
      </select>
    </div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Blog</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#editor',
  height: 480,
  menubar: false,
  plugins: 'advlist autolink lists link image media table code fullscreen wordcount charmap',
  toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table charmap | removeformat code fullscreen',
  images_upload_url: '../includes/editor-upload.php?folder=blogs',
  automatic_uploads: true,
  images_reuse_filename: false,
  file_picker_types: 'image',
  branding: false
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
