<?php
/** AJAX: available time slots for a date. GET ?date=YYYY-MM-DD  ->  JSON */
require_once __DIR__ . '/admin/includes/consultation.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$date = preg_replace('/[^0-9-]/', '', (string) ($_GET['date'] ?? ''));
try {
    consult_ensure_tables();
    if (!consult_day_allowed($date)) {
        echo json_encode(['ok' => true, 'day_ok' => false, 'slots' => []]);
        exit;
    }
    echo json_encode(['ok' => true, 'day_ok' => true, 'slots' => consult_slots_for_date($date)]);
} catch (Throwable $e) {
    error_log('consultation-slots.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not load time slots.']);
}
