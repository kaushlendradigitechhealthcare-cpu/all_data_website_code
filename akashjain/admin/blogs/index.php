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
    $where[] = "(title LIKE :q OR short_description LIKE :q2)";
    $params['q'] = "%$search%"; $params['q2'] = "%$search%";
}
if (in_array($statusFilter, ['draft', 'published'], true)) {
    $where[] = "status = :status";
    $params['status'] = $statusFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM blogs $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM blogs $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$blogs = $stmt->fetchAll();

$pageTitle = 'Blog Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search blogs..." style="width:220px">
      <select name="status" class="form-select form-select-sm" style="width:150px">
        <option value="">All Status</option>
        <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
      </select>
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Blog</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Image</th><th>Title</th><th>Author</th><th>Status</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$blogs): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No blogs found.</td></tr>
      <?php endif; ?>
      <?php foreach ($blogs as $b): ?>
        <tr>
          <td>
            <img src="<?= $b['featured_image'] ? UPLOAD_URL.'/'.e(upload_rel($b['featured_image'],'blogs')) : ADMIN_URL.'assets/images/no-image.png' ?>" class="thumb-img" alt="">
          </td>
          <td><?= e($b['title']) ?></td>
          <td><?= e($b['author'] ?: '—') ?></td>
          <td><span class="badge-status status-<?= $b['status']==='published'?'active':'inactive' ?>"><?= e(ucfirst($b['status'])) ?></span></td>
          <td><?= date('d M Y', strtotime($b['created_at'])) ?></td>
          <td class="text-end">
            <a href="view.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="fa-solid fa-eye"></i></a>
            <a href="edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$b['id'] ?>" title="Delete"><i class="fa-solid fa-trash"></i></button>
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
        <li class="page-item <?= $i === $p['currentPage'] ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul></nav>
  </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
  btn.addEventListener('click', () => confirmDelete(btn.dataset.url));
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
