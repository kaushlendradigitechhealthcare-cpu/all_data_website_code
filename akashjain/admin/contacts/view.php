<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM contact_enquiries WHERE id = :id");
$stmt->execute(['id' => $id]);
$enquiry = $stmt->fetch();
if (!$enquiry) { set_flash('danger', 'Enquiry not found.'); header('Location: index.php'); exit; }

// Auto-mark as read when opened
if ($enquiry['status'] === 'unread') {
    db()->prepare("UPDATE contact_enquiries SET status = 'read' WHERE id = :id")->execute(['id' => $id]);
    $enquiry['status'] = 'read';
    log_activity('Marked enquiry #' . $id . ' as read');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    csrf_verify_or_die();
    $newStatus = $_POST['status'];
    if (in_array($newStatus, ['unread','read','contacted'], true)) {
        db()->prepare("UPDATE contact_enquiries SET status = :s WHERE id = :id")->execute(['s' => $newStatus, 'id' => $id]);
        log_activity('Updated enquiry #' . $id . ' status to ' . $newStatus);
        set_flash('success', 'Status updated.');
        header('Location: view.php?id=' . $id);
        exit;
    }
}

$waCountryCode = get_setting('contact', 'whatsapp_country_code', '91');
$waNumber = get_setting('contact', 'whatsapp_number', '');

$pageTitle = 'Enquiry Details';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel p-4" style="max-width:700px">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <h4 class="mb-0"><?= e($enquiry['name']) ?></h4>
    <span class="badge-status status-<?= e($enquiry['status']) ?>"><?= e(ucfirst($enquiry['status'])) ?></span>
  </div>

  <table class="table table-borderless mb-4">
    <tr><th width="140">Phone</th><td><?= e($enquiry['phone']) ?></td></tr>
    <tr><th>Email</th><td><?= e($enquiry['email'] ?: '—') ?></td></tr>
    <tr><th>Subject</th><td><?= e($enquiry['subject'] ?: '—') ?></td></tr>
    <tr><th>Message</th><td><?= nl2br(e($enquiry['message'])) ?></td></tr>
    <tr><th>Submitted</th><td><?= date('d M Y, H:i', strtotime($enquiry['submitted_at'])) ?></td></tr>
    <tr><th>IP Address</th><td><?= e($enquiry['ip_address']) ?></td></tr>
  </table>

  <div class="d-flex gap-2 flex-wrap">
    <form method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="status" value="contacted">
      <button class="btn btn-sm btn-primary" <?= $enquiry['status']==='contacted'?'disabled':'' ?>><i class="fa-solid fa-check"></i> Mark as Contacted</button>
    </form>
    <form method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="status" value="unread">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-envelope"></i> Mark as Unread</button>
    </form>
    <?php if ($waNumber): ?>
      <a href="<?= e(build_whatsapp_link($waCountryCode . $waNumber, format_enquiry_for_whatsapp($enquiry))) ?>" target="_blank" class="btn btn-sm btn-success">
        <i class="fa-brands fa-whatsapp"></i> Share on WhatsApp
      </a>
    <?php endif; ?>
    <a href="index.php" class="btn btn-sm btn-outline-secondary">Back to List</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
