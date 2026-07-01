<?php
// ============================================================
// api/newsletter.php — Newsletter Subscription API
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Models/Footer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Phương thức không được hỗ trợ.'
    ], 405);
}

$email = post('email', '');

try {
    $success = Footer::addNewsletter($email);
    if ($success) {
        jsonResponse([
            'success' => true,
            'message' => 'Đăng ký nhận tin khuyến mãi thành công! Xin cảm ơn.'
        ]);
    } else {
        jsonResponse([
            'success' => false,
            'message' => 'Có lỗi xảy ra, vui lòng thử lại.'
        ], 500);
    }
} catch (Exception $e) {
    jsonResponse([
        'success' => false,
        'message' => $e->getMessage()
    ], 400);
}
