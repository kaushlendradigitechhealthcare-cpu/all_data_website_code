<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$errors = [];
$settings = get_settings_group('general');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    $fields = ['website_name', 'admin_email', 'phone', 'whatsapp_number', 'address'];
    foreach ($fields as $f) {
        $settings[$f] = clean_input($_POST[$f] ?? '');
    }

    if (!empty($_FILES['website_logo']['name'])) {
        try { $settings['website_logo'] = handle_image_upload($_FILES['website_logo'], 'settings'); }
        catch (Exception $e) { $errors[] = 'Logo: ' . $e->getMessage(); }
    }
    if (!empty($_FILES['favicon']['name'])) {
        try { $settings['favicon'] = handle_image_upload($_FILES['favicon'], 'settings'); }
        catch (Exception $e) { $errors[] = 'Favicon: ' . $e->getMessage(); }
    }

    if (!$errors) {
        foreach ($settings as $key => $value) {
            set_setting('general', $key, (string) $value);
        }
        log_activity('Updated general settings');
        set_flash('success', 'General settings saved.');
        header('Location: general.php');
        exit;
    }
}

$pageTitle = 'General Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
?>

<form method="POST" enctype="multipart/form-data" class="panel p-4">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Website Name</label><input type="text" name="website_name" class="form-control" value="<?= e($settings['website_name'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Admin Email</label><input type="email" name="admin_email" class="form-control" value="<?= e($settings['admin_email'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e($settings['phone'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">WhatsApp Number</label><input type="text" name="whatsapp_number" class="form-control" value="<?= e($settings['whatsapp_number'] ?? '') ?>"></div>
    <div class="col-md-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"><?= e($settings['address'] ?? '') ?></textarea></div>
    <div class="col-md-6">
      <label class="form-label">Website Logo</label>
      <?php if (!empty($settings['website_logo'])): ?><div class="mb-2"><img src="<?= UPLOAD_URL.'/'.e(upload_rel($settings['website_logo'],'settings')) ?>" class="thumb-img-lg"></div><?php endif; ?>
      <input type="file" name="website_logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
    <div class="col-md-6">
      <label class="form-label">Favicon</label>
      <?php if (!empty($settings['favicon'])): ?><div class="mb-2"><img src="<?= UPLOAD_URL.'/'.e(upload_rel($settings['favicon'],'settings')) ?>" style="width:32px;height:32px"></div><?php endif; ?>
      <input type="file" name="favicon" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>
  </div>

  <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button></div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
