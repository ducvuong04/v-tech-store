<?php
require_once __DIR__ . '/../../../app/Core/config.php';
require_once __DIR__ . '/../../../app/Core/auth.php';

header('Content-Type: application/json');

if (!isAdmin() && !isStaff() && !isEditor()) {
    echo json_encode(['error' => ['message' => 'Unauthorized']]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload'])) {
    $file = $_FILES['upload'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => ['message' => 'Upload failed. Error code: ' . $file['error']]]);
        exit;
    }

    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedMimes)) {
        echo json_encode(['error' => ['message' => 'Invalid file type. Only JPG, PNG, GIF, WEBP are allowed.']]);
        exit;
    }

    $uploadDir = __DIR__ . '/../../assets/images/news/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $ext;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        $url = SITE_URL . '/assets/images/news/' . $filename;
        echo json_encode(['url' => $url]);
    } else {
        echo json_encode(['error' => ['message' => 'Failed to move uploaded file.']]);
    }
} else {
    echo json_encode(['error' => ['message' => 'No file uploaded.']]);
}
