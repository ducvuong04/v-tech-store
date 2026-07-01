<?php
// ============================================================
// app/Models/Brand.php — Brand Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';

class Brand {
    /**
     * Lấy tất cả thương hiệu
     */
    public static function getAll(): array {
        return DB::query("SELECT * FROM brands ORDER BY name ASC");
    }

    /**
     * Lấy thương hiệu nổi bật
     */
    public static function getFeatured(int $limit = 6): array {
        return DB::query("SELECT * FROM brands WHERE is_featured = 1 ORDER BY name ASC LIMIT ?", [$limit]);
    }

    /**
     * Lấy thương hiệu theo ID
     */
    public static function getById(int $id): ?array {
        return DB::queryOne("SELECT * FROM brands WHERE id = ?", [$id]);
    }

    /**
     * Lấy thương hiệu theo tên
     */
    public static function getByName(string $name): ?array {
        return DB::queryOne("SELECT * FROM brands WHERE name = ?", [$name]);
    }

    /**
     * Tạo thương hiệu mới
     */
    public static function create(array $data): int {
        return DB::insert(
            "INSERT INTO brands (name, logo_url, is_featured) VALUES (?, ?, ?)",
            [$data['name'], $data['logo_url'] ?? null, $data['is_featured'] ?? 0]
        );
    }

    /**
     * Cập nhật thương hiệu
     */
    public static function update(int $id, array $data): bool {
        return DB::execute(
            "UPDATE brands SET name = ?, logo_url = ?, is_featured = ? WHERE id = ?",
            [$data['name'], $data['logo_url'] ?? null, $data['is_featured'] ?? 0, $id]
        ) > 0;
    }

    /**
     * Cập nhật logo
     */
    public static function updateLogo(int $id, string $logoUrl): bool {
        return DB::execute("UPDATE brands SET logo_url = ? WHERE id = ?", [$logoUrl, $id]) > 0;
    }

    /**
     * Xóa thương hiệu
     */
    public static function delete(int $id): bool {
        return DB::execute("DELETE FROM brands WHERE id = ?", [$id]) > 0;
    }

    /**
     * Chuyển đổi trạng thái nổi bật
     */
    public static function toggleFeatured(int $id): bool {
        return DB::execute("UPDATE brands SET is_featured = NOT is_featured WHERE id = ?", [$id]) > 0;
    }
}
