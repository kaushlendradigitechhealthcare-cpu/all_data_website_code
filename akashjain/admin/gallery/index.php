<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pdo = db();
$search = clean_input($_GET['q'] ?? '');
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));

$where = [];
$params = [];
if ($search !== '') { $where[] = "(title LIKE :q OR category LIKE :q2)"; $params['q'] = "%$search%"; $params['q2'] = "%$search%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM gallery $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM gallery $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$gallery = $stmt->fetchAll();

$pageTitle = 'Gallery Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search gallery..." style="width:220px">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i></button>
    </form>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Gallery Image</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Image</th><th>Title</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$gallery): ?><tr><td colspan="5" class="text-center text-muted py-4">No gallery images found.</td></tr><?php endif; ?>
      <?php foreach ($gallery as $g): ?>
        <tr>
          <td><img src="<?= $g['image'] ? UPLOAD_URL.'/'.e(upload_rel($g['image'],'gallery')) : ADMIN_URL.'/assets/images/no-image.png' ?>" class="thumb-img" alt="<?= e($g['alt_text']) ?>"></td>
          <td><?= e($g['title']) ?></td>
          <td><?= e($g['category'] ?: '—') ?></td>
          <td><span class="badge-status status-<?= $g['status']==='active'?'active':'inactive' ?>"><?= e(ucfirst($g['status'])) ?></span></td>
          <td class="text-end">
            <a href="edit.php?id=<?= (int)$g['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$g['id'] ?>"><i class="fa-solid fa-trash"></i></button>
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
        <li class="page-item <?= $i===$p['currentPage']?'active':'' ?>"><a class="page-link" href="?page=<?= $i ?>&q=<?= urlencode($search) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul></nav>
  </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', () => confirmDelete(btn.dataset.url)));
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>