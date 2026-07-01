<?php
// api/get_order_details.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';

// Allow staff/admin (orders permission check could be added if needed)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$order_number = $_GET['order_number'] ?? '';

if (empty($order_number)) {
    echo json_encode(['success' => false, 'error' => 'Missing order number']);
    exit;
}

// Strip '#' if user entered it
$order_number = str_replace('#', '', $order_number);

// Find order
$order = DB::queryOne("SELECT * FROM orders WHERE order_number = ?", [$order_number]);

if (!$order) {
    echo json_encode(['success' => false, 'error' => 'Không tìm thấy mã đơn hàng này.']);
    exit;
}

if ($order['status'] !== 'completed') {
    echo json_encode(['success' => false, 'error' => 'Đơn hàng này chưa hoàn thành, không thể tạo phiếu bảo hành.']);
    exit;
}

// Get order items (products)
$items = DB::query("
    SELECT oi.product_id, p.name, p.thumbnail, oi.quantity, oi.color, oi.storage 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
", [$order['id']]);

echo json_encode([
    'success' => true,
    'data' => [
        'order_id' => $order['id'],
        'order_date' => $order['created_at'],
        'user_id' => $order['user_id'],
        'customer_name' => $order['full_name'],
        'customer_phone' => $order['phone'],
        'items' => $items
    ]
]);
