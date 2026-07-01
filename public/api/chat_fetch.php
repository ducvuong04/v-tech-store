<?php
// public/api/chat_fetch.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

$user = currentUser();
if (!$user) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

// Nếu là Admin, có thể truyền customer_id để lấy lịch sử chat với khách đó
// Nếu là Khách, customer_id mặc định là ID của chính khách đó.
$customerId = ($user['role'] === 'admin') ? (int)get('customer_id') : $user['id'];
$lastId = (int)get('last_id', 0); // Polling: Chỉ lấy các tin nhắn mới hơn last_id

if (!$customerId) {
    jsonResponse(['success' => true, 'data' => []]);
}

try {
    // Nếu Admin đang mở chat với khách, đánh dấu các tin nhắn khách gửi là đã đọc và tắt cờ hỗ trợ gấp
    if ($user['role'] === 'admin') {
        DB::execute("UPDATE chat_messages SET is_read = 1 WHERE sender_id = ? AND is_admin_reply = 0", [$customerId]);
        DB::execute("UPDATE users SET chat_needs_human = 0 WHERE id = ?", [$customerId]);
    } else {
        // Nếu khách đang mở, đánh dấu các tin nhắn Admin hoặc AI gửi cho mình là đã đọc
        DB::execute("UPDATE chat_messages SET is_read = 1 WHERE receiver_id = ? AND is_admin_reply IN (1, 2)", [$customerId]);
    }

    $sql = "SELECT id, sender_id, receiver_id, message, is_admin_reply, created_at 
            FROM chat_messages 
            WHERE ( (sender_id = ? AND is_admin_reply = 0) 
                 OR (receiver_id = ? AND is_admin_reply IN (1, 2)) )
              AND id > ?
            ORDER BY id ASC";
            
    $messages = DB::query($sql, [$customerId, $customerId, $lastId]);
    
    // Sanitize message content
    foreach ($messages as &$msg) {
        $msg['message'] = htmlspecialchars($msg['message']);
    }
    
    jsonResponse(['success' => true, 'data' => $messages]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi server'], 500);
}
