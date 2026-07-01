<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/User.php';

header('Content-Type: application/json');

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method không hợp lệ.']);
    exit;
}

if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Không tìm thấy file tải lên hoặc file bị lỗi.']);
    exit;
}

$file = $_FILES['avatar'];
$maxSize = 5 * 1024 * 1024; // 5MB
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => 'Dung lượng file không được vượt quá 5MB.']);
    exit;
}

if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP.']);
    exit;
}

// Lấy phần mở rộng rộng của file
$pathInfo = pathinfo($file['name']);
$extension = strtolower($pathInfo['extension'] ?? 'jpg');
if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
    $extension = 'jpg';
}

$uploadDir = __DIR__ . '/../uploads/avatars/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Lấy thông tin avatar cũ để xóa nếu có
$oldUser = DB::queryOne("SELECT avatar FROM users WHERE id = ?", [$userId]);
$oldAvatar = $oldUser['avatar'] ?? null;

$newFileName = 'avatar_' . $userId . '_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
$destPath = $uploadDir . $newFileName;
$relativePath = 'uploads/avatars/' . $newFileName;

if (move_uploaded_file($file['tmp_name'], $destPath)) {
    // Cập nhật Database
    DB::execute("UPDATE users SET avatar = ? WHERE id = ?", [$relativePath, $userId]);
    
    // Cập nhật Session
    $_SESSION['user_avatar'] = $relativePath;
    
    // Xóa file avatar cũ nếu tồn tại và khác mặc định
    if ($oldAvatar && file_exists(__DIR__ . '/../' . $oldAvatar)) {
        @unlink(__DIR__ . '/../' . $oldAvatar);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Cập nhật ảnh đại diện thành công.',
        'avatar_url' => SITE_URL . '/' . $relativePath
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi khi lưu file tải lên.']);
}
