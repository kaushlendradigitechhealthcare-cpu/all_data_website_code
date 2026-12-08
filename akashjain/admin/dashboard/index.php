<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pdo = db();
$counts = [];
require_once __DIR__ . '/../includes/consultation.php';
try { consult_ensure_tables(); } catch (Throwable $e) {}
// label => [table, optional WHERE]
$cards = [
    'blogs' => ['blogs'], 'videos' => ['videos'], 'services' => ['services'],
    'testimonials' => ['testimonials'], 'enquiries' => ['contact_enquiries'], 'gallery' => ['gallery'],
    'consultations' => ['consultations', "payment_status = 'paid'"],
];
foreach ($cards as $label => $def) {
    try {
        $counts[$label] = (int) $pdo->query("SELECT COUNT(*) c FROM `{$def[0]}`" . (isset($def[1]) ? " WHERE {$def[1]}" : ''))->fetch()['c'];
    } catch (Throwable $e) {
        $counts[$label] = 0;
    }
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row g-3">
  <?php foreach ($counts as $label => $count): ?>
    <div class="col-md-3 col-sm-6">
      <div class="panel p-3 bg-white rounded shadow-sm text-center">
        <div class="fs-3 fw-bold"><?= (int) $count ?></div>
        <div class="text-muted text-capitalize"><?= e($label) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
