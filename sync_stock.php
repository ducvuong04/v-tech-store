<?php
// Script đồng bộ products.stock = SUM(product_variants.stock)
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

$products = DB::query("SELECT id, name, stock FROM products WHERE is_active = 1");
$updated = 0;

foreach ($products as $p) {
    $varSum = DB::queryOne(
        "SELECT COALESCE(SUM(stock), 0) as total FROM product_variants WHERE product_id = ?",
        [$p['id']]
    )['total'];

    if ((int)$varSum > 0 && (int)$varSum !== (int)$p['stock']) {
        DB::execute("UPDATE products SET stock = ? WHERE id = ?", [$varSum, $p['id']]);
        echo "Updated: [{$p['id']}] {$p['name']}  {$p['stock']} → {$varSum}\n";
        $updated++;
    }
}

echo "\nDone! Updated $updated products.\n";
