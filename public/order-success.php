<?php
// ============================================================
// order-success.php - Thông báo đặt hàng thành công
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Order.php';

$orderNumber = get('number');
if (!$orderNumber) redirect('shop.php');

$order = Order::getByNumber($orderNumber);
if (!$order) {
    die('Mã đơn hàng không hợp lệ.');
}

// Nếu đơn hàng này của user, đảm bảo user hiện tại là chủ
$user = currentUser();
if ($order['user_id'] && (!$user || $user['id'] !== $order['user_id'])) {
    die('Bạn không có quyền xem đơn hàng này.');
}

$pageTitle = 'Đặt hàng thành công | V-Tech';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-3xl mx-auto px-6 py-20 text-center">
    <div class="bg-surface-container-low p-10 md:p-16 rounded-[3rem] shadow-sm border border-outline-variant/30 flex flex-col items-center">
        <!-- Icon Container -->
        <?php if ($order['payment_method'] === 'vnpay' && $order['payment_status'] === 'failed'): ?>
            <div class="relative mb-8">
                <div class="absolute inset-0 bg-red-400 blur-2xl opacity-20 rounded-full animate-pulse"></div>
                <div class="w-24 h-24 bg-red-100 text-red-600 rounded-full flex items-center justify-center relative z-10">
                    <span class="material-symbols-outlined text-6xl">cancel</span>
                </div>
            </div>
            <h1 class="text-4xl font-black font-headline text-red-600 mb-4">Thanh toán chưa hoàn tất!</h1>
            <p class="text-on-surface-variant text-lg">Giao dịch VNPay của bạn đã bị hủy hoặc xảy ra lỗi.</p>
        <?php elseif ($order['payment_method'] === 'bank' && $order['payment_status'] === 'pending'): ?>
            <div id="vietqr-block" class="w-full flex flex-col items-center mb-8 border-2 border-blue-500 rounded-3xl p-8 bg-blue-50/50">
                <h2 class="text-2xl font-black text-blue-800 mb-2">Thanh toán chuyển khoản</h2>
                <p class="text-blue-600 font-medium mb-6">Quét mã QR dưới đây bằng ứng dụng ngân hàng của bạn để thanh toán tự động.</p>
                
                <?php
                    $qrUrl = "https://img.vietqr.io/image/" . VIETQR_BANK_ID . "-" . VIETQR_ACCOUNT_NO . "-compact2.png?amount=" . $order['total'] . "&addInfo=" . VIETQR_MEMO_PREFIX . "%20" . $order['order_number'] . "&accountName=" . urlencode(VIETQR_ACCOUNT_NAME);
                ?>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-blue-100 mb-6">
                    <img src="<?= $qrUrl ?>" alt="VietQR" class="w-64 h-64 object-contain">
                </div>

                <div class="text-left bg-white p-4 rounded-xl border border-blue-100 w-full max-w-sm mb-6 space-y-2 text-sm">
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500">Ngân hàng:</span>
                        <span class="font-bold text-slate-800"><?= VIETQR_BANK_ID ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500">Số tài khoản:</span>
                        <span class="font-bold text-slate-800"><?= VIETQR_ACCOUNT_NO ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500">Tên tài khoản:</span>
                        <span class="font-bold text-slate-800"><?= VIETQR_ACCOUNT_NAME ?></span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500">Số tiền:</span>
                        <span class="font-bold text-error text-lg"><?= formatPrice($order['total']) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nội dung:</span>
                        <span class="font-bold text-blue-600 bg-blue-100 px-2 py-0.5 rounded"><?= VIETQR_MEMO_PREFIX ?> <?= $order['order_number'] ?></span>
                    </div>
                </div>

                <div class="flex items-center gap-2 text-amber-600 bg-amber-50 px-4 py-2 rounded-lg font-medium animate-pulse">
                    <span class="material-symbols-outlined">hourglass_empty</span>
                    Hệ thống đang chờ xác nhận thanh toán... Vui lòng không đóng trình duyệt.
                </div>
            </div>

            <div id="success-block" class="hidden flex-col items-center">
                <div class="relative mb-8">
                    <div class="absolute inset-0 bg-green-400 blur-2xl opacity-20 rounded-full animate-pulse"></div>
                    <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center relative z-10">
                        <span class="material-symbols-outlined text-6xl">check_circle</span>
                    </div>
                </div>
                <h1 class="text-4xl font-black font-headline text-primary mb-4">Cảm ơn bạn đã đặt hàng!</h1>
                <p class="text-on-surface-variant text-lg">Đơn hàng của bạn đã được thanh toán thành công và đang được xử lý.</p>
            </div>
        <?php else: ?>
            <div class="relative mb-8">
                <div class="absolute inset-0 bg-green-400 blur-2xl opacity-20 rounded-full animate-pulse"></div>
                <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center relative z-10">
                    <span class="material-symbols-outlined text-6xl">check_circle</span>
                </div>
            </div>
            <h1 class="text-4xl font-black font-headline text-primary mb-4">Cảm ơn bạn đã đặt hàng!</h1>
            <p class="text-on-surface-variant text-lg">
                <?= $order['payment_method'] === 'vnpay' ? 'Thanh toán VNPay của bạn đã thành công. Đơn hàng đang được xử lý.' : 'Đơn hàng của bạn đã được tiếp nhận và đang trong quá trình xử lý.' ?>
            </p>
        <?php endif; ?>
        
        <div class="mt-8 bg-white py-4 px-8 rounded-2xl border border-secondary/20 inline-block">
            <span class="text-sm text-on-surface-variant">Mã đơn hàng:</span>
            <span class="text-xl font-black text-secondary ml-2 tracking-widest"><?= e($order['order_number']) ?></span>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-4 w-full text-left">
            <div class="bg-surface p-5 rounded-2xl border border-outline-variant/20">
                <p class="text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Thông tin giao hàng</p>
                <p class="font-bold text-primary"><?= e($order['full_name']) ?></p>
                <p class="text-sm text-on-surface-variant"><?= e($order['phone']) ?></p>
                <p class="text-sm text-on-surface-variant mt-1"><?= e($order['address']) ?>, <?= e($order['district']) ?>, <?= e($order['province']) ?></p>
            </div>
            <div class="bg-surface p-5 rounded-2xl border border-outline-variant/20">
                <p class="text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Tổng thanh toán</p>
                <p class="font-black text-error text-2xl"><?= formatPrice($order['total']) ?></p>
                <p class="text-sm text-on-surface-variant mt-1">
                    Phương thức: 
                    <?php 
                        if ($order['payment_method'] === 'cod') echo 'Thanh toán khi nhận hàng';
                        elseif ($order['payment_method'] === 'bank') echo 'Chuyển khoản';
                        elseif ($order['payment_method'] === 'vnpay') echo 'Thanh toán qua VNPAY';
                        else echo 'Khác';
                    ?>
                </p>
                <?php if ($order['payment_method'] === 'vnpay' || $order['payment_method'] === 'bank'): ?>
                    <?php if ($order['payment_status'] === 'paid'): ?>
                        <p id="payment-status-text" class="text-sm font-bold text-green-600 mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">check_circle</span> Đã thanh toán</p>
                    <?php elseif ($order['payment_status'] === 'failed'): ?>
                        <p id="payment-status-text" class="text-sm font-bold text-red-600 mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">cancel</span> Thanh toán thất bại</p>
                    <?php else: ?>
                        <p id="payment-status-text" class="text-sm font-bold text-amber-600 mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">pending</span> Chờ thanh toán</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-sm font-bold text-secondary mt-1">Trạng thái: Chờ xử lý</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-12 flex flex-wrap justify-center gap-4">
            <?php if ($order['payment_method'] === 'vnpay' && $order['payment_status'] === 'failed'): ?>
                <a href="<?= SITE_URL ?>/vnpay_create.php?order_number=<?= urlencode($order['order_number']) ?>" class="bg-red-600 text-white px-8 py-4 rounded-full font-bold hover:bg-red-700 transition-all shadow-lg">
                    Thanh toán lại qua VNPAY
                </a>
            <?php else: ?>
                <a href="<?= SITE_URL ?>/shop.php" class="bg-primary text-white px-8 py-4 rounded-full font-bold hover:bg-primary-container transition-all">
                    Tiếp tục mua sắm
                </a>
            <?php endif; ?>
            <?php if (isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/profile.php#orders" class="border-2 border-primary text-primary px-8 py-4 rounded-full font-bold hover:bg-surface transition-all">
                Theo dõi đơn hàng
            </a>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    // Xóa session storage/local storage giỏ hàng nếu cần thiết
    if (typeof updateCartBadge === 'function') updateCartBadge(0);

    <?php if ($order['payment_method'] === 'bank' && $order['payment_status'] === 'pending'): ?>
    // AJAX Polling kiểm tra trạng thái thanh toán
    let checkInterval = setInterval(() => {
        fetch('api/check_payment_status.php?order_number=<?= $order['order_number'] ?>')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.payment_status === 'paid') {
                    clearInterval(checkInterval);
                    // Ẩn mã QR, hiện thông báo thành công
                    document.getElementById('vietqr-block').classList.add('hidden');
                    document.getElementById('success-block').classList.remove('hidden');
                    document.getElementById('success-block').classList.add('flex');
                    
                    // Cập nhật text trạng thái
                    const statusText = document.getElementById('payment-status-text');
                    if (statusText) {
                        statusText.className = 'text-sm font-bold text-green-600 mt-1 flex items-center gap-1';
                        statusText.innerHTML = '<span class="material-symbols-outlined text-[16px]">check_circle</span> Đã thanh toán';
                    }
                }
            })
            .catch(err => console.error('Lỗi check payment:', err));
    }, 3000); // 3 giây check 1 lần
    <?php endif; ?>
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
