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
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($search !== '') {
    $where[] = "(name LIKE :q OR short_description LIKE :q2)";
    $params['q'] = "%$search%"; $params['q2'] = "%$search%";
}
if (in_array($statusFilter, ['active', 'inactive'], true)) {
    $where[] = "status = :status";
    $params['status'] = $statusFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM services $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM services $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$services = $stmt->fetchAll();

$pageTitle = 'Services Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search services..." style="width:220px">
      <select name="status" class="form-select form-select-sm" style="width:150px">
        <option value="">All Status</option>
        <option value="active" <?= $statusFilter==='active'?'selected':'' ?>>Active</option>
        <option value="inactive" <?= $statusFilter==='inactive'?'selected':'' ?>>Inactive</option>
      </select>
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Service</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Image</th><th>Name</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$services): ?><tr><td colspan="5" class="text-center text-muted py-4">No services found.</td></tr><?php endif; ?>
      <?php foreach ($services as $s): ?>
        <tr>
          <td><img src="<?= $s['image'] ? UPLOAD_URL.'/'.e(upload_rel($s['image'],'services')) : ADMIN_URL.'/assets/images/no-image.png' ?>" class="thumb-img"></td>
          <td><?= e($s['name']) ?></td>
          <td>
            <form method="POST" action="toggle-status.php" class="d-inline">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button type="submit" class="badge-status-btn status-<?= $s['status'] ?>"><?= e(ucfirst($s['status'])) ?></button>
            </form>
          </td>
          <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
          <td class="text-end">
            <a href="edit.php?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$s['id'] ?>" title="Delete"><i class="fa-solid fa-trash"></i></button>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($p['totalPages'] > 1): ?>
  <div class="p-3">
    <nav><ul class="pagination pagination-sm mb-0">
      <?php for ($i = 1; $i <= $p['totalPages']; $i++): ?>
        <li class="page-item <?= $i===$p['currentPage']?'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul></nav>
  </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', () => confirmDelete(btn.dataset.url)));
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
