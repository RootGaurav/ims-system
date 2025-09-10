<?php
require_once __DIR__ . '/../config/config.php';
if (!is_logged_in()) http_response_code(401) && exit;

$data = json_decode(file_get_contents('php://input'), true);
$alert_id = intval($data['alert_id'] ?? 0);

if ($alert_id) {
    execute_query("UPDATE stock_alerts SET status='resolved' WHERE alert_id=?", [$alert_id]);
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Invalid alert ID']);
}
