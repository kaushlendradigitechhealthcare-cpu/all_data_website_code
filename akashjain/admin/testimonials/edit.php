<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM testimonials WHERE id = :id");
$stmt->execute(['id' => $id]);
$testimonial = $stmt->fetch();
if (!$testimonial) { set_flash('danger', 'Testimonial not found.'); header('Location: index.php'); exit; }

$errors = [];
$old = $testimonial;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach (['name','designation','rating','content','status'] as $key) { $old[$key] = $_POST[$key] ?? $old[$key]; }
    $old['name'] = clean_input($old['name']);
    $old['rating'] = max(1, min(5, (int) $old['rating']));

    if ($old['name'] === '') { $errors[] = 'Name is required.'; }
    if (trim($old['content']) === '') { $errors[] = 'Testimonial content is required.'; }

    $profileImage = $testimonial['profile_image'];
    if (!empty($_FILES['profile_image']['name'])) {
        try {
            $newImg = handle_image_upload($_FILES['profile_image'], 'testimonials');
            delete_uploaded_file(upload_rel($profileImage, 'testimonials'));
            $profileImage = $newImg;
        } catch (Exception $e) { $errors[] = $e->getMessage(); }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            "UPDATE testimonials SET name=:name, designation=:desig, profile_image=:img, rating=:rating,
             content=:content, status=:status, updated_at=NOW() WHERE id=:id"
        );
        $stmt->execute([
            'name' => $old['name'], 'desig' => clean_input($old['designation']), 'img' => $profileImage,
            'rating' => $old['rating'], 'content' => clean_input($old['content']),
            'status' => in_array($old['status'], ['active','inactive']) ? $old['status'] : 'active', 'id' => $id,
        ]);
        log_activity('Updated testimonial: ' . $old['name']);
        set_flash('success', 'Testimonial updated successfully.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Testimonial';
require_once __DIR__ . '/../includes/header.php';
?>
<form method="POST" enctype="multipart/form-data" class="panel p-4" style="max-width:600px">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

  <?php if ($testimonial['profile_image']): ?><div class="mb-3 text-center"><img src="<?= UPLOAD_URL.'/'.e(upload_rel($testimonial['profile_image'],'testimonials')) ?>" class="thumb-img-lg rounded-circle"></div><?php endif; ?>

  <div class="row g-3">
    <div class="col-md-12"><label class="form-label">Customer/Patient Name *</label><input type="text" name="name" class="form-control" value="<?= e($old['name']) ?>" required></div>
    <div class="col-md-12"><label class="form-label">Designation</label><input type="text" name="designation" class="form-control" value="<?= e($old['designation']) ?>"></div>
    <div class="col-md-12"><label class="form-label">Replace Profile Image</label><input type="file" name="profile_image" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="col-md-6">
      <label class="form-label">Rating *</label>
      <select name="rating" class="form-select">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <option value="<?= $i ?>" <?= $old['rating']==$i?'selected':'' ?>><?= $i ?> Star<?= $i>1?'s':'' ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="active" <?= $old['status']==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $old['status']==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
    </div>
    <div class="col-md-12"><label class="form-label">Testimonial Content *</label><textarea name="content" class="form-control" rows="4" required><?= e($old['content']) ?></textarea></div>
  </div>

  <div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Update Testimonial</button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
