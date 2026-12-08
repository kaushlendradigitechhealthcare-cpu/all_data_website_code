<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$search = clean_input($_GET['q'] ?? '');
$statusFilter = clean_input($_GET['status'] ?? '');
$dateFrom = clean_input($_GET['from'] ?? '');
$dateTo = clean_input($_GET['to'] ?? '');

$where = [];
$params = [];
if ($search !== '') { $where[] = "(name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR subject LIKE :q4)"; $params += ['q1' => "%$search%", 'q2' => "%$search%", 'q3' => "%$search%", 'q4' => "%$search%"]; }
if (in_array($statusFilter, ['unread','read','contacted'], true)) { $where[] = "status = :status"; $params['status'] = $statusFilter; }
if ($dateFrom !== '') { $where[] = "DATE(submitted_at) >= :from"; $params['from'] = $dateFrom; }
if ($dateTo !== '') { $where[] = "DATE(submitted_at) <= :to"; $params['to'] = $dateTo; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = db()->prepare("SELECT * FROM contact_enquiries $whereSql ORDER BY submitted_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

log_activity('Exported enquiries to CSV');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=enquiries-' . date('Y-m-d-His') . '.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Subject', 'Message', 'IP Address', 'Status', 'Submitted At']);
foreach ($rows as $r) {
    fputcsv($out, [$r['id'], $r['name'], $r['phone'], $r['email'], $r['subject'], $r['message'], $r['ip_address'], $r['status'], $r['submitted_at']]);
}
fclose($out);
exit;
