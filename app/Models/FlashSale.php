<?php
// ============================================================
// models/FlashSale.php — Quản lý Flash Sale & Tồn kho ảo
// ============================================================

require_once __DIR__ . '/../Core/db.php';

class FlashSale {

    // Lấy tất cả chiến dịch Flash Sale
    public static function getAll(): array {
        return DB::query("SELECT * FROM flash_sales ORDER BY start_time DESC");
    }

    // Lấy chi tiết chiến dịch
    public static function getById(int $id): ?array {
        return DB::queryOne("SELECT * FROM flash_sales WHERE id = ?", [$id]);
    }

    // Tạo chiến dịch mới
    public static function create(array $data): int {
        return DB::insert(
            "INSERT INTO flash_sales (name, start_time, end_time, is_active) VALUES (?, ?, ?, ?)",
            [$data['name'], $data['start_time'], $data['end_time'], $data['is_active']]
        );
    }

    // Cập nhật chiến dịch
    public static function update(int $id, array $data): int {
        return DB::execute(
            "UPDATE flash_sales SET name=?, start_time=?, end_time=?, is_active=? WHERE id=?",
            [$data['name'], $data['start_time'], $data['end_time'], $data['is_active'], $id]
        );
    }

    // Xóa chiến dịch
    public static function delete(int $id): int {
        return DB::execute("DELETE FROM flash_sales WHERE id = ?", [$id]);
    }

    // === QUẢN LÝ SẢN PHẨM TRONG FLASH SALE ===

    public static function getItems(int $flashSaleId): array {
        $sql = "SELECT fi.*, p.name as product_name, p.thumbnail as product_thumb, p.price as original_price, 
                       (SELECT stock_available FROM flash_sale_cache WHERE item_id = fi.id) as current_cache_stock
                FROM flash_sale_items fi
                JOIN products p ON fi.product_id = p.id
                WHERE fi.flash_sale_id = ?";
        return DB::query($sql, [$flashSaleId]);
    }

    public static function addItem(int $flashSaleId, array $data): int {
        return DB::insert(
            "INSERT INTO flash_sale_items (flash_sale_id, product_id, variant_color, variant_storage, flash_price, stock_total, limit_per_user) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $flashSaleId,
                $data['product_id'],
                $data['variant_color'] ?? null,
                $data['variant_storage'] ?? null,
                $data['flash_price'],
                $data['stock_total'],
                $data['limit_per_user']
            ]
        );
    }

    public static function deleteItem(int $itemId): int {
        return DB::execute("DELETE FROM flash_sale_items WHERE id = ?", [$itemId]);
    }

    // === CƠ CHẾ VIRTUAL CACHE (GIẢ LẬP REDIS BẰNG MEMORY ENGINE) ===

    /**
     * Đồng bộ kho từ bảng chính vào Memory Cache.
     * Hàm này được gọi khi Admin kích hoạt một chiến dịch Flash Sale.
     */
    public static function syncCache(int $flashSaleId): void {
        $items = DB::query("SELECT id, stock_total, stock_sold FROM flash_sale_items WHERE flash_sale_id = ?", [$flashSaleId]);
        foreach ($items as $item) {
            $available = max(0, $item['stock_total'] - $item['stock_sold']);
            // Upsert vào bảng memory
            DB::execute(
                "INSERT INTO flash_sale_cache (item_id, stock_available) VALUES (?, ?) 
                 ON DUPLICATE KEY UPDATE stock_available = ?",
                [$item['id'], $available, $available]
            );
        }
    }

    /**
     * Lấy chiến dịch đang Đang diễn ra (Active)
     */
    public static function getActiveCampaign(): ?array {
        $now = date('Y-m-d H:i:s');
        return DB::queryOne(
            "SELECT * FROM flash_sales 
             WHERE is_active = 1 AND start_time <= ? AND end_time >= ? 
             ORDER BY end_time ASC LIMIT 1",
            [$now, $now]
        );
    }
    
    /**
     * Lấy chiến dịch Sắp diễn ra (Upcoming)
     */
    public static function getUpcomingCampaign(): ?array {
        $now = date('Y-m-d H:i:s');
        return DB::queryOne(
            "SELECT * FROM flash_sales 
             WHERE is_active = 1 AND start_time > ? 
             ORDER BY start_time ASC LIMIT 1",
            [$now]
        );
    }

    /**
     * Trừ kho ảo (Atomic operation)
     * Trả về true nếu thành công (đủ kho), false nếu hết hàng.
     */
    public static function deductVirtualStock(int $itemId, int $quantity = 1): bool {
        // Cố gắng trừ nếu stock >= quantity (atomic update)
        $affected = DB::execute(
            "UPDATE flash_sale_cache 
             SET stock_available = stock_available - ? 
             WHERE item_id = ? AND stock_available >= ?",
            [$quantity, $itemId, $quantity]
        );
        return $affected > 0;
    }

    /**
     * Hoàn kho ảo (Release stock)
     */
    public static function releaseVirtualStock(int $itemId, int $quantity = 1): void {
        DB::execute(
            "UPDATE flash_sale_cache SET stock_available = stock_available + ? WHERE item_id = ?",
            [$quantity, $itemId]
        );
    }

    /**
     * Tạo giữ hàng (Cart Hold)
     */
    public static function createHold(int $userId, int $itemId, int $quantity, int $holdMinutes = 10): bool {
        // 1. Cố gắng trừ kho ảo
        if (!self::deductVirtualStock($itemId, $quantity)) {
            return false; // Hết hàng
        }

        // 2. Nếu trừ kho thành công, ghi nhận vào bảng hold
        $expires = date('Y-m-d H:i:s', strtotime("+$holdMinutes minutes"));
        DB::insert(
            "INSERT INTO flash_sale_orders (user_id, flash_sale_item_id, quantity, expires_at) 
             VALUES (?, ?, ?, ?)",
            [$userId, $itemId, $quantity, $expires]
        );
        return true;
    }

    /**
     * Hủy hold và trả lại kho ảo
     */
    public static function cancelHold(int $userId, int $itemId): void {
        $holds = DB::query(
            "SELECT * FROM flash_sale_orders 
             WHERE user_id = ? AND flash_sale_item_id = ? AND status = 'pending'",
            [$userId, $itemId]
        );
        foreach ($holds as $hold) {
            DB::execute(
                "UPDATE flash_sale_orders SET status = 'cancelled' WHERE id = ?",
                [$hold['id']]
            );
            self::releaseVirtualStock($hold['flash_sale_item_id'], $hold['quantity']);
        }
    }

    /**
     * Điều chỉnh số lượng hold
     */
    public static function adjustHold(int $userId, int $itemId, int $newQty): bool {
        $hold = DB::queryOne(
            "SELECT SUM(quantity) as total FROM flash_sale_orders 
             WHERE user_id = ? AND flash_sale_item_id = ? AND status = 'pending'",
            [$userId, $itemId]
        );
        $currentQty = (int) ($hold['total'] ?? 0);
        if ($newQty === $currentQty) return true;
        
        $diff = $newQty - $currentQty;
        if ($diff > 0) {
            if (self::deductVirtualStock($itemId, $diff)) {
                $expires = date('Y-m-d H:i:s', strtotime("+10 minutes"));
                DB::insert(
                    "INSERT INTO flash_sale_orders (user_id, flash_sale_item_id, quantity, expires_at) 
                     VALUES (?, ?, ?, ?)",
                    [$userId, $itemId, $diff, $expires]
                );
                return true;
            }
            return false;
        } else {
            $releaseQty = abs($diff);
            self::releaseVirtualStock($itemId, $releaseQty);
            $pendingHolds = DB::query(
                "SELECT * FROM flash_sale_orders 
                 WHERE user_id = ? AND flash_sale_item_id = ? AND status = 'pending' 
                 ORDER BY created_at ASC",
                [$userId, $itemId]
            );
            foreach ($pendingHolds as $h) {
                if ($releaseQty <= 0) break;
                if ($h['quantity'] <= $releaseQty) {
                    DB::execute("UPDATE flash_sale_orders SET status = 'cancelled' WHERE id = ?", [$h['id']]);
                    $releaseQty -= $h['quantity'];
                } else {
                    DB::execute("UPDATE flash_sale_orders SET quantity = quantity - ? WHERE id = ?", [$releaseQty, $h['id']]);
                    $releaseQty = 0;
                }
            }
            return true;
        }
    }

    /**
     * Tự động quét và giải phóng các hold đã hết hạn (Pending quá 10 phút chưa thanh toán)
     */
    public static function checkExpiredHolds(): void {
        $now = date('Y-m-d H:i:s');
        $expired = DB::query(
            "SELECT * FROM flash_sale_orders 
             WHERE status = 'pending' AND expires_at < ?",
            [$now]
        );
        foreach ($expired as $hold) {
            DB::execute(
                "UPDATE flash_sale_orders SET status = 'expired' WHERE id = ?",
                [$hold['id']]
            );
            self::releaseVirtualStock($hold['flash_sale_item_id'], $hold['quantity']);
        }
    }
}
