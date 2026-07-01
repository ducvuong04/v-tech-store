<?php
// public/api/chat_send.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$user = currentUser();
if (!$user) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

$message = trim(post('message'));
$receiverId = (int)post('receiver_id'); // Nếu Admin gửi thì đây là ID khách, nếu khách gửi thì có thể = 0 (hệ thống)
$isAdminReply = (int)post('is_admin_reply', 0); // 1 nếu là Admin gửi

if (empty($message)) {
    jsonResponse(['success' => false, 'message' => 'Tin nhắn không được để trống']);
}

// Nếu là khách gửi (isAdminReply = 0), receiver_id mặc định là 0 (Admin)
// Nếu là Admin gửi (isAdminReply = 1), receiver_id phải là ID của khách hàng
if ($isAdminReply && !$receiverId) {
    jsonResponse(['success' => false, 'message' => 'Người nhận không hợp lệ']);
}

$senderId = $user['id'];

try {
    $newId = DB::insert(
        "INSERT INTO chat_messages (sender_id, receiver_id, message, is_admin_reply) VALUES (?, ?, ?, ?)",
        [$senderId, $receiverId, $message, $isAdminReply]
    );
    
    jsonResponse([
        'success' => true, 
        'data' => [
            'id' => $newId,
            'message' => htmlspecialchars($message),
            'sender_id' => $senderId,
            'created_at' => date('Y-m-d H:i:s'),
            'is_admin_reply' => $isAdminReply
        ]
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi server: ' . $e->getMessage()], 500);
}
