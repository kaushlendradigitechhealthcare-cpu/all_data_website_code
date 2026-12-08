<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/consultation.php';
require_login();
consult_ensure_tables();

$pdo = db();
$search   = clean_input($_GET['q'] ?? '');
$pay      = array_key_exists('pay', $_GET) ? clean_input($_GET['pay']) : 'paid';   // default: only paid bookings
$status   = clean_input($_GET['status'] ?? '');
$dateFrom = clean_input($_GET['from'] ?? '');
$dateTo   = clean_input($_GET['to'] ?? '');
$perPage  = 15;
$page     = max(1, (int) ($_GET['page'] ?? 1));

$where = []; $params = [];
if ($search !== '') {
    $where[] = '(patient_name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR booking_ref LIKE :q4)';
    $params += ['q1' => "%$search%", 'q2' => "%$search%", 'q3' => "%$search%", 'q4' => "%$search%"];
}
if (in_array($pay, ['paid', 'pending', 'failed'], true)) { $where[] = 'payment_status = :pay'; $params['pay'] = $pay; }
if (in_array($status, ['pending_payment', 'confirmed', 'completed', 'cancelled'], true)) { $where[] = 'booking_status = :st'; $params['st'] = $status; }
if ($dateFrom !== '') { $where[] = 'preferred_date >= :from'; $params['from'] = $dateFrom; }
if ($dateTo !== '')   { $where[] = 'preferred_date <= :to';   $params['to'] = $dateTo; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$cnt = $pdo->prepare("SELECT COUNT(*) c FROM consultations $whereSql");
$cnt->execute($params);
$p = paginate((int) $cnt->fetch()['c'], $perPage, $page);

$st = $pdo->prepare("SELECT * FROM consultations $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $st->bindValue($k, $v); }
$st->bindValue('lim', $perPage, PDO::PARAM_INT);
$st->bindValue('off', $p['offset'], PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

// Summary cards
$today = date('Y-m-d');
$sum = $pdo->query("SELECT
    SUM(payment_status='paid') paid_cnt,
    SUM(payment_status='paid' AND booking_status='confirmed' AND preferred_date >= '$today') upcoming,
    SUM(payment_status='paid' AND preferred_date = '$today') today_cnt,
    COALESCE(SUM(CASE WHEN payment_status='paid' THEN amount END),0) revenue
    FROM consultations")->fetch();

$pageTitle = 'Online Consultations';
require_once __DIR__ . '/../includes/header.php';
$qs = ['q' => $search, 'pay' => $pay, 'status' => $status, 'from' => $dateFrom, 'to' => $dateTo];
?>

<div class="row g-3 mb-3">
  <div class="col-6 col-md-3"><div class="panel p-3 text-center"><div class="fs-3 fw-bold"><?= (int) $sum['paid_cnt'] ?></div><div class="text-muted small">Paid bookings</div></div></div>
  <div class="col-6 col-md-3"><div class="panel p-3 text-center"><div class="fs-3 fw-bold"><?= (int) $sum['upcoming'] ?></div><div class="text-muted small">Upcoming</div></div></div>
  <div class="col-6 col-md-3"><div class="panel p-3 text-center"><div class="fs-3 fw-bold"><?= (int) $sum['today_cnt'] ?></div><div class="text-muted small">Today</div></div></div>
  <div class="col-6 col-md-3"><div class="panel p-3 text-center"><div class="fs-3 fw-bold"><?= e(consult_money((float) $sum['revenue'])) ?></div><div class="text-muted small">Collected</div></div></div>
</div>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Name, phone, email, ID" style="width:190px">
      <select name="pay" class="form-select form-select-sm" style="width:130px">
        <option value="all" <?= $pay === 'all' ? 'selected' : '' ?>>All payments</option>
        <option value="paid" <?= $pay === 'paid' ? 'selected' : '' ?>>Paid</option>
        <option value="pending" <?= $pay === 'pending' ? 'selected' : '' ?>>Unpaid / abandoned</option>
        <option value="failed" <?= $pay === 'failed' ? 'selected' : '' ?>>Failed</option>
      </select>
      <select name="status" class="form-select form-select-sm" style="width:140px">
        <option value="">Any status</option>
        <?php foreach (['confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'pending_payment' => 'Pending payment'] as $k => $l): ?>
          <option value="<?= e($k) ?>" <?= $status === $k ? 'selected' : '' ?>><?= e($l) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="date" name="from" value="<?= e($dateFrom) ?>" class="form-control form-control-sm" style="width:145px" title="Consultation date from">
      <input type="date" name="to" value="<?= e($dateTo) ?>" class="form-control form-control-sm" style="width:145px" title="Consultation date to">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>
    <div class="d-flex gap-2">
      <a href="../settings/consultation.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-gear"></i> Settings</a>
      <a href="export.php?<?= e(http_build_query($qs)) ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Booking ID</th><th>Patient</th><th>Consultation</th><th>Mode</th><th>Amount</th><th>Payment</th><th>Status</th><th>Booked on</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$rows): ?><tr><td colspan="9" class="text-center text-muted py-4">No consultations found.</td></tr><?php endif; ?>
      <?php foreach ($rows as $r):
        $waMsg = 'Hello ' . $r['patient_name'] . ', this is regarding your online consultation ' . $r['booking_ref'] . ' on ' . consult_when($r) . '.';
      ?>
        <tr>
          <td><a href="view.php?id=<?= (int) $r['id'] ?>" class="fw-semibold"><?= e($r['booking_ref']) ?></a></td>
          <td><?= e($r['patient_name']) ?><br><small class="text-muted"><?= e($r['phone']) ?></small></td>
          <td><?= e(date('d M Y', strtotime($r['preferred_date']))) ?><br><small class="text-muted"><?= e($r['preferred_time']) ?></small></td>
          <td><?= e(ucfirst($r['consult_mode'])) ?></td>
          <td><?= e(consult_money((float) $r['amount'])) ?></td>
          <td><span class="badge-status status-<?= e($r['payment_status']) ?>"><?= e($r['payment_status'] === 'pending' ? 'Unpaid' : $r['payment_status']) ?></span></td>
          <td><span class="badge-status status-<?= e($r['booking_status']) ?>"><?= e(str_replace('_', ' ', $r['booking_status'])) ?></span></td>
          <td><small><?= e(date('d M Y, H:i', strtotime($r['created_at']))) ?></small></td>
          <td class="text-end text-nowrap">
            <a href="view.php?id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="fa-solid fa-eye"></i></a>
            <a href="<?= e(build_whatsapp_link(consult_normalize_phone($r['phone']), $waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success" title="WhatsApp patient"><i class="fa-brands fa-whatsapp"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int) $r['id'] ?>" title="Delete"><i class="fa-solid fa-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($p['total_pages'] > 1): ?>
  <div class="p-3"><nav><ul class="pagination pagination-sm mb-0">
    <?php for ($i = 1; $i <= $p['total_pages']; $i++): ?>
      <li class="page-item <?= $i === $p['current'] ? 'active' : '' ?>"><a class="page-link" href="?<?= e(http_build_query($qs + ['page' => $i])) ?>"><?= $i ?></a></li>
    <?php endfor; ?>
  </ul></nav></div>
  <?php endif; ?>
</div>

<script>document.querySelectorAll('.btn-delete').forEach(b => b.addEventListener('click', () => confirmDelete(b.dataset.url)));</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
