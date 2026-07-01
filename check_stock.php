<?php
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

// So sánh products.stock vs SUM(product_variants.stock)
$rows = DB::query("
    SELECT p.id, p.name, p.stock as prod_stock, 
           COALESCE(SUM(pv.stock), 0) as variants_stock,
           COUNT(pv.id) as variant_count
    FROM products p 
    LEFT JOIN product_variants pv ON pv.product_id = p.id 
    WHERE p.is_active = 1
    GROUP BY p.id, p.name, p.stock
    ORDER BY p.stock ASC
    LIMIT 15
");

echo str_pad("ID", 5) . str_pad("Name", 35) . str_pad("p.stock", 12) . str_pad("var_stock", 12) . "variants\n";
echo str_repeat("-", 70) . "\n";
foreach ($rows as $r) {
    echo str_pad($r['id'], 5) 
       . str_pad(mb_substr($r['name'], 0, 33), 35) 
       . str_pad($r['prod_stock'], 12) 
       . str_pad($r['variants_stock'], 12) 
       . $r['variant_count'] . "\n";
}
