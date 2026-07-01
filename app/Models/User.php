<?php
// ============================================================
// models/User.php — User Model
// ============================================================

require_once __DIR__ . '/../Core/db.php';
require_once __DIR__ . '/../Core/auth.php';

class User {

    /**
     * Đăng ký tài khoản mới
     * Trả về ['success' => bool, 'message' => string, 'user_id' => int]
     */
    public static function register(array $data): array {
        // Validate
        if (empty($data['email']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Email và mật khẩu không được để trống.'];
        }
        if (!isValidEmail($data['email'])) {
            return ['success' => false, 'message' => 'Email không hợp lệ.'];
        }
        if (strlen($data['password']) < 6) {
            return ['success' => false, 'message' => 'Mật khẩu phải có ít nhất 6 ký tự.'];
        }

        // Kiểm tra email tồn tại
        $existing = DB::queryOne('SELECT id FROM users WHERE email = ?', [$data['email']]);
        if ($existing) {
            return ['success' => false, 'message' => 'Email này đã được sử dụng.'];
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $userId = DB::insert(
            "INSERT INTO users (first_name, last_name, email, phone, password, gender, dob)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                trim($data['first_name'] ?? ''),
                trim($data['last_name'] ?? ''),
                trim($data['email']),
                trim($data['phone'] ?? ''),
                $hashedPassword,
                $data['gender'] ?? 'male',
                $data['dob'] ?? null,
            ]
        );

        return ['success' => true, 'message' => 'Đăng ký thành công!', 'user_id' => $userId];
    }

    /**
     * Đăng nhập
     * Trả về ['success' => bool, 'message' => string, 'user' => array|null]
     */
    public static function login(string $email, string $password): array {
        $user = DB::queryOne('SELECT * FROM users WHERE email = ?', [trim($email)]);

        if (!$user) {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng.'];
        }

        unset($user['password']); // Không lưu password vào session
        loginSession($user);

        return ['success' => true, 'message' => 'Đăng nhập thành công!', 'user' => $user];
    }

    /**
     * Lấy thông tin profile đầy đủ
     */
    public static function getProfile(int $userId): ?array {
        return DB::queryOne(
            'SELECT id, first_name, last_name, email, avatar, phone, gender, dob, role, created_at
             FROM users WHERE id = ?',
            [$userId]
        );
    }

    /**
     * Cập nhật profile
     */
    public static function updateProfile(int $userId, array $data): bool {
        $hasAvatar = array_key_exists('avatar', $data);
        if ($hasAvatar) {
            $rows = DB::execute(
                "UPDATE users SET first_name=?, last_name=?, phone=?, gender=?, dob=?, avatar=? WHERE id=?",
                [
                    trim($data['first_name']),
                    trim($data['last_name']),
                    trim($data['phone'] ?? ''),
                    $data['gender'] ?? 'male',
                    $data['dob'] ?? null,
                    $data['avatar'],
                    $userId,
                ]
            );
        } else {
            $rows = DB::execute(
                "UPDATE users SET first_name=?, last_name=?, phone=?, gender=?, dob=? WHERE id=?",
                [
                    trim($data['first_name']),
                    trim($data['last_name']),
                    trim($data['phone'] ?? ''),
                    $data['gender'] ?? 'male',
                    $data['dob'] ?? null,
                    $userId,
                ]
            );
        }
        // Cập nhật session name
        if ($rows > 0) {
            $_SESSION['user_first_name'] = trim($data['first_name']);
            $_SESSION['user_last_name']  = trim($data['last_name']);
            $_SESSION['user_name']       = trim($data['first_name'] . ' ' . $data['last_name']);
            if ($hasAvatar) {
                $_SESSION['user_avatar'] = $data['avatar'];
            }
        }
        return $rows > 0;
    }

    /**
     * Đổi mật khẩu
     */
    public static function changePassword(int $userId, string $oldPass, string $newPass): array {
        $user = DB::queryOne('SELECT password FROM users WHERE id = ?', [$userId]);
        if (!$user || !password_verify($oldPass, $user['password'])) {
            return ['success' => false, 'message' => 'Mật khẩu cũ không đúng.'];
        }
        DB::execute('UPDATE users SET password = ? WHERE id = ?', [
            password_hash($newPass, PASSWORD_BCRYPT), $userId
        ]);
        return ['success' => true, 'message' => 'Đổi mật khẩu thành công.'];
    }

    /**
     * Admin: Lấy danh sách users
     */
    public static function getAllAdmin(int $page = 1, string $q = '', string $roleFilter = ''): array {
        $whereClause = [];
        $params = [];

        if ($q) {
            $whereClause[] = '(email LIKE ? OR first_name LIKE ? OR last_name LIKE ?)';
            $like = '%' . $q . '%';
            $params = array_merge($params, [$like, $like, $like]);
        }

        if ($roleFilter && in_array($roleFilter, ['admin', 'staff', 'customer'])) {
            $whereClause[] = 'role = ?';
            $params[] = $roleFilter;
        }

        $where = !empty($whereClause) ? 'WHERE ' . implode(' AND ', $whereClause) : '';

        $cnt = DB::queryOne("SELECT COUNT(*) as t FROM users $where", $params);
        $pager = paginate((int)($cnt['t']??0), $page, 20);
        $users = DB::query(
            "SELECT id, first_name, last_name, email, avatar, phone, role, status, created_at FROM users $where
             ORDER BY id DESC LIMIT {$pager['perPage']} OFFSET {$pager['offset']}",
            $params
        );
        return ['users' => $users, 'pager' => $pager];
    }

    /**
     * Admin: Cập nhật role
     */
    public static function updateRole(int $userId, string $role): void {
        DB::execute("UPDATE users SET role = ? WHERE id = ?", [$role, $userId]);
    }

    /**
     * Admin: Xóa tài khoản
     */
    public static function delete(int $userId): bool {
        try {
            return DB::execute("DELETE FROM users WHERE id = ?", [$userId]) > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Admin: Cập nhật trạng thái
     */
    public static function updateStatus(int $userId, string $status): void {
        DB::execute("UPDATE users SET status = ? WHERE id = ?", [$status, $userId]);
    }
}

