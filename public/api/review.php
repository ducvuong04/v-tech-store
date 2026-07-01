<?php
// ============================================================
// api/review.php — Submit Review AJAX Endpoint
// ============================================================

require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Product.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$productId  = (int)post('product_id');
$rating     = (int)post('rating');
$comment    = trim(post('comment'));
$authorName = trim(post('author_name'));

// Validate
if (!$productId || !$rating || !$comment || !$authorName) {
    jsonResponse(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin.']);
}
if ($rating < 1 || $rating > 5) {
    jsonResponse(['success' => false, 'message' => 'Điểm đánh giá không hợp lệ.']);
}
if (strlen($comment) < 10) {
    jsonResponse(['success' => false, 'message' => 'Nhận xét phải có ít nhất 10 ký tự.']);
}

// Kiểm tra sản phẩm tồn tại
$product = Product::getById($productId);
if (!$product) {
    jsonResponse(['success' => false, 'message' => 'Sản phẩm không tồn tại.'], 404);
}

$user = currentUser();
$userId = $user ? (int)$user['id'] : null;

try {
    DB::execute(
        "INSERT INTO reviews (product_id, user_id, author_name, rating, comment) VALUES (?,?,?,?,?)",
        [$productId, $userId, $authorName, $rating, $comment]
    );
    // Cập nhật rating trung bình
    Product::updateRating($productId);

    jsonResponse([
        'success' => true,
        'message' => 'Cảm ơn bạn đã đánh giá! Nhận xét của bạn đã được ghi nhận.',
        'author'  => $authorName,
        'rating'  => $rating,
        'comment' => $comment,
        'date'    => date('d/m/Y'),
    ]);
} catch (\Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Đã có lỗi xảy ra. Vui lòng thử lại.'], 500);
}
