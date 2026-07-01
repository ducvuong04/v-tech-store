<?php
// ============================================================
// webhook_vietqr.php - Nhận Webhook từ dịch vụ trung gian
// (Mẫu này giả định dùng định dạng SePay hoặc tương tự)
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Models/Order.php';

// Log webhook để debug
$logFile = __DIR__ . '/../../webhook_log.txt';
$rawData = file_get_contents('php://input');
file_put_contents($logFile, date('Y-m-d H:i:s') . " - " . $rawData . "\n", FILE_APPEND);

// Parse JSON
$data = json_decode($rawData, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

/**
 * Xử lý giao dịch (Áp dụng cấu trúc phổ biến của SePay)
 * Data format thường có: $data['data'] là mảng các transactions
 * Mỗi transaction có: 'content' (Nội dung CK), 'transferAmount' (Số tiền), 'referenceCode' (Mã GD)
 */

$transactions = $data['data'] ?? [];
// Nếu data gửi thẳng 1 object thay vì mảng (tuỳ API provider)
if (isset($data['content'])) {
    $transactions = [$data];
}

$processedCount = 0;

foreach ($transactions as $txn) {
    $content = strtoupper($txn['content'] ?? $txn['description'] ?? '');
    $amount = (float)($txn['transferAmount'] ?? $txn['amount'] ?? 0);
    $txnRef = $txn['referenceCode'] ?? $txn['id'] ?? null;
    
    // Tìm mã đơn hàng từ nội dung: VTECH [ORDER_NUMBER]
    // Sử dụng Regex để extract mã số sau chữ VTECH
    $prefix = strtoupper(VIETQR_MEMO_PREFIX);
    if (preg_match("/{$prefix}\s*([A-Z0-9]+)/", $content, $matches)) {
        $orderNumber = $matches[1];
        
        // Kiểm tra xem đơn hàng có tồn tại không
        $order = Order::getByNumber($orderNumber);
        
        if ($order) {
            // Kiểm tra số tiền (nếu cần thiết). Có thể kiểm tra $amount >= $order['total']
            if ($order['payment_status'] !== 'paid') {
                // Cập nhật trạng thái thành công
                Order::updatePaymentStatus($orderNumber, 'paid', "VIETQR_" . $txnRef);
                $processedCount++;
            }
        }
    }
}

echo json_encode(['success' => true, 'processed' => $processedCount]);
