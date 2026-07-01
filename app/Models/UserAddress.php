<?php
// ============================================================
// models/UserAddress.php — User Address Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';

class UserAddress {

    /**
     * Lấy tất cả địa chỉ của user
     */
    public static function getByUser(int $userId): array {
        return DB::query("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC, id DESC", [$userId]);
    }

    /**
     * Lấy 1 địa chỉ theo ID
     */
    public static function getById(int $id, int $userId): ?array {
        return DB::queryOne("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?", [$id, $userId]);
    }

    /**
     * Lấy địa chỉ mặc định của user
     */
    public static function getDefault(int $userId): ?array {
        return DB::queryOne("SELECT * FROM user_addresses WHERE user_id = ? AND is_default = 1", [$userId]);
    }

    /**
     * Thêm địa chỉ mới
     */
    public static function add(int $userId, array $data): int {
        // Nếu là địa chỉ đầu tiên hoặc user chọn làm mặc định, đặt is_default = 1
        $isDefault = (int)($data['is_default'] ?? 0);
        
        $count = DB::queryOne("SELECT COUNT(*) as c FROM user_addresses WHERE user_id = ?", [$userId]);
        if ($count['c'] == 0) {
            $isDefault = 1;
        }

        if ($isDefault == 1) {
            self::resetDefault($userId);
        }

        return DB::insert(
            "INSERT INTO user_addresses (user_id, full_name, phone, province, district, address, is_default)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $userId, 
                $data['full_name'], 
                $data['phone'], 
                $data['province'], 
                $data['district'], 
                $data['address'], 
                $isDefault
            ]
        );
    }

    /**
     * Cập nhật địa chỉ
     */
    public static function update(int $id, int $userId, array $data): bool {
        $isDefault = (int)($data['is_default'] ?? 0);
        
        if ($isDefault == 1) {
            self::resetDefault($userId);
        }

        return DB::execute(
            "UPDATE user_addresses 
             SET full_name = ?, phone = ?, province = ?, district = ?, address = ?, is_default = ?
             WHERE id = ? AND user_id = ?",
            [
                $data['full_name'], 
                $data['phone'], 
                $data['province'], 
                $data['district'], 
                $data['address'], 
                $isDefault,
                $id,
                $userId
            ]
        ) > 0;
    }

    /**
     * Xóa địa chỉ
     */
    public static function delete(int $id, int $userId): bool {
        return DB::execute("DELETE FROM user_addresses WHERE id = ? AND user_id = ?", [$id, $userId]) > 0;
    }

    /**
     * Đặt địa chỉ làm mặc định
     */
    public static function setDefault(int $id, int $userId): bool {
        self::resetDefault($userId);
        return DB::execute("UPDATE user_addresses SET is_default = 1 WHERE id = ? AND user_id = ?", [$id, $userId]) > 0;
    }

    /**
     * Gỡ bỏ cờ mặc định của tất cả địa chỉ thuộc user
     */
    private static function resetDefault(int $userId): void {
        DB::execute("UPDATE user_addresses SET is_default = 0 WHERE user_id = ?", [$userId]);
    }
}
