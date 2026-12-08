<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$contact = get_settings_group('contact');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    foreach (['contact_email','whatsapp_number','whatsapp_country_code','phone_number','contact_address'] as $f) {
        set_setting('contact', $f, clean_input($_POST[$f] ?? ''));
    }
    log_activity('Updated contact settings');
    set_flash('success', 'Contact settings saved.');
    header('Location: contact.php');
    exit;
}

$pageTitle = 'Contact Settings';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/_settings_tabs.php';
?>

<form method="POST" class="panel p-4">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">Contact Email</label><input type="email" name="contact_email" class="form-control" value="<?= e($contact['contact_email'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">Phone Number</label><input type="text" name="phone_number" class="form-control" value="<?= e($contact['phone_number'] ?? '') ?>"></div>
    <div class="col-md-3">
      <label class="form-label">WhatsApp Country Code</label>
      <input type="text" name="whatsapp_country_code" class="form-control" value="<?= e($contact['whatsapp_country_code'] ?? '91') ?>" placeholder="91">
    </div>
    <div class="col-md-9">
      <label class="form-label">WhatsApp Number</label>
      <input type="text" name="whatsapp_number" class="form-control" value="<?= e($contact['whatsapp_number'] ?? '') ?>" placeholder="9876543210">
    </div>
    <div class="col-md-12"><label class="form-label">Contact Address</label><textarea name="contact_address" class="form-control" rows="2"><?= e($contact['contact_address'] ?? '') ?></textarea></div>
  </div>
  <div class="mt-3">
    <p class="text-muted small mb-0">
      This WhatsApp number is used to build the "Share on WhatsApp" links on the Contact Enquiries page,
      so enquiry details can be forwarded to it with one click.
    </p>
  </div>
  <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Save Changes</button></div>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
