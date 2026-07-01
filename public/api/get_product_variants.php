<?php
// public/api/get_product_variants.php
// Trả về danh sách biến thể (màu + dung lượng) theo product_id
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';

header('Content-Type: application/json; charset=utf-8');

$productId = (int)($_GET['product_id'] ?? 0);
if (!$productId) {
    echo json_encode(['success' => false, 'message' => 'Thiếu product_id']);
    exit;
}

// Lấy tất cả biến thể của sản phẩm (kèm giá biến thể)
$variants = DB::query(
    "SELECT pv.id, pv.color_name, pv.storage_name, pv.stock, pv.price_modifier, p.price as base_price
     FROM product_variants pv
     JOIN products p ON p.id = pv.product_id
     WHERE pv.product_id = ?
     ORDER BY pv.color_name, pv.storage_name",
    [$productId]
);

// Danh sách màu và dung lượng distinct
$colors   = array_values(array_unique(array_filter(array_column($variants, 'color_name'))));
$storages = array_values(array_unique(array_filter(array_column($variants, 'storage_name'))));

// Map giá từng biến thể (color|storage -> actual_price)
$priceMap = [];
foreach ($variants as $v) {
    $key = trim($v['color_name'] . '|' . $v['storage_name']);
    $priceMap[$key] = (float)$v['base_price'] + (float)$v['price_modifier'];
}

echo json_encode([
    'success'  => true,
    'colors'   => $colors,
    'storages' => $storages,
    'variants' => $variants,
    'price_map' => $priceMap,
]);
