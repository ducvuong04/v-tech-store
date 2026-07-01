<?php
// public/api/chat_unread_count.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

$user = currentUser();
if (!$user || $user['role'] !== 'admin') {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

try {
    $row = DB::queryOne("SELECT COUNT(id) as total FROM chat_messages WHERE is_read = 0 AND is_admin_reply = 0");
    jsonResponse(['success' => true, 'data' => (int)$row['total']]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi server'], 500);
}
