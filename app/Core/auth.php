<?php
// ============================================================
// includes/auth.php — Authentication & Session Helpers
// ============================================================

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/**
 * Kiểm tra người dùng đã đăng nhập chưa
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Kiểm tra người dùng có phải admin không
 */
function isAdmin(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

/**
 * Kiểm tra người dùng có phải nhân viên không
 */
function isStaff(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'staff';
}

/**
 * Kiểm tra người dùng có phải editor không
 */
function isEditor(): bool {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'editor';
}

/**
 * Lấy thông tin user hiện tại từ session
 * Nếu session chưa có avatar (đăng nhập cũ), tự đồng bộ từ DB một lần
 */
function currentUser(): ?array {
    if (!isLoggedIn()) return null;

    // Đồng bộ avatar từ DB nếu session chưa có key này
    // (xảy ra với user đăng nhập trước khi có tính năng avatar)
    if (!array_key_exists('user_avatar', $_SESSION)) {
        $row = DB::queryOne('SELECT avatar FROM users WHERE id = ?', [$_SESSION['user_id']]);
        $_SESSION['user_avatar'] = $row['avatar'] ?? null;
    }

    return [
        'id'         => $_SESSION['user_id'],
        'name'       => $_SESSION['user_name'] ?? '',
        'email'      => $_SESSION['user_email'] ?? '',
        'role'       => $_SESSION['user_role'] ?? 'customer',
        'first_name' => $_SESSION['user_first_name'] ?? '',
        'last_name'  => $_SESSION['user_last_name'] ?? '',
        'avatar'     => $_SESSION['user_avatar'],
    ];
}

/**
 * Yêu cầu đăng nhập — redirect về login nếu chưa login
 */
function requireLogin(string $next = ''): void {
    if (!isLoggedIn()) {
        $returnUrl = $next ?: $_SERVER['REQUEST_URI'];
        redirect(SITE_URL . '/login.php?next=' . urlencode($returnUrl));
    }
}

/**
 * Kiểm tra quyền truy cập module cụ thể (RBAC)
 */
function hasPermission(string $module): bool {
    if (!isLoggedIn()) return false;
    // Admin luôn có toàn quyền
    if (isAdmin()) return true;
    
    // Nếu là staff, kiểm tra xem có quyền module đó không
    $permissions = $_SESSION['user_permissions'] ?? [];
    return in_array($module, $permissions);
}

/**
 * Yêu cầu quyền truy cập module cụ thể
 */
function requirePermission(string $module): void {
    if (!hasPermission($module)) {
        setFlash('error', 'Bạn không có quyền truy cập vào chức năng này!');
        redirect(SITE_URL . '/admin/index.php');
        exit;
    }
}

/**
 * Yêu cầu quyền admin hoặc staff — redirect về trang chủ nếu không có quyền
 * (Hàm này vẫn giữ lại để tương thích ngược nếu cần, nhưng nên thay bằng requirePermission)
 */
function requireAdmin(): void {
    if (!isAdmin() && !isStaff()) {
        setFlash('error', 'Bạn không có quyền truy cập trang này.');
        redirect(SITE_URL . '/index.php');
    }
}

/**
 * Yêu cầu quyền admin, staff hoặc editor
 */
function requireEditor(): void {
    if (!isAdmin() && !isStaff() && !isEditor()) {
        setFlash('error', 'Bạn không có quyền truy cập trang quản trị tin tức.');
        redirect(SITE_URL . '/index.php');
    }
}

/**
 * Đăng nhập: lưu thông tin vào session
 */
function loginSession(array $user): void {
    $_SESSION['user_id']         = $user['id'];
    $_SESSION['user_email']      = $user['email'];
    $_SESSION['user_role']       = $user['role'];
    $_SESSION['user_first_name'] = $user['first_name'];
    $_SESSION['user_last_name']  = $user['last_name'];
    $_SESSION['user_name']       = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['user_avatar']     = $user['avatar'] ?? null;
    
    // Tải quyền từ bảng user_permissions nếu là Staff
    $_SESSION['user_permissions'] = [];
    if (class_exists('DB') && $user['role'] !== 'admin') {
        $perms = DB::query("SELECT module FROM user_permissions WHERE user_id = ?", [$user['id']]);
        foreach ($perms as $p) {
            $_SESSION['user_permissions'][] = $p['module'];
        }
    }

    // Regenerate session ID để bảo mật
    session_regenerate_id(true);
}

/**
 * Đăng xuất: xóa session
 */
function logoutSession(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * CSRF Token - tạo hoặc lấy token
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Kiểm tra CSRF token
 */
function verifyCsrf(string $token): bool {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
