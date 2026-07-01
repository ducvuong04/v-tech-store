<?php
require_once __DIR__ . '/../Core/db.php';

class Banner {
    public static function getAll() {
        return DB::query("SELECT * FROM home_banners ORDER BY sort_order ASC, id DESC");
    }

    public static function getActiveBanners($limit = 2) {
        return DB::query("
            SELECT * FROM home_banners 
            WHERE is_active = 1 
            ORDER BY sort_order ASC, id DESC
            LIMIT ?
        ", [$limit]);
    }

    public static function getById($id) {
        return DB::queryOne("SELECT * FROM home_banners WHERE id = ?", [$id]);
    }

    public static function insert($data) {
        $sql = "INSERT INTO home_banners (title, image_url, link, sort_order, is_active) 
                VALUES (?, ?, ?, ?, ?)";
        return DB::insert($sql, [
            $data['title'], $data['image_url'], $data['link'], 
            $data['sort_order'] ?? 0, $data['is_active'] ?? 1
        ]);
    }

    public static function update($id, $data) {
        $sql = "UPDATE home_banners SET 
                title=?, image_url=?, link=?, is_active=?
                WHERE id=?";
        return DB::execute($sql, [
            $data['title'], $data['image_url'], $data['link'], 
            $data['is_active'] ?? 1, $id
        ]);
    }

    public static function updateSortOrder($id, $order) {
        return DB::execute("UPDATE home_banners SET sort_order = ? WHERE id = ?", [$order, $id]);
    }

    public static function delete($id) {
        return DB::execute("DELETE FROM home_banners WHERE id = ?", [$id]);
    }
}
