<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/notify.php';
require_login();
consult_ensure_tables();

$id = (int) ($_GET['id'] ?? 0);
$c = consult_get($id);
if (!$c) { set_flash('danger', 'Consultation not found.'); header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $newStatus = $_POST['booking_status'] ?? $c['booking_status'];
        if (!in_array($newStatus, ['confirmed', 'completed', 'cancelled'], true) || $c['payment_status'] !== 'paid') { $newStatus = $c['booking_status']; }
        $link = clean_input($_POST['meeting_link'] ?? '');
        if ($link !== '' && !preg_match('#^https?://#i', $link)) { $link = ''; }
        db()->prepare('UPDATE consultations SET booking_status = :s, meeting_link = :l, admin_notes = :n WHERE id = :id')
            ->execute(['s' => $newStatus, 'l' => $link ?: null, 'n' => trim((string) ($_POST['admin_notes'] ?? '')), 'id' => $id]);
        log_activity('Updated consultation ' . $c['booking_ref']);
        set_flash('success', 'Consultation updated.');
    } elseif ($action === 'resend') {
        if ($c['payment_status'] === 'paid') {
            $res = consult_send_notifications($id, true);
            $okCount = count(array_filter($res, fn($r) => $r['ok']));
            log_activity('Resent notifications for ' . $c['booking_ref']);
            set_flash($okCount ? 'success' : 'danger', "Notifications re-sent: $okCount of " . count($res) . ' delivered. See the log below.');
        } else {
            set_flash('danger', 'Notifications are only sent for paid bookings.');
        }
    }
    header('Location: view.php?id=' . $id);
    exit;
}

$log = json_decode((string) $c['notify_log'], true) ?: [];
$waMsg = $c['payment_status'] === 'paid' ? notify_patient_text($c) : 'Hello ' . $c['patient_name'] . ',';
$pageTitle = 'Consultation ' . $c['booking_ref'];
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="panel p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div><h4 class="mb-1"><?= e($c['patient_name']) ?></h4><div class="text-muted"><?= e($c['booking_ref']) ?></div></div>
        <div class="text-end">
          <span class="badge-status status-<?= e($c['payment_status']) ?>"><?= e($c['payment_status'] === 'pending' ? 'Unpaid' : $c['payment_status']) ?></span>
          <span class="badge-status status-<?= e($c['booking_status']) ?>"><?= e(str_replace('_', ' ', $c['booking_status'])) ?></span>
        </div>
      </div>
      <?php if (!empty($c['admin_notes']) && stripos($c['admin_notes'], 'SLOT CONFLICT') === 0): ?>
        <div class="alert alert-warning py-2"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($c['admin_notes']) ?></div>
      <?php endif; ?>
      <table class="table table-borderless mb-0">
        <tr><th width="170">Consultation</th><td><?= e(consult_when($c)) ?></td></tr>
        <tr><th>Mode</th><td><?= e(consult_mode_label($c['consult_mode'])) ?></td></tr>
        <tr><th>Phone</th><td><a href="tel:<?= e($c['phone']) ?>"><?= e($c['phone']) ?></a></td></tr>
        <tr><th>Email</th><td><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></td></tr>
        <tr><th>Age / Gender</th><td><?= e($c['age'] ?: '—') ?> / <?= e($c['gender'] ?: '—') ?></td></tr>
        <tr><th>City</th><td><?= e($c['city'] ?: '—') ?></td></tr>
        <tr><th>Health concern</th><td><?= nl2br(e($c['concern'])) ?></td></tr>
        <tr><th>Amount</th><td><?= e(consult_money((float) $c['amount'])) ?></td></tr>
        <tr><th>Razorpay order</th><td><small><?= e($c['razorpay_order_id'] ?: '—') ?></small></td></tr>
        <tr><th>Razorpay payment</th><td><small><?= e($c['razorpay_payment_id'] ?: '—') ?></small></td></tr>
        <tr><th>Booked on</th><td><?= e(date('d M Y, H:i', strtotime($c['created_at']))) ?></td></tr>
        <tr><th>Paid on</th><td><?= $c['paid_at'] ? e(date('d M Y, H:i', strtotime($c['paid_at']))) : '—' ?></td></tr>
      </table>
    </div>
  </div>

  <div class="col-lg-5">
    <form method="POST" class="panel p-4 mb-3">
      <?= csrf_field() ?><input type="hidden" name="action" value="save">
      <h6 class="mb-3">Manage booking</h6>
      <label class="form-label">Status</label>
      <select name="booking_status" class="form-select mb-3" <?= $c['payment_status'] !== 'paid' ? 'disabled' : '' ?>>
        <?php foreach (['confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $l): ?>
          <option value="<?= e($k) ?>" <?= $c['booking_status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="form-label">Meeting link (Meet / Zoom)</label>
      <input type="url" name="meeting_link" class="form-control mb-3" value="<?= e($c['meeting_link']) ?>" placeholder="https://meet.google.com/...">
      <label class="form-label">Admin notes (private)</label>
      <textarea name="admin_notes" class="form-control mb-3" rows="3"><?= e($c['admin_notes']) ?></textarea>
      <button class="btn btn-primary"><i class="fa-solid fa-check"></i> Save</button>
      <a href="index.php" class="btn btn-outline-secondary">Back</a>
    </form>

    <div class="panel p-4">
      <h6 class="mb-3">Confirmation messages</h6>
      <?php if (!$log): ?>
        <p class="text-muted small mb-2"><?= $c['payment_status'] === 'paid' ? 'No delivery log yet (channels may be switched off in settings).' : 'Sent automatically after payment.' ?></p>
      <?php else: ?>
        <ul class="list-unstyled small mb-3">
          <?php foreach ($log as $k => $r): ?>
            <li class="mb-1"><i class="fa-solid <?= $r['ok'] ? 'fa-circle-check text-success' : 'fa-circle-xmark text-danger' ?>"></i>
              <strong><?= e(ucwords(str_replace('_', ' ', $k))) ?></strong> <span class="text-muted">- <?= e($r['detail']) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <div class="d-flex gap-2 flex-wrap">
        <?php if ($c['payment_status'] === 'paid'): ?>
        <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="resend">
          <button class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-paper-plane"></i> Resend all</button></form>
        <?php endif; ?>
        <a class="btn btn-sm btn-success" target="_blank" rel="noopener" href="<?= e(build_whatsapp_link(consult_normalize_phone($c['phone']), $waMsg)) ?>"><i class="fa-brands fa-whatsapp"></i> WhatsApp patient</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
