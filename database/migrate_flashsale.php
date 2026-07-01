<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

try {
    DB::execute("SET FOREIGN_KEY_CHECKS = 0");
    DB::execute("DROP TABLE IF EXISTS flash_sale_orders");
    DB::execute("DROP TABLE IF EXISTS flash_sale_items");
    DB::execute("DROP TABLE IF EXISTS flash_sales");
    DB::execute("DROP TABLE IF EXISTS flash_sale_cache");
    DB::execute("SET FOREIGN_KEY_CHECKS = 1");

    DB::execute("
    CREATE TABLE flash_sales (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        start_time DATETIME NOT NULL,
        end_time DATETIME NOT NULL,
        is_active TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    DB::execute("
    CREATE TABLE flash_sale_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        flash_sale_id INT NOT NULL,
        product_id INT NOT NULL,
        flash_price INT NOT NULL,
        stock_total INT NOT NULL,
        stock_sold INT DEFAULT 0,
        limit_per_user INT DEFAULT 1,
        FOREIGN KEY (flash_sale_id) REFERENCES flash_sales(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    DB::execute("
    CREATE TABLE flash_sale_orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        flash_sale_item_id INT NOT NULL,
        quantity INT DEFAULT 1,
        status ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (flash_sale_item_id) REFERENCES flash_sale_items(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    DB::execute("
    CREATE TABLE flash_sale_cache (
        item_id INT PRIMARY KEY,
        stock_available INT NOT NULL
    ) ENGINE=MEMORY DEFAULT CHARSET=utf8mb4;
    ");

    // Add a default flash sale campaign so frontend doesn't break
    $start = date('Y-m-d H:i:s');
    $end = date('Y-m-d H:i:s', strtotime('+3 hours'));
    $fs_id = DB::insert("INSERT INTO flash_sales (name, start_time, end_time, is_active) VALUES ('Flash Sale Khai Xuân', ?, ?, 1)", [$start, $end]);
    
    // Seed some products: Samsung Galaxy S24 Ultra (id 5), Samsung Galaxy A54 5G (id 7), Xiaomi Redmi Note 13 (id 9)
    DB::execute("INSERT INTO flash_sale_items (flash_sale_id, product_id, flash_price, stock_total, stock_sold) VALUES 
        (?, 5, 29990000, 10, 2),
        (?, 7, 6990000, 20, 12),
        (?, 9, 3890000, 50, 34)
    ", [$fs_id, $fs_id, $fs_id]);

    // Sync to cache
    $items = DB::query("SELECT id, stock_total, stock_sold FROM flash_sale_items WHERE flash_sale_id = ?", [$fs_id]);
    foreach ($items as $item) {
        $avail = max(0, $item['stock_total'] - $item['stock_sold']);
        DB::execute("INSERT INTO flash_sale_cache (item_id, stock_available) VALUES (?, ?)", [$item['id'], $avail]);
    }

    echo "Re-migration completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
