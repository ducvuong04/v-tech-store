<?php
require_once __DIR__ . '/../app/Core/db.php';

$sql = "CREATE TABLE IF NOT EXISTS product_questions (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    product_id  INT NOT NULL,
    user_id     INT,
    author_name VARCHAR(100),
    email       VARCHAR(255),
    question    TEXT NOT NULL,
    answer      TEXT,
    answered_by VARCHAR(100),
    status      ENUM('pending','answered','rejected') DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    answered_at TIMESTAMP NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

try {
    DB::execute($sql);
    echo "<p style='color:green;font-family:monospace'>✅ Table <b>product_questions</b> created (or already exists).</p>";
} catch (Exception $e) {
    echo "<p style='color:red;font-family:monospace'>❌ Error: " . $e->getMessage() . "</p>";
}

// Also add specs_grouped column if not exists
try {
    DB::execute("ALTER TABLE products ADD COLUMN IF NOT EXISTS specs_grouped JSON AFTER specs");
    echo "<p style='color:green;font-family:monospace'>✅ Column <b>specs_grouped</b> added to products table (or already exists).</p>";
} catch (Exception $e) {
    echo "<p style='color:orange;font-family:monospace'>⚠️  specs_grouped: " . $e->getMessage() . "</p>";
}

echo "<p style='font-family:monospace'><a href='product.php?id=1'>→ Go to product detail page</a></p>";
