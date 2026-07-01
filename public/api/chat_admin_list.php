<?php
// public/api/chat_admin_list.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

require_once __DIR__ . '/../../app/Models/AIChatbot.php';

header('Content-Type: application/json; charset=utf-8');

$user = currentUser();
if (!$user || $user['role'] !== 'admin') {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

try {
    // Cập nhật trạng thái hoạt động của Admin
    AIChatbot::updateSetting('last_admin_activity', date('Y-m-d H:i:s'));

    // Lấy danh sách khách hàng có chat, đếm số tin nhắn chưa đọc và lấy thời gian tin nhắn mới nhất
    $sql = "
        SELECT 
            u.id as customer_id, 
            CONCAT(u.first_name, ' ', u.last_name) as customer_name,
            u.email as customer_email,
            u.avatar as customer_avatar,
            u.chat_needs_human,
            MAX(c.created_at) as last_msg_time,
            SUM(CASE WHEN c.is_read = 0 AND c.is_admin_reply = 0 THEN 1 ELSE 0 END) as unread_count,
            (SELECT message FROM chat_messages c2 WHERE (c2.sender_id = u.id AND c2.is_admin_reply = 0) OR (c2.receiver_id = u.id AND c2.is_admin_reply IN (1, 2)) ORDER BY c2.id DESC LIMIT 1) as last_message,
            MAX(CASE WHEN c.is_admin_reply = 0 THEN c.created_at ELSE NULL END) as last_customer_activity
        FROM users u
        JOIN chat_messages c ON (c.sender_id = u.id AND c.is_admin_reply = 0) OR (c.receiver_id = u.id AND c.is_admin_reply IN (1, 2))
        GROUP BY u.id, u.first_name, u.last_name, u.email, u.avatar, u.chat_needs_human
        ORDER BY unread_count DESC, last_msg_time DESC
    ";
    
    $customers = DB::query($sql);
    
    jsonResponse(['success' => true, 'data' => $customers]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi server'], 500);
}
