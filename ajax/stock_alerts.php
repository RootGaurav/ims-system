<?php
require_once __DIR__ . '/../config/config.php';
require_once IMS_ROOT . '/classes/Stock.php';
if (!is_logged_in()) http_response_code(401) && exit;

$stockObj = new Stock();
$alerts = $stockObj->getStockAlerts();

$response = [];
foreach ($alerts as $a) {
    $response[] = [
        'alert_id' => $a['alert_id'],
        'product_name' => $a['product_name'],
        'location_name' => $a['location_name'],
        'alert_type' => $a['alert_type'],
        'current_quantity' => $a['current_quantity']
    ];
}

echo json_encode(['success'=>true, 'alerts'=>$response]);
