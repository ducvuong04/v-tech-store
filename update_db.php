<?php
require_once __DIR__ . '/app/Core/config.php';
require_once __DIR__ . '/app/Core/db.php';

try {
    // 1. Alter reviews table
    DB::execute("ALTER TABLE `reviews` ADD COLUMN `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
    DB::execute("ALTER TABLE `reviews` ADD COLUMN `reply` TEXT DEFAULT NULL");
    echo "Altered reviews table.\n";
} catch (Exception $e) {
    echo "Error altering reviews: " . $e->getMessage() . "\n";
}

try {
    // 2. Create product_questions table
    $sql = "
    CREATE TABLE IF NOT EXISTS `product_questions` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `product_id` int(11) NOT NULL,
        `user_id` int(11) DEFAULT NULL,
        `author_name` varchar(100) DEFAULT NULL,
        `question` text NOT NULL,
        `reply` text DEFAULT NULL,
        `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`),
        KEY `product_id` (`product_id`),
        KEY `user_id` (`user_id`),
        CONSTRAINT `pq_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
        CONSTRAINT `pq_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    DB::execute($sql);
    echo "Created product_questions table.\n";
} catch (Exception $e) {
    echo "Error creating product_questions: " . $e->getMessage() . "\n";
}

try {
    // 3. Create product_variants table
    $sql = "
    CREATE TABLE IF NOT EXISTS `product_variants` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `product_id` int(11) NOT NULL,
        `color_name` varchar(100) DEFAULT NULL,
        `storage_name` varchar(50) DEFAULT NULL,
        `stock` int(11) DEFAULT 0,
        `price_modifier` decimal(15,2) DEFAULT 0,
        PRIMARY KEY (`id`),
        CONSTRAINT `pv_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    DB::execute($sql);
    echo "Created product_variants table.<br>\n";

    // Migrate existing variants
    $products = DB::query("SELECT id, colors, storage_options, stock FROM products");
    $migratedCount = 0;
    foreach ($products as $p) {
        $colors = json_decode($p['colors'] ?? '[]', true) ?: [];
        $storages = json_decode($p['storage_options'] ?? '[]', true) ?: [];

        if (empty($colors) && empty($storages)) {
            continue; // No variants
        }

        // If only colors or only storages exist, we normalize to arrays with at least one empty string to do cartesian product
        $colorNames = !empty($colors) ? array_column($colors, 'name') : [null];
        $storageNames = !empty($storages) ? array_column($storages, 'name') : [null];

        foreach ($colorNames as $c) {
            foreach ($storageNames as $s) {
                // Check if this variant already exists
                $exists = DB::queryOne(
                    "SELECT id FROM product_variants WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? IS NULL)) AND (storage_name = ? OR (storage_name IS NULL AND ? IS NULL))",
                    [$p['id'], $c, $c, $s, $s]
                );
                
                if (!$exists) {
                    // Assign default stock of 10 to keep it selling, or divide product stock
                    $variantStock = 10; 
                    
                    // Price modifier logic: we can keep it 0 here and rely on JSON in the frontend, 
                    // or calculate it based on JSON. Let's just set to 0 to keep it simple.
                    DB::insert(
                        "INSERT INTO product_variants (product_id, color_name, storage_name, stock, price_modifier) VALUES (?, ?, ?, ?, 0)",
                        [$p['id'], $c, $s, $variantStock]
                    );
                    $migratedCount++;
                }
            }
        }
    }
    echo "Migrated $migratedCount variants successfully.<br>\n";
    
} catch (Exception $e) {
    echo "Error creating product_variants: " . $e->getMessage() . "<br>\n";
}
?>
