<?php
// ============================================================
// models/Coupon.php — Coupon Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';

class Coupon {

    /**
     * Validate và tính giảm giá của coupon
     */
    public static function validate(string $code, float $orderTotal, ?int $userId = null, array $cartItems = []): array {
        $coupon = DB::queryOne(
            "SELECT * FROM coupons WHERE code = ? AND is_active = 1
             AND (expires_at IS NULL OR expires_at > NOW())
             AND (start_time IS NULL OR start_time <= NOW())
             AND used_count < max_uses",
            [strtoupper(trim($code))]
        );

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Mã giảm giá không hợp lệ, đã hết hạn hoặc chưa đến thời gian áp dụng.', 'discount' => 0];
        }

        if ($orderTotal < $coupon['min_order']) {
            return [
                'valid'    => false,
                'message'  => 'Đơn hàng tối thiểu ' . formatPrice($coupon['min_order']) . ' để áp dụng mã này.',
                'discount' => 0
            ];
        }

        if ($userId) {
            $usedCount = DB::queryOne(
                "SELECT COUNT(*) as cnt FROM orders WHERE user_id = ? AND coupon_code = ? AND status != 'cancelled'",
                [$userId, $coupon['code']]
            )['cnt'] ?? 0;

            if ($usedCount > 0) {
                return ['valid' => false, 'message' => 'Bạn đã sử dụng mã giảm giá này rồi.', 'discount' => 0];
            }
        }

        if (!empty($coupon['applicable_brands']) && !empty($cartItems)) {
            $allowedBrands = array_map('trim', explode(',', strtolower($coupon['applicable_brands'])));
            $hasAllowedBrand = false;
            foreach ($cartItems as $item) {
                if (!empty($item['brand']) && in_array(strtolower(trim($item['brand'])), $allowedBrands)) {
                    $hasAllowedBrand = true;
                    break;
                }
            }
            if (!$hasAllowedBrand) {
                return ['valid' => false, 'message' => 'Mã giảm giá chỉ áp dụng cho thương hiệu: ' . $coupon['applicable_brands'], 'discount' => 0];
            }
        }

        $discount = $coupon['discount_type'] === 'percent'
            ? ($orderTotal * $coupon['discount_value'] / 100)
            : (float) $coupon['discount_value'];

        if ($coupon['discount_type'] === 'percent' && $coupon['max_discount'] > 0) {
            $discount = min($discount, (float) $coupon['max_discount']);
        }

        return [
            'valid'    => true,
            'message'  => 'Áp dụng thành công! Giảm ' . formatPrice($discount),
            'discount' => $discount,
            'coupon'   => $coupon,
        ];
    }

    /**
     * Tăng số lần sử dụng sau khi đặt hàng thành công
     */
    public static function incrementUsage(string $code): void {
        DB::execute("UPDATE coupons SET used_count = used_count + 1 WHERE code = ?", [strtoupper($code)]);
    }

    /**
     * Lấy danh sách voucher công khai để hiển thị trên trang chủ
     */
    public static function getHotVouchers(int $limit = 4, ?int $userId = null): array {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM user_vouchers uv WHERE uv.coupon_id = c.id AND uv.user_id = ?) as is_collected 
                FROM coupons c 
                WHERE c.is_active = 1 
                AND (c.expires_at IS NULL OR c.expires_at > NOW())
                AND (c.start_time IS NULL OR c.start_time <= NOW())
                AND c.used_count < c.max_uses
                ORDER BY c.discount_value DESC
                LIMIT ?";
        return DB::query($sql, [$userId ?? 0, $limit]);
    }

    /**
     * Khách hàng lưu voucher vào ví
     */
    public static function collectVoucher(int $userId, int $couponId): array {
        // Kiểm tra coupon có tồn tại và hợp lệ không
        $coupon = DB::queryOne("SELECT * FROM coupons WHERE id = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) AND used_count < max_uses", [$couponId]);
        if (!$coupon) {
            return ['success' => false, 'message' => 'Voucher không tồn tại hoặc đã hết lượt sử dụng.'];
        }

        // Đã lưu chưa?
        $exists = DB::queryOne("SELECT id FROM user_vouchers WHERE user_id = ? AND coupon_id = ?", [$userId, $couponId]);
        if ($exists) {
            return ['success' => false, 'message' => 'Bạn đã lưu voucher này rồi.'];
        }

        DB::insert("INSERT INTO user_vouchers (user_id, coupon_id) VALUES (?, ?)", [$userId, $couponId]);
        return ['success' => true, 'message' => 'Lưu voucher thành công!'];
    }

    /**
     * Lấy ví voucher của khách hàng
     */
    public static function getUserVouchers(int $userId): array {
        $vouchers = DB::query(
            "SELECT c.*, uv.is_used, uv.used_at, uv.collected_at 
             FROM user_vouchers uv
             JOIN coupons c ON uv.coupon_id = c.id
             WHERE uv.user_id = ?
             ORDER BY uv.is_used ASC, c.expires_at ASC",
            [$userId]
        );

        $active = [];
        $expiredOrUsed = [];
        $now = time();

        foreach ($vouchers as $v) {
            $isExpired = $v['expires_at'] ? (strtotime($v['expires_at']) < $now) : false;
            $isUsed = (bool) $v['is_used'];
            
            if ($isUsed || $isExpired) {
                $expiredOrUsed[] = $v;
            } else {
                $active[] = $v;
            }
        }

        return ['active' => $active, 'history' => $expiredOrUsed];
    }

    /**
     * Đánh dấu voucher đã dùng trong ví
     */
    public static function markVoucherUsed(int $userId, string $couponCode): void {
        $coupon = DB::queryOne("SELECT id FROM coupons WHERE code = ?", [strtoupper($couponCode)]);
        if ($coupon) {
            DB::execute("UPDATE user_vouchers SET is_used = 1, used_at = NOW() WHERE user_id = ? AND coupon_id = ?", [$userId, $coupon['id']]);
        }
    }

    /**
     * Hoàn trả voucher lại ví khi hủy đơn
     */
    public static function refundVoucher(int $userId, string $couponCode): void {
        $coupon = DB::queryOne("SELECT id FROM coupons WHERE code = ?", [strtoupper($couponCode)]);
        if ($coupon) {
            DB::execute("UPDATE user_vouchers SET is_used = 0, used_at = NULL WHERE user_id = ? AND coupon_id = ?", [$userId, $coupon['id']]);
        }
    }
}
