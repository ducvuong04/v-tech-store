<?php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/db.php';

requireAdmin();
header('Content-Type: application/json; charset=utf-8');

$productId = (int)get('product_id', 0);

if ($productId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Thiếu product_id']);
    exit;
}

$variants = DB::query("SELECT * FROM product_variants WHERE product_id = ?", [$productId]);

// Create labels for variants
$result = [];
foreach ($variants as $v) {
    $labelParts = [];
    if (!empty($v['color_name'])) $labelParts[] = $v['color_name'];
    if (!empty($v['storage_name'])) $labelParts[] = $v['storage_name'];
    $label = empty($labelParts) ? 'Mặc định' : implode(' - ', $labelParts);

    $result[] = [
        'id' => $v['id'],
        'label' => $label,
        'stock' => $v['stock']
    ];
}

echo json_encode(['success' => true, 'variants' => $result]);
