<?php
// ============================================================
// includes/functions.php — Helper Functions
// ============================================================

require_once __DIR__ . '/config.php';

/**
 * Format giá tiền theo định dạng Việt Nam
 */
function formatPrice(float $price): string {
    return number_format($price, 0, ',', '.') . 'đ';
}

/**
 * Tính phần trăm giảm giá
 */
function discountPercent(float $original, float $sale): int {
    if ($original <= 0) return 0;
    return (int) round((($original - $sale) / $original) * 100);
}

/**
 * Tạo mã đơn hàng unique
 */
function generateOrderNumber(): string {
    return 'VT-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

/**
 * Làm sạch HTML để tránh XSS
 */
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect đến URL
 */
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

/**
 * Trả về JSON response và dừng script
 */
function jsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Tính thời gian còn lại cho flash sale (trả về mảng giây/phút/giờ/ngày)
 */
function flashSaleCountdown(): array {
    require_once __DIR__ . '/../Models/FlashSale.php';
    $active = FlashSale::getActiveCampaign();
    if ($active) {
        $end = strtotime($active['end_time']);
    } else {
        $upcoming = FlashSale::getUpcomingCampaign();
        if ($upcoming) {
            $end = strtotime($upcoming['start_time']);
        } else {
            return [
                'total'   => 0,
                'days'    => 0,
                'hours'   => 0,
                'minutes' => 0,
                'seconds' => 0,
                'status'  => 'ended'
            ];
        }
    }
    
    $now = time();
    $diff = max(0, $end - $now);
    return [
        'total'   => $diff,
        'days'    => (int) floor($diff / 86400),
        'hours'   => (int) floor(($diff % 86400) / 3600),
        'minutes' => (int) floor(($diff % 3600) / 60),
        'seconds' => (int) ($diff % 60),
        'status'  => $active ? 'active' : 'upcoming',
        'campaign_name' => $active ? $active['name'] : $upcoming['name'],
        'target_time' => date('Y-m-d H:i:s', $end)
    ];
}

/**
 * Lưu lịch sử hoạt động của người dùng (Staff/Admin)
 * @param string $action Hành động (vd: 'Tạo sản phẩm mới')
 * @param string|array $details Chi tiết (có thể truyền array, sẽ tự convert sang json)
 */
function logActivity(string $action, $details = null) {
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
        return false;
    }
    
    $userId = $_SESSION['user']['id'];
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    
    if (is_array($details) || is_object($details)) {
        $details = json_encode($details, JSON_UNESCAPED_UNICODE);
    }
    
    try {
        require_once __DIR__ . '/db.php';
        DB::execute(
            "INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)",
            [$userId, $action, $details, $ip]
        );
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Tạo pagination data
 */
function paginate(int $total, int $page, int $perPage = PRODUCTS_PER_PAGE): array {
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    return [
        'total'      => $total,
        'perPage'    => $perPage,
        'page'       => $page,
        'totalPages' => $totalPages,
        'offset'     => ($page - 1) * $perPage,
        'hasPrev'    => $page > 1,
        'hasNext'    => $page < $totalPages,
    ];
}

/**
 * Lấy URL hiện tại
 */
function currentUrl(): string {
    return (isset($_SERVER['HTTPS']) ? 'https' : 'http')
        . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Kiểm tra xem trang hiện tại có khớp pattern không (cho active nav)
 */
function isActivePage(string $page): bool {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page;
}

/**
 * Set flash message (1 lần dùng)
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Lấy và xóa flash message
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Lấy giá trị POST an toàn
 */
function post(string $key, mixed $default = ''): mixed {
    $val = $_POST[$key] ?? $default;
    return is_string($val) ? trim($val) : $val;
}

/**
 * Lấy giá trị GET an toàn
 */
function get(string $key, mixed $default = ''): mixed {
    $val = $_GET[$key] ?? $default;
    return is_string($val) ? trim($val) : $val;
}

/**
 * Validate email
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Decode JSON từ DB (trả về array, fallback nếu null)
 */
function decodeJson(?string $json, array $default = []): array {
    if (empty($json)) return $default;
    $decoded = json_decode($json, true);
    return is_array($decoded) ? $decoded : $default;
}
/**
 * Xử lý upload ảnh
 * @param array $file Biến $_FILES['key']
 * @param string $targetDir Thư mục lưu trữ tính từ root
 * @return string|null Trả về đường dẫn ảnh nếu thành công, ngược lại null
 */
function uploadImage(array $file, string $targetDir = 'assets/images/products/'): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // Kiểm tra kích thước (5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }

    // Kiểm tra loại file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return null;
    }

    // Tạo tên file unique
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('prod_', true) . '.' . $ext;
    $absTargetDir = __DIR__ . '/../../public/' . $targetDir;

    // Tạo thư mục nếu chưa có
    if (!is_dir($absTargetDir)) {
        mkdir($absTargetDir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $absTargetDir . $filename)) {
        return $targetDir . $filename;
    }

    return null;
}

/**
 * Lấy URL tuyệt đối của ảnh
 */
function getImageUrl(?string $path): string {
    if (empty($path)) return SITE_URL . '/assets/images/placeholder.jpg';
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
        return $path;
    }
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}
