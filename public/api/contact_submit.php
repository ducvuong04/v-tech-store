<?php
// ============================================================
// public/api/contact_submit.php — Xử lý form liên hệ (AJAX)
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';

header('Content-Type: application/json; charset=utf-8');

// Chỉ cho phép POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

// ── Validate ──────────────────────────────────────────────
$fullName = trim($_POST['full_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$subject  = trim($_POST['subject'] ?? '');
$message  = trim($_POST['message'] ?? '');

$errors = [];
if (strlen($fullName) < 2)  $errors[] = 'Vui lòng nhập họ tên (ít nhất 2 ký tự).';
if ($email && !isValidEmail($email)) $errors[] = 'Địa chỉ email không hợp lệ.';
if (strlen($message) < 10)  $errors[] = 'Nội dung cần ít nhất 10 ký tự.';
if (!$email && !$phone)     $errors[] = 'Vui lòng cung cấp email hoặc số điện thoại để chúng tôi liên lạc lại.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// ── Upload file đính kèm (tuỳ chọn) ──────────────────────
$attachmentPath = null;
if (!empty($_FILES['attachment']['name'])) {
    $file      = $_FILES['attachment'];
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $maxSize   = 5 * 1024 * 1024; // 5 MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi tải file lên.']);
        exit;
    }
    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'File quá lớn. Tối đa 5MB.']);
        exit;
    }

    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, $allowedMime)) {
        echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận file ảnh (JPG, PNG, WEBP, GIF).']);
        exit;
    }

    $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newName   = 'contact_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/contact/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        $attachmentPath = 'uploads/contact/' . $newName;
    } else {
        echo json_encode(['success' => false, 'message' => 'Không thể lưu file. Vui lòng thử lại.']);
        exit;
    }
}

// ── Lưu vào DB ────────────────────────────────────────────
try {
    DB::insert(
        "INSERT INTO contact_submissions 
         (full_name, email, phone, subject, message, attachment_path, ip_address) 
         VALUES (?, ?, ?, ?, ?, ?, ?)",
        [
            $fullName,
            $email ?: null,
            $phone ?: null,
            $subject ?: null,
            $message,
            $attachmentPath,
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]
    );

    echo json_encode([
        'success' => true,
        'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong vòng 24 giờ.',
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống. Vui lòng thử lại sau.']);
}
