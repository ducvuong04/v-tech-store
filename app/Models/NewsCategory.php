<?php
require_once __DIR__ . '/../Core/db.php';

class NewsCategory {
    public static function getAll() {
        return DB::query("SELECT * FROM news_categories ORDER BY sort_order ASC, id DESC");
    }

    public static function getById($id) {
        return DB::queryOne("SELECT * FROM news_categories WHERE id = ?", [$id]);
    }

    public static function getBySlug($slug) {
        return DB::queryOne("SELECT * FROM news_categories WHERE slug = ?", [$slug]);
    }

    public static function insert($data) {
        $sql = "INSERT INTO news_categories (name, slug, sort_order) VALUES (?, ?, ?)";
        return DB::insert($sql, [$data['name'], $data['slug'], $data['sort_order'] ?? 0]);
    }

    public static function update($id, $data) {
        $sql = "UPDATE news_categories SET name = ?, slug = ?, sort_order = ? WHERE id = ?";
        return DB::execute($sql, [$data['name'], $data['slug'], $data['sort_order'] ?? 0, $id]);
    }

    public static function delete($id) {
        // Since foreign key constraint is ON DELETE SET NULL, we can safely delete
        return DB::execute("DELETE FROM news_categories WHERE id = ?", [$id]);
    }
}
