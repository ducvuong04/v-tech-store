<?php
// ============================================================
// public/api/contact_reply.php — Admin reply & cập nhật status (AJAX)
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Chỉ admin/staff được phép
if (!isLoggedIn() || (!isAdmin() && !isStaff())) {
    echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$status = (int)($_POST['status'] ?? 0);
$reply  = trim($_POST['reply'] ?? '');

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID không hợp lệ.']);
    exit;
}

// Validate status
if (!in_array($status, [0, 1, 2])) {
    echo json_encode(['success' => false, 'message' => 'Trạng thái không hợp lệ.']);
    exit;
}

try {
    $user = currentUser();
    $repliedBy = $user['name'] ?? 'Admin';

    if ($reply !== '') {
        // Cập nhật cả reply lẫn status
        DB::execute(
            "UPDATE contact_submissions 
             SET status = ?, admin_reply = ?, replied_at = NOW(), replied_by = ?
             WHERE id = ?",
            [$status, $reply, $repliedBy, $id]
        );
    } else {
        // Chỉ cập nhật status
        DB::execute(
            "UPDATE contact_submissions SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }

    echo json_encode(['success' => true, 'message' => 'Đã cập nhật thành công.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
