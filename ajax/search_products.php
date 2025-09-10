<?php
require_once __DIR__ . '/../config/config.php';
if (!is_logged_in()) http_response_code(401) && exit;

$data = json_decode(file_get_contents('php://input'), true);
$query = sanitize_input($data['query'] ?? '');

$results = [];
if ($query) {
    $products = fetch_all(
        "SELECT product_id, sku, name FROM products 
         WHERE status='active' AND (sku LIKE ? OR name LIKE ?) LIMIT 10",
        ["%$query%", "%$query%"]
    );
    foreach ($products as $p) {
        $results[] = [
            'id' => $p['product_id'],
            'title' => $p['sku'].' - '.$p['name']
        ];
    }
}
echo json_encode(['success'=>true, 'results'=>$results]);
