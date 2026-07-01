<?php
// migrate_footer.php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

try {
    // 1. Tạo bảng newsletters
    DB::execute("
    CREATE TABLE IF NOT EXISTS newsletters (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 2. Tạo bảng footer_settings
    DB::execute("
    CREATE TABLE IF NOT EXISTS footer_settings (
        setting_key VARCHAR(255) PRIMARY KEY,
        setting_value TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // 3. Điền dữ liệu mặc định (Seeder)
    $defaultSettings = [
        'brand_name' => 'V-Tech',
        'slogan' => 'Tiên phong công nghệ Việt, mang đến trải nghiệm số đỉnh cao với dịch vụ khách hàng chuẩn mực.',
        'hotline' => '1900 1234',
        'support_hours' => '8:00 - 22:00',
        'company_name' => 'CÔNG TY CỔ PHẦN BÁN LẺ V-TECH',
        'company_address' => 'Tòa nhà V-Tech Tower, Số 1 Đường Công Nghệ, Cầu Giấy, Hà Nội',
        'company_email' => 'contact@vtech.vn',
        'company_gcn' => 'GCNĐKDN: 0123456789 do Sở KH&ĐT TP.HN cấp',
        'dmca_enabled' => '1',
        'dmca_badge_url' => 'https://images.dmca.com/Badges/dmca_protected_sml_120n.png?ID=b5f7e7a5-971c-4b68-b7a5-48b264e1ff15',
        'dmca_href' => '#',
        'bct_enabled' => '1',
        'bct_badge_url' => 'https://kiemtientuweb.com/ckfinder/userfiles/images/icon-bct.png',
        'bct_href' => '#',
        'social_links' => json_encode([
            'fb' => '#',
            'yt' => '#',
            'tt' => '#',
            'ig' => '#'
        ], JSON_UNESCAPED_UNICODE),
        'policy_links' => json_encode([
            ['id' => 1, 'label' => 'Chính sách bảo hành 24T', 'url' => '#', 'icon' => 'verified', 'sort' => 1],
            ['id' => 2, 'label' => 'Chính sách đổi trả 30 ngày', 'url' => '#', 'icon' => 'swap_horiz', 'sort' => 2],
            ['id' => 3, 'label' => 'Chính sách giao hàng', 'url' => '#', 'icon' => 'local_shipping', 'sort' => 3],
            ['id' => 4, 'label' => 'Bảo mật thông tin', 'url' => '#', 'icon' => 'security', 'sort' => 4],
            ['id' => 5, 'label' => 'Câu hỏi thường gặp', 'url' => '#', 'icon' => 'help', 'sort' => 5]
        ], JSON_UNESCAPED_UNICODE),
        'payment_methods' => json_encode([
            'visa' => 1,
            'master' => 1,
            'jcb' => 1,
            'vnpay' => 1,
            'momo' => 1
        ]),
        'shipping_partners' => json_encode([
            'ghn' => 1,
            'ghtk' => 1,
            'viettel' => 1
        ]),
        'copyright_year' => '2024',
        'copyright_text' => 'Designed with ♥ in Vietnam'
    ];

    foreach ($defaultSettings as $key => $value) {
        DB::execute("
            INSERT INTO footer_settings (setting_key, setting_value) 
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = ?
        ", [$key, $value, $value]);
    }

    echo "Footer migration and seeding completed successfully.\n";
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
