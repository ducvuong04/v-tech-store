<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Order.php';
require_once __DIR__ . '/../../app/Models/Product.php';

header('Content-Type: application/json');

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method không hợp lệ.']);
    exit;
}

$orderId = isset($_POST['order_id']) ? (int) $_POST['order_id'] : 0;
if ($orderId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Thiếu order_id.']);
    exit;
}

try {
    $order = Order::getById($orderId);

    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Đơn hàng không tồn tại.']);
        exit;
    }

    if ($order['user_id'] != $userId) {
        echo json_encode(['success' => false, 'message' => 'Bạn không có quyền hủy đơn hàng này.']);
        exit;
    }

    // Chỉ cho phép hủy nếu trạng thái là pending (0)
    if ($order['status'] !== 'pending') { 
        echo json_encode(['success' => false, 'message' => 'Chỉ có thể hủy đơn hàng đang chờ xác nhận.']);
        exit;
    }

    // Call central method which also takes care of stock and flash sales
    $success = Order::updateStatus($orderId, 'cancelled');
    
    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Hủy đơn hàng thành công.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi khi cập nhật trạng thái đơn hàng.']);
    }
} catch (Exception $e) {
    error_log("Cancel order error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi hủy đơn hàng.']);
}
