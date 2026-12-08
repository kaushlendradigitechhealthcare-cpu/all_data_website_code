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
if ($search !== '') { $where[] = "title LIKE :q"; $params['q'] = "%$search%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) c FROM videos $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetch()['c'];
$p = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM videos $whereSql ORDER BY created_at DESC LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('lim', $perPage, PDO::PARAM_INT);
$stmt->bindValue('off', $p['offset'], PDO::PARAM_INT);
$stmt->execute();
$videos = $stmt->fetchAll();

$pageTitle = 'Video Management';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="panel">
  <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <form class="d-flex gap-2" method="GET">
      <input type="text" name="q" value="<?= e($search) ?>" class="form-control form-control-sm" placeholder="Search videos..." style="width:220px">
      <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-filter"></i> Search</button>
    </form>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Video</a>
  </div>

  <div class="video-grid p-3">
    <?php if (!$videos): ?><p class="text-muted text-center py-4">No videos found.</p><?php endif; ?>
    <?php foreach ($videos as $v): ?>
      <div class="video-card">
        <div class="video-thumb-wrap" data-bs-toggle="modal" data-bs-target="#previewModal" data-yt="<?= e($v['youtube_video_id']) ?>">
          <img src="<?= e(video_thumb_url($v)) ?>" alt="<?= e($v['title']) ?>">
          <div class="play-overlay"><i class="fa-solid fa-play"></i></div>
        </div>
        <div class="video-card-body">
          <div class="d-flex justify-content-between">
            <strong class="text-truncate"><?= e($v['title']) ?></strong>
            <span class="badge-status status-<?= $v['status']==='active'?'active':'inactive' ?>"><?= e(ucfirst($v['status'])) ?></span>
          </div>
          <div class="mt-2 d-flex gap-2">
            <a href="edit.php?id=<?= (int)$v['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-url="delete.php?id=<?= (int)$v['id'] ?>"><i class="fa-solid fa-trash"></i></button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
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

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Video Preview</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body ratio ratio-16x9">
        <iframe id="previewFrame" src="" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => btn.addEventListener('click', () => confirmDelete(btn.dataset.url)));
document.getElementById('previewModal').addEventListener('show.bs.modal', e => {
  const yt = e.relatedTarget.dataset.yt;
  document.getElementById('previewFrame').src = 'https://www.youtube.com/embed/' + yt;
});
document.getElementById('previewModal').addEventListener('hidden.bs.modal', () => {
  document.getElementById('previewFrame').src = '';
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
