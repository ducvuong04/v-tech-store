<?php
// ============================================================
// order-detail.php - Chi tiết đơn hàng
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Order.php';

requireLogin();

$orderNumber = get('number');
if (!$orderNumber) {
    setFlash('error', 'Không tìm thấy mã đơn hàng.');
    redirect('profile.php#orders');
}

$order = Order::getByNumber($orderNumber);
if (!$order) {
    setFlash('error', 'Đơn hàng không tồn tại.');
    redirect('profile.php#orders');
}

// Kiểm tra quyền sở hữu
$user = currentUser();
if ($order['user_id'] !== $user['id']) {
    setFlash('error', 'Bạn không có quyền xem đơn hàng này.');
    redirect('profile.php#orders');
}

$pageTitle = 'Chi tiết đơn hàng #' . $order['order_number'] . ' | V-Tech';
require_once __DIR__ . '/includes/header.php';

$statusBadge = Order::statusBadge($order['status']);
?>

<main class="max-w-4xl mx-auto px-6 py-12 animate-[fadeIn_0.3s_ease]">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-on-surface-variant mb-6">
        <a href="<?= SITE_URL ?>/profile.php" class="hover:text-primary transition-colors">Tài khoản của tôi</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <a href="<?= SITE_URL ?>/profile.php#orders" class="hover:text-primary transition-colors">Lịch sử đơn hàng</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-bold">Đơn hàng #<?= e($order['order_number']) ?></span>
    </nav>

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-surface-container-high pb-6 mb-8">
        <div>
            <h1 class="text-3xl font-black font-headline text-primary mb-2">Chi tiết đơn hàng</h1>
            <p class="text-sm text-on-surface-variant">
                Ngày đặt: <span class="font-bold text-on-surface"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="invoice.php?number=<?= e($order['order_number']) ?>" target="_blank" class="px-4 py-1.5 rounded-full text-xs font-black bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[16px]">print</span> Tải hóa đơn
            </a>
            <span class="text-sm font-bold text-on-surface-variant ml-2">Trạng thái:</span>
            <span class="px-4 py-1.5 rounded-full text-xs font-black bg-<?= $statusBadge['color'] ?>-100 text-<?= $statusBadge['color'] ?>-700 shadow-sm">
                <?= $statusBadge['label'] ?>
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Left: Order Items & Notes (2/3 width on md+) -->
        <div class="md:col-span-2 space-y-6">
            <!-- Product List Card -->
            <div class="bg-white rounded-3xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
                <h3 class="font-headline font-black text-lg text-primary border-b border-surface-container-high pb-3 mb-4">Sản phẩm đã mua</h3>
                <div class="space-y-4 divide-y divide-surface-container-high">
                    <?php foreach ($order['items'] as $index => $item): ?>
                    <div class="flex gap-4 <?= $index > 0 ? 'pt-4' : '' ?>">
                        <div class="w-20 h-20 bg-surface-container-low rounded-xl p-1.5 border border-outline-variant/30 flex-shrink-0">
                            <img src="<?= e($item['thumbnail']) ?>" alt="<?= e($item['name']) ?>" class="w-full h-full object-contain"/>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-primary text-sm line-clamp-2 leading-tight"><?= e($item['name']) ?></h4>
                            <?php if ($item['color'] || $item['storage']): ?>
                            <p class="text-xs text-on-surface-variant mt-1.5 flex items-center gap-2">
                                <?php if ($item['color']): ?>
                                <span class="bg-surface-container-low px-2 py-0.5 rounded-md">Màu: <?= e($item['color']) ?></span>
                                <?php endif; ?>
                                <?php if ($item['storage']): ?>
                                <span class="bg-surface-container-low px-2 py-0.5 rounded-md">Dung lượng: <?= e($item['storage']) ?></span>
                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                            <div class="flex justify-between items-center mt-3">
                                <p class="text-xs text-on-surface-variant">Số lượng: <span class="font-bold text-on-surface"><?= $item['quantity'] ?></span></p>
                                <p class="text-sm font-bold text-primary"><?= formatPrice($item['price']) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Notes Card -->
            <?php if (!empty($order['notes'])): ?>
            <div class="bg-white rounded-3xl p-6 border border-outline-variant/30 shadow-sm">
                <h3 class="font-headline font-black text-lg text-primary border-b border-surface-container-high pb-3 mb-3">Ghi chú từ khách hàng</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed"><?= nl2br(e($order['notes'])) ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right: Address & Payment Info (1/3 width) -->
        <div class="space-y-6">
            <!-- Consignee Info Card -->
            <div class="bg-white rounded-3xl p-6 border border-outline-variant/30 shadow-sm">
                <h3 class="font-headline font-black text-lg text-primary border-b border-surface-container-high pb-3 mb-4 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-secondary text-[22px]">local_shipping</span>
                    Thông tin giao hàng
                </h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Người nhận</p>
                        <p class="font-bold text-primary"><?= e($order['full_name']) ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Số điện thoại</p>
                        <p class="font-bold text-primary"><?= e($order['phone']) ?></p>
                    </div>
                    <?php if (!empty($order['email'])): ?>
                    <div>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Email</p>
                        <p class="font-bold text-primary"><?= e($order['email']) ?></p>
                    </div>
                    <?php endif; ?>
                    <div>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Địa chỉ nhận hàng</p>
                        <p class="font-medium text-on-surface leading-relaxed">
                            <?= e($order['address']) ?>, <?= e($order['district']) ?>, <?= e($order['province']) ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Hình thức giao hàng</p>
                        <p class="font-bold text-secondary flex items-center gap-1 mt-0.5">
                            <span class="material-symbols-outlined text-[18px]">bolt</span>
                            <?= $order['shipping_method'] === 'express' ? 'Giao hàng hỏa tốc 2H' : 'Giao hàng tiêu chuẩn' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Payment Info Card -->
            <div class="bg-white rounded-3xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
                <h3 class="font-headline font-black text-lg text-primary border-b border-surface-container-high pb-3 mb-1.5 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-secondary text-[22px]">payments</span>
                    Thanh toán
                </h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Tạm tính</span>
                        <span class="font-bold text-primary"><?= formatPrice($order['subtotal']) ?></span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Phí vận chuyển</span>
                        <span class="font-bold text-green-600"><?= $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'Miễn phí' ?></span>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                    <div class="flex justify-between text-green-600 font-medium">
                        <span>Giảm giá <?= $order['coupon_code'] ? '('.e($order['coupon_code']).')' : '' ?></span>
                        <span class="font-bold">-<?= formatPrice($order['discount']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="border-t border-surface-container-high pt-3 flex justify-between items-end">
                        <span class="font-bold text-primary">Tổng cộng</span>
                        <span class="font-black text-error text-xl"><?= formatPrice($order['total']) ?></span>
                    </div>
                </div>

                <div class="border-t border-surface-container-high pt-4 space-y-2 text-sm">
                    <p class="text-on-surface-variant">
                        Phương thức: 
                        <span class="font-bold text-primary">
                            <?php 
                                if ($order['payment_method'] === 'cod') echo 'Thanh toán khi nhận hàng (COD)';
                                elseif ($order['payment_method'] === 'bank') echo 'Chuyển khoản';
                                elseif ($order['payment_method'] === 'vnpay') echo 'Thanh toán qua VNPAY';
                                else echo 'Khác';
                            ?>
                        </span>
                    </p>
                    <p class="text-on-surface-variant">
                        Trạng thái: 
                        <?php if ($order['payment_method'] === 'vnpay' || $order['payment_method'] === 'bank'): ?>
                            <?php if ($order['payment_status'] === 'paid'): ?>
                                <span class="font-bold text-green-600 inline-flex items-center gap-0.5"><span class="material-symbols-outlined text-[16px] mt-0.5">check_circle</span> Đã thanh toán</span>
                            <?php elseif ($order['payment_status'] === 'failed'): ?>
                                <span class="font-bold text-red-600 inline-flex items-center gap-0.5"><span class="material-symbols-outlined text-[16px] mt-0.5">cancel</span> Thất bại</span>
                            <?php else: ?>
                                <span class="font-bold text-amber-600 inline-flex items-center gap-0.5"><span class="material-symbols-outlined text-[16px] mt-0.5">pending</span> Chờ thanh toán</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="font-bold text-secondary">
                                <?= $order['status'] === 'delivered' ? 'Đã thu tiền' : 'Chờ thu tiền khi giao hàng' ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Action Button for repayment -->
                <?php if ($order['payment_method'] === 'vnpay' && $order['payment_status'] === 'failed'): ?>
                    <a href="<?= SITE_URL ?>/vnpay_create.php?order_number=<?= urlencode($order['order_number']) ?>" class="block w-full text-center py-3 bg-red-600 text-white rounded-full font-bold text-sm hover:bg-red-700 transition-all shadow-md mt-4">
                        Thanh toán lại qua VNPAY
                    </a>
                <?php elseif ($order['payment_method'] === 'bank' && $order['payment_status'] === 'pending'): ?>
                    <a href="<?= SITE_URL ?>/order-success.php?number=<?= urlencode($order['order_number']) ?>" class="block w-full text-center py-3 bg-blue-600 text-white rounded-full font-bold text-sm hover:bg-blue-700 transition-all shadow-md mt-4">
                        Xem mã QR thanh toán
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="mt-8 flex justify-center border-t border-surface-container-high pt-6">
        <a href="<?= SITE_URL ?>/profile.php#orders" class="border-2 border-primary text-primary px-8 py-3 rounded-full font-bold hover:bg-surface transition-all flex items-center gap-2 text-sm">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Quay lại lịch sử đơn hàng
        </a>
    </div>
</main>

<style>
@keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
