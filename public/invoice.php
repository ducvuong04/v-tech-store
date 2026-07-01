<?php
// public/invoice.php
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Models/Order.php';

requireLogin('login.php');

$number = get('number');
$order = Order::getByNumber($number);

if (!$order) {
    die("Không tìm thấy đơn hàng.");
}

$user = currentUser();
// Đảm bảo user chỉ xem được hóa đơn của mình
if ($order['user_id'] && $user['id'] !== $order['user_id']) {
    die("Bạn không có quyền xem hóa đơn này.");
}

$items = $order['items'];

// Lấy Footer Settings để hiển thị thông tin cửa hàng
require_once __DIR__ . '/../app/Models/Footer.php';
$footerSettings = Footer::getSettings();

$storeName = $footerSettings['brand_name'] ?? "V-TECH STORE";
$storeAddress = $footerSettings['company_address'] ?? "61 Nguyễn Trãi, Dĩ An, Bình Dương";
$storePhone = $footerSettings['hotline'] ?? "1900 1234 56";
$storeEmail = $footerSettings['company_email'] ?? "contact@vtech.vn";
$website = "www.vtech.vn";

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn #<?= e($order['order_number']) ?> - <?= $storeName ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        .invoice-box {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }
        @media print {
            body { background-color: #fff; }
            .invoice-box { box-shadow: none; margin: 0; padding: 20px; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="text-slate-800">

    <div class="no-print text-center pt-8 pb-4">
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold shadow-sm hover:bg-blue-700 transition">
            <span class="material-symbols-outlined align-middle mr-1" style="font-size: 18px;">print</span>
            In Hóa Đơn / Lưu PDF (Ctrl + P)
        </button>
        <button onclick="window.close()" class="bg-slate-200 text-slate-700 px-6 py-2 rounded-lg font-bold shadow-sm hover:bg-slate-300 transition ml-2">
            Đóng
        </button>
    </div>

    <div class="invoice-box border border-slate-200 rounded-xl relative overflow-hidden">
        <!-- Watermark -->
        <?php if($order['payment_status'] === 'paid'): ?>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-10 pointer-events-none rotate-[-30deg]">
            <div class="text-green-600 font-black text-8xl border-8 border-green-600 p-4 rounded-xl uppercase">ĐÃ THANH TOÁN</div>
        </div>
        <?php endif; ?>

        <!-- Header -->
        <div class="flex justify-between items-start mb-10 pb-8 border-b border-slate-200 relative z-10">
            <div>
                <h1 class="text-4xl font-black text-red-600 tracking-tight mb-2"><?= $storeName ?></h1>
                <p class="text-sm text-slate-500 mb-1">Địa chỉ: <?= e($storeAddress) ?></p>
                <p class="text-sm text-slate-500 mb-1">Điện thoại: <?= e($storePhone) ?></p>
                <p class="text-sm text-slate-500">Email: <?= e($storeEmail) ?> | <?= $website ?></p>
            </div>
            <div class="text-right">
                <h2 class="text-3xl font-bold text-slate-300 uppercase tracking-widest mb-2">Hóa Đơn</h2>
                <p class="text-lg font-bold">Số: #<?= e($order['order_number']) ?></p>
                <p class="text-sm text-slate-500 mt-1">Ngày đặt: <?= date('d/m/Y', strtotime($order['created_at'])) ?></p>
                <p class="text-sm text-slate-500 mt-1">Ngày in: <?= date('d/m/Y H:i') ?></p>
            </div>
        </div>

        <!-- Customer & Shipping Info -->
        <div class="grid grid-cols-2 gap-8 mb-10 relative z-10">
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Thông tin khách hàng</h3>
                <p class="font-bold text-slate-800 text-lg mb-1"><?= e($order['full_name']) ?></p>
                <p class="text-slate-600 mb-1">SĐT: <?= e($order['phone']) ?></p>
                <?php if($order['email']): ?><p class="text-slate-600 mb-1">Email: <?= e($order['email']) ?></p><?php endif; ?>
            </div>
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Thông tin giao hàng</h3>
                <p class="text-slate-600 mb-1"><?= e($order['address']) ?></p>
                <p class="text-slate-600 mb-1"><?= e($order['district']) ?>, <?= e($order['province']) ?></p>
                <p class="text-slate-600 mt-2"><span class="font-bold">Ghi chú:</span> <?= e($order['notes'] ?: 'Không có') ?></p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full text-left mb-8 relative z-10">
            <thead>
                <tr class="border-b-2 border-slate-800 text-slate-800">
                    <th class="py-3 font-bold">Sản phẩm</th>
                    <th class="py-3 font-bold text-center">SL</th>
                    <th class="py-3 font-bold text-right">Đơn giá</th>
                    <th class="py-3 font-bold text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php foreach($items as $item): ?>
                <tr>
                    <td class="py-4">
                        <p class="font-bold text-slate-800"><?= e($item['name']) ?></p>
                        <?php 
                            $opts = [];
                            if($item['color']) $opts[] = $item['color'];
                            if($item['storage']) $opts[] = $item['storage'];
                        ?>
                        <?php if(!empty($opts)): ?>
                        <p class="text-xs text-slate-500 mt-1"><?= e(implode(' - ', $opts)) ?></p>
                        <?php endif; ?>
                    </td>
                    <td class="py-4 text-center"><?= $item['quantity'] ?></td>
                    <td class="py-4 text-right"><?= formatPrice($item['price']) ?></td>
                    <td class="py-4 text-right font-bold text-slate-800"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="flex justify-end border-t-2 border-slate-800 pt-6 relative z-10">
            <div class="w-1/2">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-slate-600">Tạm tính:</span>
                    <span class="font-medium"><?= formatPrice($order['subtotal']) ?></span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-slate-600">Phí vận chuyển:</span>
                    <span class="font-medium"><?= formatPrice($order['shipping_fee']) ?></span>
                </div>
                <?php if($order['discount'] > 0): ?>
                <div class="flex justify-between items-center mb-2 text-green-600">
                    <span>Giảm giá (Coupon):</span>
                    <span class="font-medium">-<?= formatPrice($order['discount']) ?></span>
                </div>
                <?php endif; ?>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-200">
                    <span class="text-lg font-bold text-slate-800">Tổng cộng:</span>
                    <span class="text-2xl font-black text-red-600"><?= formatPrice($order['total']) ?></span>
                </div>
            </div>
        </div>

        <div class="mt-16 text-center text-sm text-slate-500 relative z-10">
            <p class="font-bold text-slate-800 mb-1">Cảm ơn bạn đã mua sắm tại <?= e($storeName) ?>!</p>
            <p>Mọi thắc mắc xin vui lòng liên hệ <?= e($storePhone) ?> hoặc truy cập <?= $website ?></p>
        </div>
    </div>

</body>
</html>
