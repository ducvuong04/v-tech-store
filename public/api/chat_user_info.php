<?php
// public/api/chat_user_info.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

$user = currentUser();
if (!$user || $user['role'] !== 'admin') {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$customerId = (int)get('customer_id');
if (!$customerId) {
    jsonResponse(['success' => false, 'message' => 'Thiếu customer_id']);
}

try {
    // 1. Lấy thông tin user
    $customer = DB::queryOne("SELECT id, first_name, last_name, email, phone, avatar, created_at FROM users WHERE id = ?", [$customerId]);
    
    if (!$customer) {
        jsonResponse(['success' => false, 'message' => 'Không tìm thấy khách hàng']);
    }
    
    // Tính số ngày đã tham gia
    $daysJoined = floor((time() - strtotime($customer['created_at'])) / (60 * 60 * 24));
    $customer['days_joined'] = $daysJoined;

    // 2. Lấy 3 đơn hàng gần nhất
    $orders = DB::query("SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 3", [$customerId]);
    
    // 3. Tính tổng chi tiêu
    $totalSpentRow = DB::queryOne("SELECT SUM(total) as total_spent FROM orders WHERE user_id = ? AND status = 'completed'", [$customerId]);
    $totalSpent = $totalSpentRow['total_spent'] ?? 0;
    
    // Phân loại khách hàng cơ bản
    $rank = 'Thành viên mới';
    if ($totalSpent > 50000000) $rank = 'Khách hàng VIP';
    elseif ($totalSpent > 10000000) $rank = 'Khách hàng Thân thiết';
    
    $customer['total_spent'] = $totalSpent;
    $customer['rank'] = $rank;

    jsonResponse([
        'success' => true,
        'data' => [
            'customer' => $customer,
            'orders' => $orders
        ]
    ]);

} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi server']);
}
