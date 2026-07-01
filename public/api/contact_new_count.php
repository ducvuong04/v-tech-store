<?php
// ============================================================
// public/api/contact_new_count.php — Đếm liên hệ mới (status=0)
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn() || (!isAdmin() && !isStaff())) {
    echo json_encode(['count' => 0]);
    exit;
}

try {
    $row = DB::queryOne("SELECT COUNT(*) as cnt FROM contact_submissions WHERE status = 0");
    echo json_encode(['count' => (int)($row['cnt'] ?? 0)]);
} catch (Exception $e) {
    echo json_encode(['count' => 0]);
}
