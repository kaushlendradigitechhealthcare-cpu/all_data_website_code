<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$seo = get_settings_group('seo');
$social = get_settings_group('social');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach (['site_seo_title','site_seo_description','site_seo_keywords','google_analytics_code','gsc_verification'] as $f) {
        set_setting('seo', $f, clean_input($_POST[$f] ?? ''));
    }
    foreach (['facebook','instagram','youtube','linkedin','twitter'] as $f) {
        set_setting('social', $f, clean_input($_POST[$f] ?? ''));
    }
    log_activity('Updated SEO & social settings');
    set_flash('success', 'SEO settings saved.');
    header('Location: seo.php');
    exit;
}

$pageTitle = 'SEO Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
?>

<form method="POST" class="panel p-4">
  <?= csrf_field() ?>
  <h5 class="mb-3">Website SEO</h5>
  <div class="row g-3">
    <div class="col-md-12"><label class="form-label">Website SEO Title</label><input type="text" name="site_seo_title" class="form-control" value="<?= e($seo['site_seo_title'] ?? '') ?>"></div>
    <div class="col-md-12"><label class="form-label">SEO Description</label><textarea name="site_seo_description" class="form-control" rows="2"><?= e($seo['site_seo_description'] ?? '') ?></textarea></div>
    <div class="col-md-12"><label class="form-label">SEO Keywords</label><input type="text" name="site_seo_keywords" class="form-control" value="<?= e($seo['site_seo_keywords'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Google Analytics Code</label><input type="text" name="google_analytics_code" class="form-control" value="<?= e($seo['google_analytics_code'] ?? '') ?>" placeholder="G-XXXXXXXXXX"></div>
    <div class="col-md-6"><label class="form-label">Google Search Console Verification</label><input type="text" name="gsc_verification" class="form-control" value="<?= e($seo['gsc_verification'] ?? '') ?>"></div>
  </div>

  <hr class="my-4">
  <h5 class="mb-3">Social Media</h5>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label"><i class="fa-brands fa-facebook"></i> Facebook</label><input type="text" name="facebook" class="form-control" value="<?= e($social['facebook'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label"><i class="fa-brands fa-instagram"></i> Instagram</label><input type="text" name="instagram" class="form-control" value="<?= e($social['instagram'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label"><i class="fa-brands fa-youtube"></i> YouTube</label><input type="text" name="youtube" class="form-control" value="<?= e($social['youtube'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label"><i class="fa-brands fa-linkedin"></i> LinkedIn</label><input type="text" name="linkedin" class="form-control" value="<?= e($social['linkedin'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label"><i class="fa-brands fa-x-twitter"></i> Twitter/X</label><input type="text" name="twitter" class="form-control" value="<?= e($social['twitter'] ?? '') ?>"></div>
  </div>

  <div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button></div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
