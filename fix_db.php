<?php
require_once __DIR__ . '/app/Core/db.php';
$specs1 = '{"Màn hình":"6.9 inch, OLED, 120Hz","Chip":"Apple A18 Pro","RAM":"12GB","Camera":"48MP + 48MP + 48MP","Pin":"4800 mAh"}';
$specs2 = '{"Màn hình":"6.9 inch, OLED, 120Hz","Chip":"Apple A18 Pro","RAM":"8GB","Camera":"48MP + 48MP + 12MP","Pin":"4676 mAh"}';
DB::execute("UPDATE products SET specs = ? WHERE id = 95", [$specs1]);
DB::execute("UPDATE products SET specs = ? WHERE id = 96", [$specs2]);
// Also fix Samsung models
$s24specs = '{"Màn hình":"6.8 inch 120Hz","Chipset":"Snapdragon 8 Gen 3","RAM":"12GB","Camera chính":"200MP","Pin":"5000 mAh"}';
DB::execute("UPDATE products SET specs = ? WHERE id = 5", [$s24specs]);
$fold5specs = '{"Màn hình":"Chính 7.6 inch, Phụ 6.2 inch","Chipset":"Snapdragon 8 Gen 2","RAM":"12GB"}';
DB::execute("UPDATE products SET specs = ? WHERE id = 6", [$fold5specs]);

// Also, update stock to be 10 for id 95 so it matches the flash sale reality if it's currently 0
DB::execute("UPDATE products SET stock = 10 WHERE id = 95 AND stock = 0");

echo "OK";
