<?php
require_once __DIR__ . '/app/Core/db.php';

try {
    // Check if column exists
    $columns = DB::query("SHOW COLUMNS FROM `products` LIKE 'low_stock_threshold'");
    if (empty($columns)) {
        DB::execute("ALTER TABLE `products` ADD COLUMN `low_stock_threshold` INT NOT NULL DEFAULT 5 AFTER `stock`");
        echo "Cột low_stock_threshold đã được thêm thành công.";
    } else {
        echo "Cột low_stock_threshold đã tồn tại.";
    }
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
