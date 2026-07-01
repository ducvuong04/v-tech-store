<?php
require_once __DIR__ . '/../../../app/Core/config.php';
require_once __DIR__ . '/../../../app/Core/db.php';
require_once __DIR__ . '/../../../app/Core/auth.php';
require_once __DIR__ . '/../../../app/Models/Slide.php';
require_once __DIR__ . '/../../../app/Models/Banner.php';

requireLogin('admin/index.php');
requirePermission('interface');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

if ($data['action'] === 'sort') {
    $type = $data['type']; // 'slide' or 'banner'
    $order = $data['order']; // array of {id, sort_order}
    
    try {
        if ($type === 'slide') {
            foreach ($order as $item) {
                Slide::updateSortOrder($item['id'], $item['sort_order']);
            }
        } elseif ($type === 'banner') {
            foreach ($order as $item) {
                Banner::updateSortOrder($item['id'], $item['sort_order']);
            }
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
