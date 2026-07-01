<?php
// Tự động chạy migration cấu trúc Tin Tức mới
require_once __DIR__ . '/../app/Core/db.php';

try {
    // 1. Tạo bảng Danh mục tin tức (news_categories)
    DB::execute("CREATE TABLE IF NOT EXISTS `news_categories` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `slug` varchar(255) NOT NULL,
      `sort_order` int(11) DEFAULT 0,
      PRIMARY KEY (`id`),
      UNIQUE KEY `slug` (`slug`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    // 2. Tạo bảng Tin tức (news) thay cho news_posts
    DB::execute("DROP TABLE IF EXISTS `news_posts`;");
    DB::execute("CREATE TABLE IF NOT EXISTS `news` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(500) NOT NULL,
      `slug` varchar(500) NOT NULL,
      `thumbnail` varchar(500) DEFAULT NULL,
      `summary` text DEFAULT NULL,
      `content` longtext DEFAULT NULL,
      `category_id` int(11) DEFAULT NULL,
      `tags` varchar(255) DEFAULT NULL,
      `views_count` int(11) DEFAULT 0,
      `status` varchar(50) DEFAULT 'draft',
      `meta_title` varchar(500) DEFAULT NULL,
      `meta_desc` text DEFAULT NULL,
      `published_at` timestamp NULL DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`),
      UNIQUE KEY `slug` (`slug`),
      KEY `category_id` (`category_id`),
      CONSTRAINT `fk_news_category` FOREIGN KEY (`category_id`) REFERENCES `news_categories` (`id`) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    // 3. Tạo bảng Gắn kết Sản phẩm (news_products)
    DB::execute("CREATE TABLE IF NOT EXISTS `news_products` (
      `news_id` int(11) NOT NULL,
      `product_id` int(11) NOT NULL,
      PRIMARY KEY (`news_id`,`product_id`),
      KEY `product_id` (`product_id`),
      CONSTRAINT `fk_np_news` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
      CONSTRAINT `fk_np_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");

    // 4. Seed dữ liệu mẫu (Danh mục)
    $catCount = DB::queryOne("SELECT COUNT(*) as count FROM news_categories")['count'];
    if ($catCount == 0) {
        $cats = [
            ['Đánh giá', 'danh-gia', 1],
            ['So sánh', 'so-sanh', 2],
            ['Mẹo hay', 'meo-hay', 3],
            ['Mở hộp', 'mo-hop', 4],
            ['Tin khuyến mãi', 'tin-khuyen-mai', 5]
        ];
        foreach ($cats as $c) {
            DB::insert("INSERT INTO news_categories (name, slug, sort_order) VALUES (?, ?, ?)", $c);
        }
    }

    // 5. Seed dữ liệu mẫu (Tin tức)
    $newsCount = DB::queryOne("SELECT COUNT(*) as count FROM news")['count'];
    if ($newsCount == 0) {
        $dummyHtml = '<h2>Phần 1: Thiết kế</h2><p>Thiết kế của dòng sản phẩm mới năm nay mang nhiều đột phá với viền Titanium siêu mỏng...</p><h2>Phần 2: Hiệu năng</h2><p>Được trang bị vi xử lý thế hệ mới, máy xử lý mượt mà mọi tựa game nặng nhất hiện nay ở mức cấu hình Max Setting.</p><h2>Kết luận</h2><p>Đây chắc chắn là siêu phẩm đáng mua nhất nửa cuối năm nay.</p>';
        
        $posts = [
            [
                'Đánh giá chi tiết iPhone 15 Pro Max sau 1 tháng sử dụng', 'danh-gia-chi-tiet-iphone-15-pro-max', 
                'https://cdn.tgdd.vn/Files/2023/09/20/1548545/danh-gia-iphone-15-pro-max-12.jpg',
                'iPhone 15 Pro Max năm nay có thực sự đáng để nâng cấp khi khung viền Titanium và camera 5x là tâm điểm chú ý?',
                $dummyHtml, 1, 'Đánh giá, Mở hộp', 15420, 'published', 'Đánh giá chi tiết iPhone 15 Pro Max', 'Xem ngay bài đánh giá chi tiết iPhone 15 Pro Max...'
            ],
            [
                'So sánh Samsung Galaxy S24 Ultra và iPhone 15 Pro Max', 'so-sanh-samsung-galaxy-s24-ultra-va-iphone-15-pro-max',
                'https://cdn.tgdd.vn/Files/2024/01/21/1561332/so-sanh-s24-ultra-va-iphone-15-pro-max-2-210124-113204-800-resize.jpg',
                'Cuộc chiến vương quyền giữa hai ông lớn Apple và Samsung chưa bao giờ hết HOT. Đâu mới là ông vua smartphone 2024?',
                $dummyHtml, 2, 'So sánh, Flagship', 8932, 'published', 'So sánh Galaxy S24 Ultra vs iPhone 15 Pro Max', 'So sánh chi tiết thiết kế, cấu hình, camera...'
            ],
            [
                'Mẹo tăng tuổi thọ pin điện thoại mà 99% người dùng không biết', 'meo-tang-tuoi-tho-pin-dien-thoai',
                'https://cdn.tgdd.vn/Files/2021/04/16/1343710/cach-sac-pin-dien-thoai-moi-dung-chuan-giup-pin--8-800x450.jpg',
                'Đừng để viên pin điện thoại của bạn chai đi nhanh chóng chỉ vì những thói quen sạc pin sai lầm hằng ngày.',
                $dummyHtml, 3, 'Mẹo hay, Pin', 21450, 'published', 'Mẹo tăng tuổi thọ pin điện thoại', 'Tổng hợp các mẹo sạc pin đúng cách...'
            ]
        ];

        foreach ($posts as $p) {
            DB::insert("INSERT INTO news (title, slug, thumbnail, summary, content, category_id, tags, views_count, status, meta_title, meta_desc, published_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())", $p);
        }
    }

    echo "Migration for News Module completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
