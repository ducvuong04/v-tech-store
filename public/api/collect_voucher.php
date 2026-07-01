<?php
// ============================================================
// api/collect_voucher.php — Thu thập voucher vào ví
// ============================================================

require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Coupon.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid method'], 405);
}

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Bạn cần đăng nhập để lưu voucher.'], 401);
}

$couponId = (int)($_POST['coupon_id'] ?? 0);
if (!$couponId) {
    jsonResponse(['success' => false, 'message' => 'ID Voucher không hợp lệ.'], 400);
}

$userId = $_SESSION['user_id'];
$result = Coupon::collectVoucher($userId, $couponId);

jsonResponse($result, $result['success'] ? 200 : 400);
