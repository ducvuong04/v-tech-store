<?php
// export_stats.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';

if (!isAdmin() && !isStaff()) {
    die('Unauthorized');
}

$range = $_GET['range'] ?? '30d';

if ($range === '7d') {
    $currStart = date('Y-m-d 00:00:00', strtotime('-6 days'));
    $currEnd = date('Y-m-d 23:59:59');
    $label = "7 Ngay";
} elseif ($range === '3m') {
    $currStart = date('Y-m-d 00:00:00', strtotime('-89 days'));
    $currEnd = date('Y-m-d 23:59:59');
    $label = "3 Thang";
} elseif ($range === '1y') {
    $currStart = date('Y-m-01 00:00:00', strtotime('-11 months'));
    $currEnd = date('Y-m-t 23:59:59');
    $label = "1 Nam";
} else {
    $currStart = date('Y-m-d 00:00:00', strtotime('-29 days'));
    $currEnd = date('Y-m-d 23:59:59');
    $label = "30 Ngay";
}

$orders = DB::query(
    "SELECT o.*, u.first_name, u.last_name 
     FROM orders o 
     LEFT JOIN users u ON o.user_id = u.id 
     WHERE o.created_at BETWEEN ? AND ?
     ORDER BY o.created_at DESC",
    [$currStart, $currEnd]
);

$filename = "thong_ke_don_hang_{$range}_" . date('Ymd_His') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: public');

// Bắt đầu ghi file CSV, thêm BOM để Excel hiển thị đúng tiếng Việt có dấu
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

// Tiêu đề thống kê
fputcsv($output, ['BÁO CÁO ĐƠN HÀNG V-TECH STORE']);
fputcsv($output, ['Khoảng thời gian:', $label, 'Từ:', $currStart, 'Đến:', $currEnd]);
fputcsv($output, ['Tổng số đơn hàng:', count($orders)]);
fputcsv($output, []); // Dòng trống

// Header cột
fputcsv($output, [
    'Mã Đơn Hàng', 
    'Khách Hàng', 
    'Số Điện Thoại',
    'Tổng Tiền (VNĐ)', 
    'Trạng Thái Đơn', 
    'Ngày Đặt', 
    'Phương Thức Thanh Toán', 
    'Trạng Thái Thanh Toán'
]);

foreach ($orders as $o) {
    $customerName = trim(($o['first_name'] ?? '') . ' ' . ($o['last_name'] ?? ''));
    if (empty($customerName)) {
        $customerName = $o['full_name'] ?? '';
    }
    
    // Tùy chỉnh hiển thị trạng thái cho dễ đọc
    $statusLabels = [
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'shipped' => 'Đang giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy'
    ];
    
    $paymentStatusLabels = [
        'pending' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'failed' => 'Thất bại',
        'refunded' => 'Đã hoàn tiền'
    ];

    fputcsv($output, [
        $o['order_number'],
        $customerName,
        $o['phone'],
        $o['total'],
        $statusLabels[$o['status']] ?? $o['status'],
        $o['created_at'],
        strtoupper($o['payment_method']),
        $paymentStatusLabels[$o['payment_status']] ?? $o['payment_status']
    ]);
}

fclose($output);
exit;
