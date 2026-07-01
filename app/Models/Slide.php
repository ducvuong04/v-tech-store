<?php
require_once __DIR__ . '/../Core/db.php';

class Slide {
    public static function getAll() {
        return DB::query("SELECT * FROM home_slides ORDER BY sort_order ASC, id DESC");
    }

    public static function getActiveSlides() {
        $now = date('Y-m-d H:i:s');
        return DB::query("
            SELECT * FROM home_slides 
            WHERE is_active = 1 
              AND (start_date IS NULL OR start_date <= ?)
              AND (end_date IS NULL OR end_date >= ?)
            ORDER BY sort_order ASC, id DESC
        ", [$now, $now]);
    }

    public static function getById($id) {
        return DB::queryOne("SELECT * FROM home_slides WHERE id = ?", [$id]);
    }

    public static function insert($data) {
        $sql = "INSERT INTO home_slides (title, sub_tag, description, price, product_image, bg_color, cta_link, start_date, end_date, sort_order, is_active) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        return DB::insert($sql, [
            $data['title'], $data['sub_tag'], $data['description'], $data['price'],
            $data['product_image'], $data['bg_color'], $data['cta_link'], 
            $data['start_date'] ?: null, $data['end_date'] ?: null, 
            $data['sort_order'] ?? 0, $data['is_active'] ?? 1
        ]);
    }

    public static function update($id, $data) {
        $sql = "UPDATE home_slides SET 
                title=?, sub_tag=?, description=?, price=?, product_image=?, 
                bg_color=?, cta_link=?, start_date=?, end_date=?, is_active=?
                WHERE id=?";
        return DB::execute($sql, [
            $data['title'], $data['sub_tag'], $data['description'], $data['price'],
            $data['product_image'], $data['bg_color'], $data['cta_link'], 
            $data['start_date'] ?: null, $data['end_date'] ?: null, 
            $data['is_active'] ?? 1, $id
        ]);
    }

    public static function updateSortOrder($id, $order) {
        return DB::execute("UPDATE home_slides SET sort_order = ? WHERE id = ?", [$order, $id]);
    }

    public static function delete($id) {
        return DB::execute("DELETE FROM home_slides WHERE id = ?", [$id]);
    }
}
