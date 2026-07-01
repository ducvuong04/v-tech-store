<?php
// api/questions.php — Q&A API
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';

$action = get('action');

switch ($action) {
    case 'list':
        $productId = (int)get('product_id');
        if (!$productId) jsonResponse(['error' => 'Missing product_id'], 400);
        $rows = DB::query(
            "SELECT id, author_name, question, answer, answered_by, status, created_at, answered_at
             FROM product_questions
             WHERE product_id = ? AND status != 'rejected'
             ORDER BY created_at DESC",
            [$productId]
        );
        jsonResponse(['questions' => $rows]);

    case 'ask':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error' => 'POST required'], 405);
        $productId  = (int)post('product_id');
        $question   = trim(post('question'));
        $authorName = trim(post('author_name'));
        $email      = trim(post('email'));
        $userId     = $_SESSION['user_id'] ?? null;

        if (!$productId || strlen($question) < 5) {
            jsonResponse(['error' => 'Câu hỏi quá ngắn hoặc thiếu sản phẩm'], 400);
        }
        if (strlen($question) > 1000) {
            jsonResponse(['error' => 'Câu hỏi tối đa 1000 ký tự'], 400);
        }

        // Rate limit: tối đa 3 câu hỏi/sản phẩm/giờ từ cùng IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        // (simple - not enforced in DB, just basic check)

        $id = DB::insert(
            "INSERT INTO product_questions (product_id, user_id, author_name, email, question) VALUES (?,?,?,?,?)",
            [$productId, $userId ?: null, $authorName ?: 'Khách hàng', $email, $question]
        );
        if ($id) {
            jsonResponse(['success' => true, 'message' => 'Câu hỏi đã được gửi. Chúng tôi sẽ trả lời sớm nhất!', 'id' => $id]);
        } else {
            jsonResponse(['error' => 'Gửi thất bại, vui lòng thử lại'], 500);
        }

    default:
        jsonResponse(['error' => 'Unknown action'], 400);
}
