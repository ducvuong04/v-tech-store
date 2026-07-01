<?php
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

try {
    // Lấy tất cả thương hiệu độc nhất từ bảng products
    $productsBrands = DB::query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL AND brand != ''");
    
    $addedCount = 0;
    foreach ($productsBrands as $row) {
        $brandName = trim($row['brand']);
        if (empty($brandName)) continue;
        
        // Kiểm tra xem đã tồn tại trong bảng brands chưa
        $exists = DB::queryOne("SELECT id FROM brands WHERE name = ?", [$brandName]);
        
        if (!$exists) {
            DB::execute("INSERT INTO brands (name) VALUES (?)", [$brandName]);
            $addedCount++;
            echo "Added: $brandName\n";
        } else {
            echo "Skipped (Exists): $brandName\n";
        }
    }
    
    echo "\nDone! Added $addedCount new brands from products table.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
