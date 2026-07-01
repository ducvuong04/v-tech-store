<?php
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

try {
    $sql = "
    CREATE TABLE IF NOT EXISTS `chat_messages` (
        `id` INT PRIMARY KEY AUTO_INCREMENT,
        `sender_id` INT NOT NULL,          -- ID người gửi (User ID hoặc Admin ID)
        `receiver_id` INT NOT NULL,        -- ID người nhận
        `message` TEXT NOT NULL,           -- Nội dung tin nhắn
        `is_admin_reply` TINYINT DEFAULT 0, -- 1 nếu Admin/Staff gửi, 0 nếu Khách gửi
        `is_read` TINYINT DEFAULT 0,        -- 0: Chưa đọc, 1: Đã đọc
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    DB::execute($sql);
    
    // Đánh Index để tối ưu tốc độ truy vấn
    // Bỏ qua lỗi nếu index đã tồn tại
    try {
        DB::execute("ALTER TABLE `chat_messages` ADD INDEX `idx_sender_receiver` (`sender_id`, `receiver_id`)");
    } catch(Exception $e) {}
    
    echo "Tạo bảng chat_messages thành công!\n";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
