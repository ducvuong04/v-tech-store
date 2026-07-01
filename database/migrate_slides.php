<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

try {
    DB::execute("DROP TABLE IF EXISTS home_slides");
    DB::execute("DROP TABLE IF EXISTS home_banners");

    DB::execute("
    CREATE TABLE home_slides (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        sub_tag VARCHAR(100),
        description VARCHAR(255),
        price VARCHAR(100),
        product_image VARCHAR(500) NOT NULL,
        bg_color VARCHAR(50) DEFAULT '#0f172a',
        cta_link VARCHAR(500),
        start_date DATETIME,
        end_date DATETIME,
        sort_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    DB::execute("
    CREATE TABLE home_banners (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        image_url VARCHAR(500) NOT NULL,
        link VARCHAR(500),
        sort_order INT DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // Insert dummy data based on the current homepage
    DB::execute("
        INSERT INTO home_slides (title, sub_tag, description, price, product_image, bg_color, cta_link, sort_order) VALUES 
        ('iPhone 15 Pro Max', '🔥 Đặt trước ngay', 'Titanium. Mỏng nhất. Mạnh nhất.', '34.990.000đ', 'https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg', '#1e3a8a', '/product.php?id=97', 1),
        ('Samsung S24 Ultra', '⚡ Hot Deal', '200MP · AI · Snapdragon 8 Gen 3', '33.990.000đ', 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg', '#1e293b', '/product.php?id=5', 2),
        ('Xiaomi 14 Ultra', '📱 Mới nhất', '4x Camera Leica 50MP · Snapdragon 8 Gen 3', '32.990.000đ', 'https://cdn.tgdd.vn/Products/Images/42/322097/xiaomi-14-ultra-black-thumb-600x600.jpg', '#7c2d12', '/product.php?id=8', 3)
    ");

    DB::execute("
        INSERT INTO home_banners (title, image_url, link, sort_order) VALUES
        ('Thu cũ đổi mới', 'assets/images/banners/banner1.png', '/shop.php?category=tam-trung', 1),
        ('Học sinh - Sinh viên', 'assets/images/banners/banner2.png', '/shop.php?q=student', 2)
    ");

    echo "Migration for slides and banners completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
