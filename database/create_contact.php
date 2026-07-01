<?php
// ============================================================
// database/create_contact.php — Setup bảng contact_submissions
// Chạy 1 lần tại: http://localhost/v_tech_store/database/create_contact.php
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';

$errors = [];
$success = [];

// 1. Tạo bảng contact_submissions
try {
    DB::execute("
        CREATE TABLE IF NOT EXISTS `contact_submissions` (
            `id`              INT           NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `full_name`       VARCHAR(255)  NOT NULL,
            `email`           VARCHAR(255)  DEFAULT NULL,
            `phone`           VARCHAR(20)   DEFAULT NULL,
            `subject`         VARCHAR(255)  DEFAULT NULL,
            `message`         TEXT          NOT NULL,
            `attachment_path` VARCHAR(500)  DEFAULT NULL,
            `status`          TINYINT(1)    NOT NULL DEFAULT 0 COMMENT '0=Mới,1=Đang xử lý,2=Đã xong',
            `admin_reply`     TEXT          DEFAULT NULL,
            `replied_at`      DATETIME      DEFAULT NULL,
            `replied_by`      VARCHAR(100)  DEFAULT NULL,
            `ip_address`      VARCHAR(45)   DEFAULT NULL,
            `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", []);
    $success[] = '✅ Bảng <code>contact_submissions</code> đã được tạo (hoặc đã tồn tại).';
} catch (Exception $e) {
    $errors[] = '❌ Lỗi tạo bảng: ' . $e->getMessage();
}

// 2. Tạo thư mục upload
$uploadDir = __DIR__ . '/../public/uploads/contact/';
if (!is_dir($uploadDir)) {
    if (mkdir($uploadDir, 0755, true)) {
        $success[] = '✅ Thư mục <code>public/uploads/contact/</code> đã được tạo.';
    } else {
        $errors[] = '❌ Không thể tạo thư mục upload. Hãy tạo thủ công: <code>public/uploads/contact/</code>';
    }
} else {
    $success[] = '✅ Thư mục <code>public/uploads/contact/</code> đã tồn tại.';
}

// 3. Tạo file .htaccess bảo vệ thư mục upload (chỉ cho phép ảnh)
$htaccess = $uploadDir . '.htaccess';
if (!file_exists($htaccess)) {
    file_put_contents($htaccess, "Options -Indexes\n<FilesMatch \"\\.(php|php3|php4|php5|phtml|pl|py|jsp|asp|sh|cgi)$\">\n    Deny from all\n</FilesMatch>\n");
    $success[] = '✅ File <code>.htaccess</code> bảo vệ thư mục upload đã tạo.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <title>Setup Contact DB | V-Tech</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f1f5f9; padding:40px; max-width:700px; margin:0 auto; }
        h1 { color:#1e293b; }
        .card { background:#fff; border-radius:12px; padding:24px; box-shadow:0 2px 12px rgba(0,0,0,.08); margin-bottom:20px; }
        .success { color:#15803d; background:#dcfce7; border:1px solid #bbf7d0; padding:10px 16px; border-radius:8px; margin:6px 0; }
        .error { color:#b91c1c; background:#fee2e2; border:1px solid #fecaca; padding:10px 16px; border-radius:8px; margin:6px 0; }
        .btn { display:inline-block; background:#dc2626; color:#fff; padding:10px 24px; border-radius:8px; text-decoration:none; font-weight:700; margin-top:16px; }
    </style>
</head>
<body>
<h1>⚙️ Setup Trang Liên hệ</h1>
<div class="card">
    <?php foreach ($success as $s): ?>
    <div class="success"><?= $s ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $err): ?>
    <div class="error"><?= $err ?></div>
    <?php endforeach; ?>
    <?php if (empty($errors)): ?>
    <p style="margin-top:20px;color:#374151;">🎉 Setup hoàn tất! Bạn có thể xóa file này sau khi chạy.</p>
    <a href="../public/contact.php" class="btn">→ Xem trang Liên hệ</a>
    <a href="../public/admin/contacts.php" class="btn" style="background:#1e293b;margin-left:8px;">→ Admin: Quản lý Liên hệ</a>
    <?php endif; ?>
</div>
</body>
</html>
