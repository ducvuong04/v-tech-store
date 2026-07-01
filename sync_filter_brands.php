<?php
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

$filterBrands = [
    'V-Tech', 'Apple', 'Samsung', 'Xiaomi', 'Oppo', 'Vivo', 'Realme', 'Huawei', 
    'Honor', 'Google Pixel', 'OnePlus', 'Nokia', 'Sony'
];

try {
    $addedCount = 0;
    foreach ($filterBrands as $brandName) {
        $exists = DB::queryOne("SELECT id FROM brands WHERE LOWER(name) = LOWER(?)", [$brandName]);
        
        if (!$exists) {
            DB::execute("INSERT INTO brands (name) VALUES (?)", [$brandName]);
            $addedCount++;
            echo "Added: $brandName\n";
        } else {
            echo "Skipped (Exists): $brandName\n";
        }
    }
    
    echo "\nDone! Added $addedCount new brands.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
