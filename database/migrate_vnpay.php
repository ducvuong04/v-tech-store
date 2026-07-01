<?php
require_once __DIR__ . '/../app/Core/db.php';

try {
    // 1. Thêm cột payment_status vào bảng orders nếu chưa có
    $checkSql = "SHOW COLUMNS FROM orders LIKE 'payment_status'";
    $exists = DB::queryOne($checkSql);
    
    if (!$exists) {
        DB::execute("ALTER TABLE orders ADD COLUMN payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending' AFTER payment_method");
        echo "Đã thêm cột payment_status vào bảng orders.\n";
    }

    // 2. Sửa cột payment_method để thêm 'vnpay'
    DB::execute("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('card','bank','cod','ewallet','vnpay') DEFAULT 'cod'");
    echo "Đã cập nhật ENUM payment_method cho bảng orders.\n";
    
    // Thêm cột vnpay_tran_id để lưu mã giao dịch của VNPay
    $checkTxn = "SHOW COLUMNS FROM orders LIKE 'vnpay_tran_id'";
    $existsTxn = DB::queryOne($checkTxn);
    if (!$existsTxn) {
        DB::execute("ALTER TABLE orders ADD COLUMN vnpay_tran_id VARCHAR(50) NULL AFTER payment_status");
        echo "Đã thêm cột vnpay_tran_id vào bảng orders.\n";
    }

} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
