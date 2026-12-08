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
if ($search !== '') { $where[] = "(name LIKE :q OR content LIKE :q2)"; $params['q'] = "%$search%"; $params['q2'] = "%$search%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM testimonials $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM testimonials $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$testimonials = $stmt->fetchAll();

$pageTitle = 'Testimonials Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search testimonials..." style="width:220px">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i></button>
    </form>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Testimonial</a>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead><tr><th>Photo</th><th>Name</th><th>Designation</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
      <?php if (!$testimonials): ?><tr><td colspan="6" class="text-center text-muted py-4">No testimonials found.</td></tr><?php endif; ?>
      <?php foreach ($testimonials as $t): ?>
        <tr>
          <td><img src="<?= $t['profile_image'] ? UPLOAD_URL.'/'.e(upload_rel($t['profile_image'],'testimonials')) : ADMIN_URL.'/assets/images/avatar-placeholder.png' ?>" class="thumb-img rounded-circle"></td>
          <td><?= e($t['name']) ?></td>
          <td><?= e($t['designation'] ?: '—') ?></td>
          <td><?= star_html((int)$t['rating']) ?></td>
          <td><span class="badge-status status-<?= $t['status']==='active'?'active':'inactive' ?>"><?= e(ucfirst($t['status'])) ?></span></td>
          <td class="text-end">
            <a href="edit.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$t['id'] ?>"><i class="fa-solid fa-trash"></i></button>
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