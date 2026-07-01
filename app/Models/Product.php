<?php
// ============================================================
// models/Product.php — Product Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Core/functions.php';

class Product {

    /**
     * Lấy danh sách sản phẩm với bộ lọc, sắp xếp và phân trang
     */
    public static function getAll(array $filters = [], string $sort = 'newest', int $page = 1): array {
        $conditions = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['category'])) {
            $conditions[] = 'c.slug = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['brand'])) {
            if (is_array($filters['brand'])) {
                $placeholders = implode(',', array_fill(0, count($filters['brand']), '?'));
                $conditions[] = "p.brand IN ($placeholders)";
                foreach ($filters['brand'] as $b) {
                    $params[] = $b;
                }
            } else {
                $conditions[] = 'p.brand = ?';
                $params[] = $filters['brand'];
            }
        }
        
        if (!empty($filters['ram'])) {
            $rams = is_array($filters['ram']) ? $filters['ram'] : [$filters['ram']];
            $ramConds = [];
            foreach ($rams as $r) {
                $ramConds[] = "p.specs LIKE ?";
                $params[] = '%"RAM":"%' . $r . '%"%';
            }
            if (!empty($ramConds)) {
                $conditions[] = '(' . implode(' OR ', $ramConds) . ')';
            }
        }
        if (!empty($filters['minPrice'])) {
            $conditions[] = 'p.price >= ?';
            $params[] = (float) $filters['minPrice'];
        }
        if (!empty($filters['maxPrice'])) {
            $conditions[] = 'p.price <= ?';
            $params[] = (float) $filters['maxPrice'];
        }
        if (!empty($filters['q'])) {
            $conditions[] = 'p.name LIKE ?';
            $params[] = '%' . $filters['q'] . '%';
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);

        // Đếm tổng
        $countSql = "SELECT COUNT(*) as total FROM products p
                     LEFT JOIN categories c ON p.category_id = c.id
                     $where";
        $countRow = DB::queryOne($countSql, $params);
        $total = (int) ($countRow['total'] ?? 0);

        // Phân trang
        $pager = paginate($total, $page, PRODUCTS_PER_PAGE);

        // Sort
        $orderBy = match($sort) {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'rating'     => 'p.rating DESC',
            'sold'       => 'p.sold_count DESC',
            default      => 'p.created_at DESC',
        };

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                $where
                ORDER BY $orderBy
                LIMIT {$pager['perPage']} OFFSET {$pager['offset']}";

        $products = DB::query($sql, $params);

        return [
            'products' => $products,
            'pager'    => $pager,
        ];
    }

    /**
     * Lấy chi tiết 1 sản phẩm theo ID
     */
    public static function getById(int $id): ?array {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ? AND p.is_active = 1";
        $product = DB::queryOne($sql, [$id]);
        if ($product) {
            $variantStockRow = DB::queryOne("SELECT SUM(stock) as total_variant_stock, COUNT(*) as variant_count FROM product_variants WHERE product_id = ?", [$product['id']]);
            $variantCount = (int)($variantStockRow['variant_count'] ?? 0);
            if ($variantCount > 0) {
                $product['stock'] = (int)($variantStockRow['total_variant_stock'] ?? 0) + (int)$product['reserved_stock'];
            } else {
                $product['stock'] = (int)$product['stock'] + (int)$product['reserved_stock'];
            }
        }
        return $product;
    }

    /**
     * Lấy chi tiết 1 sản phẩm theo slug
     */
    public static function getBySlug(string $slug): ?array {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.slug = ? AND p.is_active = 1";
        $product = DB::queryOne($sql, [$slug]);
        if ($product) {
            $variantStockRow = DB::queryOne("SELECT SUM(stock) as total_variant_stock, COUNT(*) as variant_count FROM product_variants WHERE product_id = ?", [$product['id']]);
            $variantCount = (int)($variantStockRow['variant_count'] ?? 0);
            if ($variantCount > 0) {
                $product['stock'] = (int)($variantStockRow['total_variant_stock'] ?? 0) + (int)$product['reserved_stock'];
            } else {
                $product['stock'] = (int)$product['stock'] + (int)$product['reserved_stock'];
            }
        }
        return $product;
    }

    /**
     * Lấy sản phẩm liên quan (cùng category, khác ID)
     */
    public static function getRelated(int $productId, int $categoryId, int $limit = 4): array {
        $sql = "SELECT * FROM products
                WHERE category_id = ? AND id != ? AND is_active = 1
                ORDER BY sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$categoryId, $productId, $limit]);
    }

    /**
     * Lấy sản phẩm nổi bật (is_featured = 1)
     */
    public static function getFeatured(int $limit = 4): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_featured = 1 AND p.is_active = 1
                ORDER BY p.sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$limit]);
    }

    /**
     * Tìm kiếm sản phẩm
     */
    public static function search(string $keyword, int $limit = 10): array {
        $sql = "SELECT * FROM products
                WHERE (name LIKE ? OR brand LIKE ?) AND is_active = 1
                LIMIT ?";
        $like = '%' . $keyword . '%';
        return DB::query($sql, [$like, $like, $limit]);
    }

    /**
     * Tìm kiếm sản phẩm kèm ảnh (dùng cho smart search dropdown)
     */
    public static function searchWithImages(string $keyword, int $limit = 8): array {
        $sql = "SELECT id, name, brand, price, original_price, thumbnail, rating, sold_count
                FROM products
                WHERE (name LIKE ? OR brand LIKE ?) AND is_active = 1
                ORDER BY sold_count DESC
                LIMIT ?";
        $like = '%' . $keyword . '%';
        return DB::query($sql, [$like, $like, $limit]);
    }

    /**
     * Lấy sản phẩm Flash Sale (JOIN với flash_sale_items)
     */
    public static function getFlashSaleProducts(int $limit = 6): array {
        require_once __DIR__ . '/FlashSale.php';
        $active = FlashSale::getActiveCampaign();
        if (!$active) {
            $active = FlashSale::getUpcomingCampaign();
        }
        if (!$active) {
            return [];
        }
        $sql = "SELECT p.id, p.name, p.brand, p.thumbnail, p.price AS original_price,
                       p.rating, p.sold_count, p.specs,
                       fi.flash_price AS price, fi.stock_total AS max_qty, fi.stock_sold AS sold_qty, fi.id AS flash_id
                FROM flash_sale_items fi
                JOIN products p ON fi.product_id = p.id
                WHERE fi.flash_sale_id = ? AND p.is_active = 1
                LIMIT ?";
        return DB::query($sql, [$active['id'], $limit]);
    }

    /**
     * Lấy sản phẩm bán chạy nhất
     */
    public static function getBestSellers(int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1
                ORDER BY p.sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$limit]);
    }

    /**
     * Lấy sản phẩm theo khoảng giá
     */
    public static function getByPriceRange(float $min, float $max, int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.price BETWEEN ? AND ?
                ORDER BY p.sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$min, $max, $limit]);
    }

    /**
     * Lấy sản phẩm theo thương hiệu
     */
    public static function getByBrand(string $brand, int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.brand = ? AND p.is_active = 1
                ORDER BY p.sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$brand, $limit]);
    }

    /**
     * Lấy sản phẩm theo category (cho phụ kiện, gaming...)
     */
    public static function getByCategory(string $slug, int $limit = 8): array {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE c.slug = ? AND p.is_active = 1
                ORDER BY p.sold_count DESC
                LIMIT ?";
        return DB::query($sql, [$slug, $limit]);
    }


    /**
     * Lấy reviews của sản phẩm
     */
    public static function getReviews(int $productId): array {
        $sql = "SELECT r.*, u.first_name, u.last_name
                FROM reviews r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.product_id = ?
                ORDER BY r.created_at DESC";
        return DB::query($sql, [$productId]);
    }

    /**
     * Tính rating trung bình và cập nhật vào DB
     */
    public static function updateRating(int $productId): void {
        $sql = "UPDATE products SET
                rating = (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE product_id = ?)
                WHERE id = ?";
        DB::execute($sql, [$productId, $productId]);
    }

    /**
     * Admin: Lấy tất cả sản phẩm (kể cả inactive)
     */
    public static function getAllAdmin(int $page = 1, string $q = ''): array {
        $where = '';
        $params = [];
        if ($q) {
            $where = 'WHERE p.name LIKE ?';
            $params[] = '%' . $q . '%';
        }
        $countRow = DB::queryOne("SELECT COUNT(*) as t FROM products p $where", $params);
        $pager = paginate((int)($countRow['t']??0), $page, 15);

        $products = DB::query(
            "SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             $where ORDER BY p.id DESC
             LIMIT {$pager['perPage']} OFFSET {$pager['offset']}",
            $params
        );
        foreach ($products as &$p) {
            $variants = DB::query("SELECT stock FROM product_variants WHERE product_id = ?", [$p['id']]);
            if (!empty($variants)) {
                $totalAvailable = array_reduce($variants, function($carry, $v) { 
                    return $carry + max(0, $v['stock']); 
                }, 0);
                $p['stock'] = $totalAvailable + $p['reserved_stock'];
            }
        }
        return ['products' => $products, 'pager' => $pager];
    }

    /**
     * Đồng bộ biến thể
     */
    public static function syncVariants(int $productId, string $colorsJson, string $storagesJson): void {
        $colors = json_decode($colorsJson, true) ?: [];
        $storages = json_decode($storagesJson, true) ?: [];
        
        if (empty($colors) && empty($storages)) {
            return;
        }

        $colorNames = !empty($colors) ? array_column($colors, 'name') : [null];
        $storageNames = !empty($storages) ? array_column($storages, 'name') : [null];

        foreach ($colorNames as $c) {
            foreach ($storageNames as $s) {
                $exists = DB::queryOne(
                    "SELECT id FROM product_variants WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? IS NULL)) AND (storage_name = ? OR (storage_name IS NULL AND ? IS NULL))",
                    [$productId, $c, $c, $s, $s]
                );
                
                if (!$exists) {
                    DB::insert(
                        "INSERT INTO product_variants (product_id, color_name, storage_name, stock, price_modifier) VALUES (?, ?, ?, 0, 0)",
                        [$productId, $c, $s]
                    );
                }
            }
        }
    }

    /**
     * Admin: Tạo sản phẩm mới
     */
    public static function create(array $data): int {
        $data['slug'] = $data['slug'] ?? self::makeSlug($data['name']);
        $id = DB::insert(
            "INSERT INTO products (name, slug, category_id, brand, description, price, original_price, stock, low_stock_threshold, thumbnail, images, specs, specs_grouped, colors, storage_options, is_featured, is_active)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [
                $data['name'], $data['slug'], $data['category_id'], $data['brand'] ?? 'V-Tech',
                $data['description'] ?? '', $data['price'], $data['original_price'] ?? null,
                $data['stock'] ?? 100, $data['low_stock_threshold'] ?? 5, $data['thumbnail'] ?? '', $data['images'] ?? '[]',
                $data['specs'] ?? '{}', $data['specs_grouped'] ?? '{}',
                $data['colors'] ?? '[]', $data['storage_options'] ?? '[]',
                $data['is_featured'] ?? 0, $data['is_active'] ?? 1,
            ]
        );
        self::syncVariants($id, $data['colors'] ?? '[]', $data['storage_options'] ?? '[]');
        return $id;
    }

    /**
     * Admin: Cập nhật sản phẩm
     */
    public static function update(int $id, array $data): int {
        $affected = DB::execute(
            "UPDATE products SET name=?, category_id=?, brand=?, description=?, price=?,
             original_price=?, stock=?, low_stock_threshold=?, thumbnail=?, images=?, specs_grouped=?, colors=?, storage_options=?, is_featured=?, is_active=? WHERE id=?",
            [
                $data['name'], $data['category_id'], $data['brand'], $data['description'],
                $data['price'], $data['original_price'] ?? null, $data['stock'], $data['low_stock_threshold'] ?? 5,
                $data['thumbnail'], $data['images'] ?? '[]',
                $data['specs_grouped'] ?? '{}',
                $data['colors'] ?? '[]',
                $data['storage_options'] ?? '[]', $data['is_featured'] ?? 0, $data['is_active'] ?? 1, $id,
            ]
        );
        self::syncVariants($id, $data['colors'] ?? '[]', $data['storage_options'] ?? '[]');
        return $affected;
    }

    /**
     * Admin: Xóa sản phẩm (soft delete)
     */
    public static function delete(int $id): int {
        return DB::execute("UPDATE products SET is_active = 0 WHERE id = ?", [$id]);
    }

    /**
     * Tạm giữ tồn kho (khi có đơn hàng mới)
     */
    public static function reserveStock(int $productId, int $qty, string $color = '', string $storage = ''): void {
        DB::execute(
            "UPDATE products SET reserved_stock = reserved_stock + ? WHERE id = ?",
            [$qty, $productId]
        );
        if ($color || $storage) {
            DB::execute(
                "UPDATE product_variants SET stock = stock - ? WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? = '')) AND (storage_name = ? OR (storage_name IS NULL AND ? = ''))", 
                [$qty, $productId, $color, $color, $storage, $storage]
            );
        }
    }

    /**
     * Xuất kho thực tế (khi đơn hàng đã giao)
     */
    public static function commitStock(int $productId, int $qty): void {
        DB::execute(
            "UPDATE products SET 
                stock = GREATEST(0, stock - ?), 
                reserved_stock = GREATEST(0, reserved_stock - ?),
                sold_count = sold_count + ? 
             WHERE id = ?",
            [$qty, $qty, $qty, $productId]
        );
    }

    /**
     * Huỷ giữ tồn kho (khi đơn hàng bị huỷ)
     */
    public static function cancelReserveStock(int $productId, int $qty, string $color = '', string $storage = ''): void {
        DB::execute(
            "UPDATE products SET reserved_stock = GREATEST(0, reserved_stock - ?) WHERE id = ?",
            [$qty, $productId]
        );
        if ($color || $storage) {
            DB::execute(
                "UPDATE product_variants SET stock = stock + ? WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? = '')) AND (storage_name = ? OR (storage_name IS NULL AND ? = ''))", 
                [$qty, $productId, $color, $color, $storage, $storage]
            );
        }
    }

    private static function makeSlug(string $name): string {
        $slug = mb_strtolower($name, 'UTF-8');
        if (function_exists('transliterator_transliterate')) {
            $slug = transliterator_transliterate('Any-Latin; Latin-ASCII', $slug);
        } else {
            // Fallback for when intl extension is not enabled
            $slug = preg_replace('/[áàảãạâấầẩẫậăắằẳẵặ]/u', 'a', $slug);
            $slug = preg_replace('/[éèẻẽẹêếềểễệ]/u', 'e', $slug);
            $slug = preg_replace('/[íìỉĩị]/u', 'i', $slug);
            $slug = preg_replace('/[óòỏõọôốồổỗộơớờởỡợ]/u', 'o', $slug);
            $slug = preg_replace('/[úùủũụưứừửữự]/u', 'u', $slug);
            $slug = preg_replace('/[ýỳỷỹỵ]/u', 'y', $slug);
            $slug = preg_replace('/đ/u', 'd', $slug);
        }
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/\s+/', '-', trim($slug));
        return $slug . '-' . time();
    }
}
