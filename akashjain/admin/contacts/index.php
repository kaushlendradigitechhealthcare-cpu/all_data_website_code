<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pdo = db();
$search = clean_input($_GET['q'] ?? '');
$statusFilter = clean_input($_GET['status'] ?? '');
$dateFrom = clean_input($_GET['from'] ?? '');
$dateTo = clean_input($_GET['to'] ?? '');
$perPage = 15;
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($search !== '') {
    $where[] = "(name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR subject LIKE :q4)";
    $params += ['q1' => "%$search%", 'q2' => "%$search%", 'q3' => "%$search%", 'q4' => "%$search%"];
}
if (in_array($statusFilter, ['unread', 'read', 'contacted'], true)) {
    $where[] = "status = :status";
    $params['status'] = $statusFilter;
}
if ($dateFrom !== '') { $where[] = "DATE(submitted_at) >= :from"; $params['from'] = $dateFrom; }
if ($dateTo !== '') { $where[] = "DATE(submitted_at) <= :to"; $params['to'] = $dateTo; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM contact_enquiries $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM contact_enquiries $whereSql ORDER BY submitted_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$enquiries = $stmt->fetchAll();

$waCountryCode = get_setting('contact', 'whatsapp_country_code', '91');
$waNumber = get_setting('contact', 'whatsapp_number', '');

$pageTitle = 'Contact Enquiries';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search..." style="width:180px">
      <select name="status" class="form-select form-select-sm" style="width:140px">
        <option value="">All Status</option>
        <option value="unread" <?= $statusFilter==='unread'?'selected':'' ?>>Unread</option>
        <option value="read" <?= $statusFilter==='read'?'selected':'' ?>>Read</option>
        <option value="contacted" <?= $statusFilter==='contacted'?'selected':'' ?>>Contacted</option>
      </select>
      <input type="date" name="from" value="<?= e($dateFrom) ?>" class="form-control form-control-sm" style="width:150px">
      <input type="date" name="to" value="<?= e($dateTo) ?>" class="form-control form-control-sm" style="width:150px">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>
    <a href="export.php?<?= http_build_query(['q'=>$search,'status'=>$statusFilter,'from'=>$dateFrom,'to'=>$dateTo]) ?>" class="btn btn-success btn-sm">
      <i class="fa-solid fa-file-csv"></i> Export CSV
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$enquiries): ?><tr><td colspan="7" class="text-center text-muted py-4">No enquiries found.</td></tr><?php endif; ?>
      <?php foreach ($enquiries as $en): ?>
        <tr class="<?= $en['status']==='unread' ? 'fw-semibold' : '' ?>">
          <td><?= e($en['name']) ?></td>
          <td><?= e($en['phone']) ?></td>
          <td><?= e($en['email'] ?: '—') ?></td>
          <td><?= e($en['subject'] ?: '—') ?></td>
          <td><span class="badge-status status-<?= e($en['status']) ?>"><?= e(ucfirst($en['status'])) ?></span></td>
          <td><?= date('d M Y, H:i', strtotime($en['submitted_at'])) ?></td>
          <td class="text-end">
            <a href="view.php?id=<?= (int)$en['id'] ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="fa-solid fa-eye"></i></a>
            <?php if ($waNumber): ?>
              <a href="<?= e(build_whatsapp_link($waCountryCode . $waNumber, format_enquiry_for_whatsapp($en))) ?>" target="_blank" class="btn btn-sm btn-outline-success" title="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            <?php endif; ?>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$en['id'] ?>" title="Delete"><i class="fa-solid fa-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($p['total_pages'] > 1): ?>
  <div class="p-3">
    <nav><ul class="pagination pagination-sm mb-0">
      <?php for ($i = 1; $i <= $p['total_pages']; $i++): ?>
        <li class="page-item <?= $i===$p['current']?'active':'' ?>">
          <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>&from=<?= urlencode($dateFrom) ?>&to=<?= urlencode($dateTo) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', () => confirmDelete(btn.dataset.url)));
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
