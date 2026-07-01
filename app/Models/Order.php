<?php
// ============================================================
// models/Order.php — Order Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Core/functions.php';

class Order {

    /**
     * Tạo đơn hàng mới từ giỏ hàng
     */
    public static function create(
        ?int    $userId,
        array   $cartItems,
        array   $shipping,
        string  $paymentMethod,
        float   $subtotal,
        float   $discount,
        float   $shippingFee,
        float   $total,
        ?string $couponCode = null,
        string  $notes = ''
    ): array {

        if (empty($cartItems)) {
            return ['success' => false, 'message' => 'Giỏ hàng trống.'];
        }

        $orderNumber = generateOrderNumber();

        // Tạo order
        $orderId = DB::insert(
            "INSERT INTO orders (order_number, user_id, full_name, phone, email, address, province, district,
             shipping_method, payment_method, subtotal, discount, shipping_fee, total, coupon_code, notes)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [
                $orderNumber, $userId,
                $shipping['full_name'], $shipping['phone'], $shipping['email'] ?? '',
                $shipping['address'], $shipping['province'] ?? '', $shipping['district'] ?? '',
                $shipping['shipping_method'] ?? 'fast', $paymentMethod,
                $subtotal, $discount, $shippingFee, $total, $couponCode, $notes,
            ]
        );

        // Thêm order items
        foreach ($cartItems as $item) {
            $flashSaleItemId = !empty($item['flash_sale_item_id']) ? $item['flash_sale_item_id'] : null;
            DB::insert(
                "INSERT INTO order_items (order_id, product_id, name, price, quantity, color, storage, thumbnail, flash_sale_item_id)
                 VALUES (?,?,?,?,?,?,?,?,?)",
                [
                    $orderId, $item['product_id'], $item['name'],
                    $item['price'], $item['quantity'], $item['color'] ?? '',
                    $item['storage'] ?? '', $item['thumbnail'] ?? '',
                    $flashSaleItemId
                ]
            );

            // Xử lý đơn hàng flash sale
            if ($flashSaleItemId) {
                DB::execute(
                    "UPDATE flash_sale_orders 
                     SET status = 'paid' 
                     WHERE user_id = ? AND flash_sale_item_id = ? AND status = 'pending'",
                    [$userId, $flashSaleItemId]
                );
                DB::execute(
                    "UPDATE flash_sale_items 
                     SET stock_sold = stock_sold + ? 
                     WHERE id = ?",
                    [$item['quantity'], $flashSaleItemId]
                );
            }

            // Tạm giữ tồn kho
            require_once __DIR__ . '/Product.php';
            Product::reserveStock($item['product_id'], $item['quantity'], $item['color'] ?? '', $item['storage'] ?? '');
        }

        // Tăng usage coupon
        if ($couponCode) {
            require_once __DIR__ . '/Coupon.php';
            Coupon::incrementUsage($couponCode);
            if ($userId) {
                Coupon::markVoucherUsed($userId, $couponCode);
            }
        }

        return [
            'success'      => true,
            'order_id'     => $orderId,
            'order_number' => $orderNumber,
            'message'      => 'Đặt hàng thành công!',
        ];
    }

    /**
     * Lấy đơn hàng theo ID (kèm items)
     */
    public static function getById(int $orderId): ?array {
        $order = DB::queryOne('SELECT * FROM orders WHERE id = ?', [$orderId]);
        if (!$order) return null;
        $order['items'] = DB::query('SELECT * FROM order_items WHERE order_id = ?', [$orderId]);
        return $order;
    }

    /**
     * Lấy đơn hàng theo order_number
     */
    public static function getByNumber(string $orderNumber): ?array {
        $order = DB::queryOne('SELECT * FROM orders WHERE order_number = ?', [$orderNumber]);
        if (!$order) return null;
        $order['items'] = DB::query('SELECT * FROM order_items WHERE order_id = ?', [$order['id']]);
        return $order;
    }

    /**
     * Lấy đơn hàng của user (có hỗ trợ lọc theo trạng thái)
     */
    public static function getByUser(int $userId, int $page = 1, string $status = ''): array {
        $whereClause = 'WHERE o.user_id = ?';
        $params = [$userId];
        
        if ($status !== '') {
            $whereClause .= ' AND o.status = ?';
            $params[] = $status;
        }

        $cnt = DB::queryOne("SELECT COUNT(*) as t FROM orders o $whereClause", $params);
        $pager = paginate((int)($cnt['t']??0), $page, 10);
        
        $orders = DB::query(
            "SELECT o.*, COUNT(oi.id) as item_count
             FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id
             $whereClause GROUP BY o.id ORDER BY o.created_at DESC
             LIMIT {$pager['perPage']} OFFSET {$pager['offset']}",
            $params
        );
        return ['orders' => $orders, 'pager' => $pager];
    }

    /**
     * Admin: Lấy tất cả đơn hàng
     */
    public static function getAllAdmin(int $page = 1, string $status = ''): array {
        $where = $status ? 'WHERE o.status = ?' : '';
        $params = $status ? [$status] : [];
        $cnt = DB::queryOne("SELECT COUNT(*) as t FROM orders o $where", $params);
        $pager = paginate((int)($cnt['t']??0), $page, 20);
        $orders = DB::query(
            "SELECT o.*, u.email as user_email FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             $where ORDER BY o.created_at DESC
             LIMIT {$pager['perPage']} OFFSET {$pager['offset']}",
            $params
        );
        return ['orders' => $orders, 'pager' => $pager];
    }

    /**
     * Admin: Cập nhật trạng thái đơn hàng
     */
    public static function updateStatus(int $orderId, string $status): bool {
        $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowed)) return false;

        $order = self::getById($orderId);
        if (!$order) return false;
        $oldStatus = $order['status'];

        $success = DB::execute('UPDATE orders SET status = ? WHERE id = ?', [$status, $orderId]) > 0;

        if ($success && $oldStatus !== $status) {
            require_once __DIR__ . '/Product.php';
            require_once __DIR__ . '/Inventory.php';

            // Giao hàng (Xuất kho thực tế)
            if ($status === 'shipped' && in_array($oldStatus, ['pending', 'processing'])) {
                foreach ($order['items'] as $item) {
                    Product::commitStock($item['product_id'], $item['quantity']);
                    Inventory::addLog(
                        $item['product_id'], 'sale', -$item['quantity'], 
                        $order['order_number'], 'Bán hàng (Xuất kho)', null, null, $_SESSION['user_id'] ?? null
                    );
                }
            }
            // Huỷ đơn chưa giao (Nhả tồn kho đã giữ)
            elseif ($status === 'cancelled' && in_array($oldStatus, ['pending', 'processing'])) {
                foreach ($order['items'] as $item) {
                    Product::cancelReserveStock($item['product_id'], $item['quantity'], $item['color'] ?? '', $item['storage'] ?? '');
                    if (!empty($item['flash_sale_item_id'])) {
                        DB::execute(
                            "UPDATE flash_sale_items SET stock_sold = GREATEST(0, CAST(stock_sold AS SIGNED) - ?) WHERE id = ?",
                            [$item['quantity'], $item['flash_sale_item_id']]
                        );
                        require_once __DIR__ . '/FlashSale.php';
                        FlashSale::releaseVirtualStock($item['flash_sale_item_id'], $item['quantity']);
                    }
                }
            }
            // Khách trả hàng (Đã giao rồi nhưng huỷ)
            elseif ($status === 'cancelled' && in_array($oldStatus, ['shipped', 'delivered'])) {
                foreach ($order['items'] as $item) {
                    DB::execute('UPDATE products SET stock = stock + ? WHERE id = ?', [$item['quantity'], $item['product_id']]);
                    if (!empty($item['color']) || !empty($item['storage'])) {
                        DB::execute(
                            "UPDATE product_variants SET stock = stock + ? WHERE product_id = ? AND (color_name = ? OR (color_name IS NULL AND ? = '')) AND (storage_name = ? OR (storage_name IS NULL AND ? = ''))",
                            [$item['quantity'], $item['product_id'], $item['color'], $item['color'], $item['storage'], $item['storage']]
                        );
                    }
                    if (!empty($item['flash_sale_item_id'])) {
                        DB::execute(
                            "UPDATE flash_sale_items SET stock_sold = GREATEST(0, CAST(stock_sold AS SIGNED) - ?) WHERE id = ?",
                            [$item['quantity'], $item['flash_sale_item_id']]
                        );
                        require_once __DIR__ . '/FlashSale.php';
                        FlashSale::releaseVirtualStock($item['flash_sale_item_id'], $item['quantity']);
                    }
                    Inventory::addLog(
                        $item['product_id'], 'return', $item['quantity'], 
                        $order['order_number'], 'Khách trả hàng', null, null, $_SESSION['user_id'] ?? null
                    );
                }
            }

            if ($status === 'cancelled' && !empty($order['coupon_code'])) {
                DB::execute('UPDATE coupons SET used_count = GREATEST(0, used_count - 1) WHERE code = ?', [$order['coupon_code']]);
                require_once __DIR__ . '/Coupon.php';
                Coupon::refundVoucher($order['user_id'], $order['coupon_code']);
            }
        }
        return $success;
    }

    /**
     * Cập nhật trạng thái thanh toán VNPay
     */
    public static function updatePaymentStatus(string $orderNumber, string $status, ?string $txnId = null): bool {
        $allowed = ['pending', 'paid', 'failed', 'refunded'];
        if (!in_array($status, $allowed)) return false;

        $params = [$status];
        $sql = "UPDATE orders SET payment_status = ?";
        
        if ($txnId !== null) {
            $sql .= ", vnpay_tran_id = ?";
            $params[] = $txnId;
        }

        $sql .= " WHERE order_number = ?";
        $params[] = $orderNumber;

        return DB::execute($sql, $params) > 0;
    }

    /**
     * Nhãn trạng thái màu sắc cho UI
     */
    public static function statusBadge(string $status): array {
        return match($status) {
            'pending'    => ['label' => 'Chờ xử lý',   'color' => 'amber'],
            'processing' => ['label' => 'Đang xử lý',  'color' => 'blue'],
            'shipped'    => ['label' => 'Đang giao',   'color' => 'indigo'],
            'delivered'  => ['label' => 'Đã giao',     'color' => 'green'],
            'cancelled'  => ['label' => 'Đã huỷ',      'color' => 'red'],
            default      => ['label' => $status, 'color' => 'gray'],
        };
    }
}
