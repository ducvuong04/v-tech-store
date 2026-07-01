<?php
// models/Footer.php
require_once __DIR__ . '/../Core/db.php';

class Footer {
    private static $cacheDir = __DIR__ . '/../../cache';
    private static $cacheFile = __DIR__ . '/../../cache/footer_settings.json';

    /**
     * Lấy toàn bộ cấu hình chân trang (có sử dụng File Cache)
     */
    public static function getSettings(): array {
        // 1. Kiểm tra cache file
        if (file_exists(self::$cacheFile)) {
            $cacheData = file_get_contents(self::$cacheFile);
            $settings = json_decode($cacheData, true);
            if (is_array($settings)) {
                return $settings;
            }
        }

        // 2. Nếu không có cache, lấy từ Database
        $raw = DB::query("SELECT * FROM footer_settings");
        $settings = [];
        foreach ($raw as $row) {
            $key = $row['setting_key'];
            $value = $row['setting_value'];

            // Giải mã các trường JSON
            if (in_array($key, ['social_links', 'policy_links', 'payment_methods', 'shipping_partners'])) {
                $decoded = json_decode($value, true);
                $settings[$key] = is_array($decoded) ? $decoded : [];
            } else {
                $settings[$key] = $value;
            }
        }

        // Đảm bảo các mảng cấu trúc không bị thiếu
        if (!isset($settings['social_links'])) $settings['social_links'] = [];
        if (!isset($settings['policy_links'])) $settings['policy_links'] = [];
        if (!isset($settings['payment_methods'])) $settings['payment_methods'] = [];
        if (!isset($settings['shipping_partners'])) $settings['shipping_partners'] = [];

        // 3. Ghi cache
        if (!is_dir(self::$cacheDir)) {
            mkdir(self::$cacheDir, 0755, true);
        }
        file_put_contents(self::$cacheFile, json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return $settings;
    }

    /**
     * Lưu cấu hình chân trang và làm mới Cache
     */
    public static function saveSettings(array $data): void {
        $allowedKeys = [
            'brand_name', 'slogan', 'hotline', 'support_hours',
            'company_name', 'company_address', 'company_email', 'company_gcn',
            'dmca_enabled', 'dmca_badge_url', 'dmca_href',
            'bct_enabled', 'bct_badge_url', 'bct_href',
            'social_links', 'policy_links', 'payment_methods', 'shipping_partners',
            'copyright_year', 'copyright_text'
        ];

        foreach ($data as $key => $value) {
            if (!in_array($key, $allowedKeys)) continue;

            // Xử lý chuyển đổi array sang JSON string
            if (is_array($value)) {
                $serialized = json_encode($value, JSON_UNESCAPED_UNICODE);
            } else {
                $serialized = (string)$value;
            }

            DB::execute("
                INSERT INTO footer_settings (setting_key, setting_value) 
                VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = ?
            ", [$key, $serialized, $serialized]);
        }

        // Xóa file cache cũ để buộc load lại vào lần truy cập sau
        if (file_exists(self::$cacheFile)) {
            unlink(self::$cacheFile);
        }
        
        // Đồng thời rebuild lại cache ngay lập tức
        self::getSettings();
    }

    /**
     * Đăng ký email nhận bản tin khuyến mãi
     */
    public static function addNewsletter(string $email): bool {
        $email = trim(filter_var($email, FILTER_VALIDATE_EMAIL));
        if (!$email) {
            throw new Exception("Định dạng email không hợp lệ!");
        }

        // Kiểm tra trùng lặp
        $exists = DB::queryOne("SELECT id FROM newsletters WHERE email = ?", [$email]);
        if ($exists) {
            throw new Exception("Email này đã đăng ký trước đó!");
        }

        return DB::insert("INSERT INTO newsletters (email) VALUES (?)", [$email]) > 0;
    }

    /**
     * Lấy toàn bộ danh sách đăng ký nhận tin
     */
    public static function getNewsletters(): array {
        return DB::query("SELECT * FROM newsletters ORDER BY created_at DESC");
    }

    /**
     * Xóa một email khỏi danh sách
     */
    public static function deleteNewsletter(int $id): bool {
        return DB::execute("DELETE FROM newsletters WHERE id = ?", [$id]) > 0;
    }
}
