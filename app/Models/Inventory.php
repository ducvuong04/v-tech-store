<?php
// ============================================================
// models/Inventory.php — Inventory Management Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Core/functions.php';

class Inventory {

    /**
     * Lấy tổng quan kho hàng
     */
    public static function getOverview(int $page = 1, array $filters = []): array {
        $conditions = ['p.is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $conditions[] = '(p.sku LIKE ? OR p.name LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if (!empty($filters['low_stock']) && $filters['low_stock'] == '1') {
            $conditions[] = '(p.stock - p.reserved_stock) <= p.low_stock_threshold';
        }

        $where = 'WHERE ' . implode(' AND ', $conditions);

        $cntRow = DB::queryOne("SELECT COUNT(*) as t FROM products p $where", $params);
        $pager = paginate((int)($cntRow['t'] ?? 0), $page, 20);

        $sql = "SELECT p.id, p.sku, p.name, p.thumbnail, p.stock, p.reserved_stock, p.low_stock_threshold, p.unit,
                (p.stock - p.reserved_stock) as available_stock
                FROM products p
                $where
                ORDER BY p.id DESC
                LIMIT {$pager['perPage']} OFFSET {$pager['offset']}";

        $products = DB::query($sql, $params);
        foreach ($products as &$p) {
            $p['variants'] = DB::query("SELECT * FROM product_variants WHERE product_id = ? ORDER BY id ASC", [$p['id']]);
            if (!empty($p['variants'])) {
                $totalAvailable = array_reduce($p['variants'], function($carry, $v) { 
                    return $carry + max(0, $v['stock']); 
                }, 0);
                $p['available_stock'] = $totalAvailable;
                $p['stock'] = $totalAvailable + $p['reserved_stock'];
            }
        }
        return ['products' => $products, 'pager' => $pager];
    }

    /**
     * Thêm log biến động kho
     */
    public static function addLog(
        int $productId,
        string $type,
        int $quantityChange,
        ?string $referenceNo = null,
        ?string $reason = null,
        ?float $importPrice = null,
        ?string $location = null,
        ?int $createdBy = null
    ): int {
        return DB::insert(
            "INSERT INTO inventory_logs (product_id, type, quantity_change, reference_no, reason, import_price, location, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [$productId, $type, $quantityChange, $referenceNo, $reason, $importPrice, $location, $createdBy]
        );
    }

    /**
     * Ghi nhận nhập kho (Inbound)
     */
    public static function addInbound(int $productId, int $qty, ?string $invoiceNo, ?string $supplier, ?float $importPrice, ?string $location, ?int $createdBy = null, ?int $variantId = null): bool {
        // Tăng stock tổng của sản phẩm
        DB::execute("UPDATE products SET stock = stock + ? WHERE id = ?", [$qty, $productId]);
        
        // Tăng stock của phân loại (nếu có)
        if ($variantId) {
            DB::execute("UPDATE product_variants SET stock = stock + ? WHERE id = ?", [$qty, $variantId]);
        }
        
        // Ghi log (Tạm thời dùng name variant nối vào location hoặc reason nếu table chưa có cột variant_id)
        $reason = $variantId ? "Nhập kho (Phân loại ID: $variantId)" : "Nhập kho";
        self::addLog($productId, 'inbound', $qty, $invoiceNo, $reason, $importPrice, $location, $createdBy);
        return true;
    }

    /**
     * Ghi nhận xuất/điều chỉnh kho (Adjustment)
     */
    public static function addAdjustment(int $productId, int $qtyChange, ?string $reason, ?int $createdBy = null): bool {
        // Cộng/trừ stock (qtyChange có thể âm hoặc dương)
        DB::execute("UPDATE products SET stock = stock + ? WHERE id = ?", [$qtyChange, $productId]);
        
        // Ghi log
        self::addLog($productId, 'adjustment', $qtyChange, null, $reason, null, null, $createdBy);
        return true;
    }

    /**
     * Lấy lịch sử biến động kho (Audit Log)
     */
    public static function getLogs(int $page = 1, array $filters = []): array {
        $conditions = [];
        $params = [];

        if (!empty($filters['product_id'])) {
            $conditions[] = 'l.product_id = ?';
            $params[] = $filters['product_id'];
        }
        if (!empty($filters['type'])) {
            $conditions[] = 'l.type = ?';
            $params[] = $filters['type'];
        }

        $where = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $cntRow = DB::queryOne("SELECT COUNT(*) as t FROM inventory_logs l $where", $params);
        $pager = paginate((int)($cntRow['t'] ?? 0), $page, 30);

        $sql = "SELECT l.*, p.name as product_name, p.sku, u.first_name, u.last_name
                FROM inventory_logs l
                LEFT JOIN products p ON l.product_id = p.id
                LEFT JOIN users u ON l.created_by = u.id
                $where
                ORDER BY l.created_at DESC
                LIMIT {$pager['perPage']} OFFSET {$pager['offset']}";

        $logs = DB::query($sql, $params);
        return ['logs' => $logs, 'pager' => $pager];
    }
}
