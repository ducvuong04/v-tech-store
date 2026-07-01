<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

header('Content-Type: application/json');

$orderNumber = $_GET['order_number'] ?? '';

if (empty($orderNumber)) {
    echo json_encode(['success' => false, 'message' => 'Missing order number']);
    exit;
}

$order = DB::queryOne("SELECT payment_status FROM orders WHERE order_number = ?", [$orderNumber]);

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

echo json_encode([
    'success' => true,
    'payment_status' => $order['payment_status']
]);
