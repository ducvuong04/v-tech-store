<?php
require_once __DIR__ . '/../app/Core/db.php';

try {
    // Tạo bảng user_addresses
    DB::execute("
        CREATE TABLE IF NOT EXISTS user_addresses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            province VARCHAR(100) NOT NULL,
            district VARCHAR(100) NOT NULL,
            address VARCHAR(255) NOT NULL,
            is_default TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    echo "Đã tạo bảng user_addresses.\n";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
