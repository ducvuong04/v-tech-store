<?php
require_once __DIR__ . '/../Core/db.php';

class News {
    public static function getAllAdmin() {
        $sql = "SELECT n.*, c.name as category_name 
                FROM news n 
                LEFT JOIN news_categories c ON n.category_id = c.id 
                ORDER BY n.created_at DESC";
        return DB::query($sql);
    }

    public static function getLatest(int $limit = 4): array {
        $sql = "SELECT n.*, c.name as category_name 
                FROM news n
                LEFT JOIN news_categories c ON n.category_id = c.id
                WHERE n.status = 'published' AND n.published_at <= NOW()
                ORDER BY n.published_at DESC
                LIMIT ?";
        return DB::query($sql, [$limit]);
    }

    public static function getByCategory(int $categoryId, int $limit = 6): array {
        $sql = "SELECT n.*, c.name as category_name 
                FROM news n
                LEFT JOIN news_categories c ON n.category_id = c.id
                WHERE n.category_id = ? AND n.status = 'published' AND n.published_at <= NOW()
                ORDER BY n.published_at DESC
                LIMIT ?";
        return DB::query($sql, [$categoryId, $limit]);
    }

    public static function getBySlug(string $slug): ?array {
        $sql = "SELECT n.*, c.name as category_name 
                FROM news n
                LEFT JOIN news_categories c ON n.category_id = c.id
                WHERE n.slug = ?";
        return DB::queryOne($sql, [$slug]);
    }

    public static function getById($id): ?array {
        return DB::queryOne("SELECT * FROM news WHERE id = ?", [$id]);
    }

    public static function incrementViews(int $id): void {
        DB::execute("UPDATE news SET views_count = views_count + 1 WHERE id = ?", [$id]);
    }

    public static function insert($data) {
        $sql = "INSERT INTO news (title, slug, thumbnail, summary, content, category_id, tags, status, meta_title, meta_desc, published_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        return DB::insert($sql, [
            $data['title'], $data['slug'], $data['thumbnail'], $data['summary'], 
            $data['content'], $data['category_id'], $data['tags'], $data['status'], 
            $data['meta_title'], $data['meta_desc'], 
            $data['published_at'] ?: null
        ]);
    }

    public static function update($id, $data) {
        $sql = "UPDATE news SET 
                title=?, slug=?, thumbnail=?, summary=?, content=?, 
                category_id=?, tags=?, status=?, meta_title=?, meta_desc=?, published_at=? 
                WHERE id=?";
        return DB::execute($sql, [
            $data['title'], $data['slug'], $data['thumbnail'], $data['summary'], 
            $data['content'], $data['category_id'], $data['tags'], $data['status'], 
            $data['meta_title'], $data['meta_desc'], 
            $data['published_at'] ?: null, 
            $id
        ]);
    }

    public static function delete($id) {
        return DB::execute("DELETE FROM news WHERE id = ?", [$id]);
    }

    // Related Products functions
    public static function attachProduct($newsId, $productId) {
        return DB::insert("INSERT IGNORE INTO news_products (news_id, product_id) VALUES (?, ?)", [$newsId, $productId]);
    }

    public static function detachAllProducts($newsId) {
        return DB::execute("DELETE FROM news_products WHERE news_id = ?", [$newsId]);
    }

    public static function getRelatedProducts($newsId) {
        $sql = "SELECT p.* FROM products p
                JOIN news_products np ON p.id = np.product_id
                WHERE np.news_id = ?";
        return DB::query($sql, [$newsId]);
    }
}
