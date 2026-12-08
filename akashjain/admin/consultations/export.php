<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/consultation.php';
require_login();
consult_ensure_tables();

$search = clean_input($_GET['q'] ?? '');
$pay = array_key_exists('pay', $_GET) ? clean_input($_GET['pay']) : 'paid';
$status = clean_input($_GET['status'] ?? '');
$from = clean_input($_GET['from'] ?? '');
$to = clean_input($_GET['to'] ?? '');

$where = []; $params = [];
if ($search !== '') { $where[] = '(patient_name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR booking_ref LIKE :q4)'; $params += ['q1' => "%$search%", 'q2' => "%$search%", 'q3' => "%$search%", 'q4' => "%$search%"]; }
if (in_array($pay, ['paid', 'pending', 'failed'], true)) { $where[] = 'payment_status = :pay'; $params['pay'] = $pay; }
if (in_array($status, ['pending_payment', 'confirmed', 'completed', 'cancelled'], true)) { $where[] = 'booking_status = :st'; $params['st'] = $status; }
if ($from !== '') { $where[] = 'preferred_date >= :from'; $params['from'] = $from; }
if ($to !== '')   { $where[] = 'preferred_date <= :to';   $params['to'] = $to; }
$sql = 'SELECT * FROM consultations ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC';
$st = db()->prepare($sql);
$st->execute($params);

log_activity('Exported consultations to CSV');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=consultations-' . date('Y-m-d-His') . '.csv');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
fputcsv($out, ['Booking ID', 'Patient', 'Phone', 'Email', 'Age', 'Gender', 'City', 'Mode', 'Date', 'Time', 'Amount', 'Payment', 'Status', 'Payment ID', 'Concern', 'Booked at', 'Paid at']);
foreach ($st->fetchAll() as $r) {
    // prefix risky cell starts so Excel does not treat user text as a formula
    $safe = static fn($v) => (is_string($v) && $v !== '' && strpbrk($v[0], '=+-@') !== false) ? "'" . $v : $v;
    fputcsv($out, [$r['booking_ref'], $safe($r['patient_name']), $r['phone'], $r['email'], $r['age'], $r['gender'], $safe($r['city']),
        $r['consult_mode'], $r['preferred_date'], $r['preferred_time'], $r['amount'], $r['payment_status'], $r['booking_status'],
        $r['razorpay_payment_id'], $safe($r['concern']), $r['created_at'], $r['paid_at']]);
}
fclose($out);
exit;
