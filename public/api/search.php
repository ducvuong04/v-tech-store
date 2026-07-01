<?php
// ============================================================
// api/search.php — Smart Search AJAX Endpoint
// Trả về JSON danh sách sản phẩm gợi ý kèm ảnh + giá
// ============================================================

require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Models/Product.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$q = trim(get('q'));

if (strlen($q) < 2) {
    echo json_encode(['results' => [], 'total' => 0]);
    exit;
}

$products = Product::searchWithImages($q, 8);

$results = array_map(function($p) {
    return [
        'id'             => (int)$p['id'],
        'name'           => $p['name'],
        'brand'          => $p['brand'],
        'price'          => (float)$p['price'],
        'price_fmt'      => number_format($p['price'], 0, ',', '.') . 'đ',
        'original_price' => $p['original_price'] ? (float)$p['original_price'] : null,
        'orig_fmt'       => $p['original_price'] ? number_format($p['original_price'], 0, ',', '.') . 'đ' : null,
        'thumbnail'      => $p['thumbnail'],
        'rating'         => (float)$p['rating'],
        'sold_count'     => (int)$p['sold_count'],
        'url'            => SITE_URL . '/product.php?id=' . $p['id'],
        'discount'       => ($p['original_price'] && $p['original_price'] > $p['price'])
                            ? (int)round((($p['original_price'] - $p['price']) / $p['original_price']) * 100)
                            : 0,
    ];
}, $products);

echo json_encode([
    'results' => $results,
    'total'   => count($results),
    'keyword' => $q,
], JSON_UNESCAPED_UNICODE);
