<?php
// ============================================================
// models/Cart.php — Shopping Cart Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Core/auth.php';
require_once __DIR__ . '/Coupon.php';

class Cart {

    /**
     * Lấy identifier (user_id hoặc session_id)
     */
    private static function getIdentifier(): array {
        if (isLoggedIn()) {
            return ['user_id' => $_SESSION['user_id'], 'session_id' => null];
        }
        return ['user_id' => null, 'session_id' => session_id()];
    }

    private static function getWhere(): array {
        $id = self::getIdentifier();
        if ($id['user_id']) {
            return ['WHERE user_id = ?', [$id['user_id']]];
        }
        return ['WHERE session_id = ? AND user_id IS NULL', [$id['session_id']]];
    }

    /**
     * Lấy tất cả items trong giỏ hàng
     */
    public static function getItems(): array {
        require_once __DIR__ . '/FlashSale.php';
        FlashSale::checkExpiredHolds();

        [$where, $params] = self::getWhere();
        $items = DB::query(
            "SELECT ci.*, p.name, p.price AS base_price, p.thumbnail, p.stock, p.colors, p.storage_options, p.brand,
                    fsi.flash_price, fs.start_time, fs.end_time, fs.is_active
             FROM cart_items ci
             JOIN products p ON ci.product_id = p.id
             LEFT JOIN flash_sale_items fsi ON ci.flash_sale_item_id = fsi.id
             LEFT JOIN flash_sales fs ON fsi.flash_sale_id = fs.id
             $where
             ORDER BY ci.added_at DESC",
            $params
        );
        
        $now = date('Y-m-d H:i:s');
        foreach ($items as &$it) {
            $modifier = 0;
            if ($it['flash_sale_item_id'] !== null && 
                $it['flash_price'] !== null && 
                $it['is_active'] == 1 && 
                $it['start_time'] <= $now && 
                $it['end_time'] >= $now) {
                $it['price'] = $it['flash_price'];
            } else {
                if ($it['flash_sale_item_id'] !== null) {
                    DB::execute("UPDATE cart_items SET flash_sale_item_id = NULL WHERE id = ?", [$it['id']]);
                    $it['flash_sale_item_id'] = null;
                }
                if (!empty($it['color'])) {
                    $cols = @json_decode($it['colors'], true);
                    if (is_array($cols)) {
                        foreach ($cols as $c) {
                            if (($c['name'] ?? '') === $it['color']) { $modifier += (float)($c['price_modifier'] ?? 0); break; }
                        }
                    }
                }
                if (!empty($it['storage'])) {
                    $stors = @json_decode($it['storage_options'], true);
                    if (is_array($stors)) {
                        foreach ($stors as $s) {
                            if (($s['name'] ?? '') === $it['storage']) { $modifier += (float)($s['price_modifier'] ?? 0); break; }
                        }
                    }
                }
                $it['price'] = $it['base_price'] + $modifier;
            }
        }
        return $items;
    }

    /**
     * Đếm số lượng items
     */
    public static function getCount(): int {
        [$where, $params] = self::getWhere();
        $row = DB::queryOne(
            "SELECT COALESCE(SUM(quantity), 0) AS cnt FROM cart_items $where",
            $params
        );
        return (int) ($row['cnt'] ?? 0);
    }

    /**
     * Tính tổng tiền
     */
    public static function getSubtotal(): float {
        $items = self::getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return (float) $total;
    }

    /**
     * Thêm sản phẩm vào giỏ
     */
    public static function addItem(int $productId, int $qty = 1, string $color = '', string $storage = ''): array {
        // Kiểm tra sản phẩm tồn tại
        $product = DB::queryOne('SELECT id, stock, name FROM products WHERE id = ? AND is_active = 1', [$productId]);
        if (!$product) {
            return ['success' => false, 'message' => 'Sản phẩm không tồn tại.'];
        }

        // === LOGIC FLASH SALE ===
        $now = date('Y-m-d H:i:s');
        $flashItem = DB::queryOne(
            "SELECT fi.* FROM flash_sale_items fi
             JOIN flash_sales fs ON fi.flash_sale_id = fs.id
             WHERE fi.product_id = ? AND fs.is_active = 1 AND fs.start_time <= ? AND fs.end_time >= ?",
            [$productId, $now, $now]
        );

        $flashSaleItemId = null;
        if ($flashItem) {
            if (!isLoggedIn()) {
                return ['success' => false, 'message' => 'Bạn cần đăng nhập để mua sản phẩm Flash Sale!'];
            }
            $userId = $_SESSION['user_id'];
            $flashSaleItemId = $flashItem['id'];

            // Kiểm tra giới hạn mua trên mỗi tài khoản
            $purchased = DB::queryOne(
                "SELECT COALESCE(SUM(quantity), 0) as total FROM flash_sale_orders 
                 WHERE user_id = ? AND flash_sale_item_id = ? AND status != 'cancelled'",
                [$userId, $flashSaleItemId]
            );
            $totalQty = $purchased['total'] + $qty;
            if ($totalQty > $flashItem['limit_per_user']) {
                return ['success' => false, 'message' => 'Bạn đã đạt giới hạn mua cho sản phẩm này (' . $flashItem['limit_per_user'] . ' sản phẩm/khách)!'];
            }

            // Kiểm tra tồn kho ảo và trừ kho atomically
            require_once __DIR__ . '/FlashSale.php';
            $successHold = FlashSale::createHold($userId, $flashSaleItemId, $qty);
            if (!$successHold) {
                return ['success' => false, 'message' => 'Sản phẩm đã hết hàng trong khung giờ này!'];
            }
        }
        // ========================

        $id = self::getIdentifier();
        // Kiểm tra item đã có trong giỏ chưa
        $existingWhere = $id['user_id']
            ? 'WHERE user_id = ? AND product_id = ? AND color = ? AND storage = ? AND flash_sale_item_id ' . ($flashSaleItemId ? '= ?' : 'IS NULL')
            : 'WHERE session_id = ? AND user_id IS NULL AND product_id = ? AND color = ? AND storage = ? AND flash_sale_item_id ' . ($flashSaleItemId ? '= ?' : 'IS NULL');
        
        $existingParams = [$id['user_id'] ?? $id['session_id'], $productId, $color, $storage];
        if ($flashSaleItemId) {
            $existingParams[] = $flashSaleItemId;
        }

        $existing = DB::queryOne("SELECT id, quantity FROM cart_items $existingWhere", $existingParams);
        $newQty = $existing ? $existing['quantity'] + $qty : $qty;

        if (!$flashSaleItemId) {
            // Kiểm tra tồn kho của phân loại (Variant)
            $variant = DB::queryOne(
                "SELECT stock FROM product_variants WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? = '')) AND (storage_name = ? OR (storage_name IS NULL AND ? = ''))",
                [$productId, $color, $color, $storage, $storage]
            );

            if ($variant) {
                if ($newQty > $variant['stock']) {
                    return ['success' => false, 'message' => "Số lượng vượt quá tồn kho của phân loại này (Còn {$variant['stock']})."];
                }
            } else {
                if ($newQty > $product['stock']) {
                    return ['success' => false, 'message' => 'Số lượng vượt quá tồn kho.'];
                }
            }
        }

        if ($existing) {
            DB::execute('UPDATE cart_items SET quantity = ? WHERE id = ?', [$newQty, $existing['id']]);
        } else {
            DB::insert(
                "INSERT INTO cart_items (session_id, user_id, product_id, quantity, color, storage, flash_sale_item_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$id['session_id'], $id['user_id'], $productId, $qty, $color, $storage, $flashSaleItemId]
            );
        }

        return ['success' => true, 'message' => 'Đã thêm vào giỏ hàng!', 'count' => self::getCount()];
    }

    /**
     * Cập nhật số lượng
     */
    public static function updateItem(int $itemId, int $qty): array {
        if ($qty <= 0) {
            return self::removeItem($itemId);
        }

        // === LOGIC FLASH SALE ===
        $item = DB::queryOne("SELECT * FROM cart_items WHERE id = ?", [$itemId]);
        if ($item && $item['flash_sale_item_id']) {
            if (!isLoggedIn()) {
                return ['success' => false, 'message' => 'Bạn cần đăng nhập để thao tác sản phẩm Flash Sale!'];
            }
            $userId = $_SESSION['user_id'];
            $limitRow = DB::queryOne("SELECT limit_per_user FROM flash_sale_items WHERE id = ?", [$item['flash_sale_item_id']]);
            if ($limitRow && $qty > $limitRow['limit_per_user']) {
                return ['success' => false, 'message' => 'Số lượng vượt quá giới hạn mua (' . $limitRow['limit_per_user'] . ' sản phẩm/khách)!'];
            }
            require_once __DIR__ . '/FlashSale.php';
            $success = FlashSale::adjustHold($userId, $item['flash_sale_item_id'], $qty);
            if (!$success) {
                return ['success' => false, 'message' => 'Không đủ tồn kho Flash Sale!'];
            }
        }
        // ========================

        if ($item && !$item['flash_sale_item_id']) {
            $product = DB::queryOne('SELECT stock FROM products WHERE id = ?', [$item['product_id']]);
            $variant = DB::queryOne(
                "SELECT stock FROM product_variants WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? = '')) AND (storage_name = ? OR (storage_name IS NULL AND ? = ''))",
                [$item['product_id'], $item['color'], $item['color'], $item['storage'], $item['storage']]
            );

            if ($variant) {
                if ($qty > $variant['stock']) {
                    return ['success' => false, 'message' => "Số lượng vượt quá tồn kho của phân loại này (Còn {$variant['stock']})."];
                }
            } else if ($product) {
                if ($qty > $product['stock']) {
                    return ['success' => false, 'message' => 'Số lượng vượt quá tồn kho.'];
                }
            }
        }

        [$where, $params] = self::getWhere();
        DB::execute("UPDATE cart_items SET quantity = ? WHERE id = ? " . str_replace('WHERE', 'AND', $where),
            array_merge([$qty, $itemId], $params));
        return ['success' => true, 'count' => self::getCount(), 'subtotal' => self::getSubtotal()];
    }

    /**
     * Xóa item khỏi giỏ
     */
    public static function removeItem(int $itemId): array {
        // === LOGIC FLASH SALE ===
        $item = DB::queryOne("SELECT * FROM cart_items WHERE id = ?", [$itemId]);
        if ($item && $item['flash_sale_item_id']) {
            $userId = $_SESSION['user_id'] ?? 0;
            require_once __DIR__ . '/FlashSale.php';
            FlashSale::cancelHold($userId, $item['flash_sale_item_id']);
        }
        // ========================

        [$where, $params] = self::getWhere();
        DB::execute("DELETE FROM cart_items WHERE id = ? " . str_replace('WHERE', 'AND', $where),
            array_merge([$itemId], $params));
        return ['success' => true, 'count' => self::getCount(), 'subtotal' => self::getSubtotal()];
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public static function clear(): void {
        // === LOGIC FLASH SALE ===
        $items = self::getItems();
        $userId = $_SESSION['user_id'] ?? 0;
        require_once __DIR__ . '/FlashSale.php';
        foreach ($items as $it) {
            if ($it['flash_sale_item_id']) {
                FlashSale::cancelHold($userId, $it['flash_sale_item_id']);
            }
        }
        // ========================

        [$where, $params] = self::getWhere();
        DB::execute("DELETE FROM cart_items $where", $params);
    }

    /**
     * Merge giỏ hàng guest vào user sau khi đăng nhập
     */
    public static function mergeGuestCart(int $userId): void {
        $sessionId = session_id();
        $guestItems = DB::query(
            'SELECT * FROM cart_items WHERE session_id = ? AND user_id IS NULL',
            [$sessionId]
        );

        foreach ($guestItems as $item) {
            $existing = DB::queryOne(
                'SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ? AND color = ? AND storage = ?',
                [$userId, $item['product_id'], $item['color'], $item['storage']]
            );
            if ($existing) {
                DB::execute('UPDATE cart_items SET quantity = quantity + ? WHERE id = ?',
                    [$item['quantity'], $existing['id']]);
                DB::execute('DELETE FROM cart_items WHERE id = ?', [$item['id']]);
            } else {
                DB::execute('UPDATE cart_items SET user_id = ?, session_id = NULL WHERE id = ?',
                    [$userId, $item['id']]);
            }
        }
    }

    /**
     * Lấy dữ liệu đầy đủ cho giỏ hàng (tính tổng, áp coupon)
     */
    public static function getSummary(?string $couponCode = null): array {
        $items = self::getItems();
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $couponMsg = '';
        if ($couponCode) {
            $userId = $_SESSION['user_id'] ?? null;
            $coupon = Coupon::validate($couponCode, $subtotal, $userId, $items);
            if ($coupon['valid']) {
                $discount = $coupon['discount'];
                $couponMsg = $coupon['message'];
            }
        }

        $shippingFee = 0; // Free shipping
        $total = max(0, $subtotal - $discount + $shippingFee);

        return [
            'items'        => $items,
            'subtotal'     => $subtotal,
            'discount'     => $discount,
            'shipping_fee' => $shippingFee,
            'total'        => $total,
            'count'        => array_sum(array_column($items, 'quantity')),
            'coupon_msg'   => $couponMsg,
        ];
    }
}
