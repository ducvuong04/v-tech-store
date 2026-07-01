<?php
// ============================================================
// cart.php — Giỏ hàng
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Cart.php';

$pageTitle = 'Giỏ Hàng | V-Tech';
require_once __DIR__ . '/includes/header.php';

$couponCode = $_SESSION['coupon_code'] ?? '';
?>

<main class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-black font-headline text-primary mb-8">Giỏ hàng của bạn</h1>

    <div id="cart-container" class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-10">
        <!-- JS sẽ render nội dung vào đây -->
        <div class="flex items-center justify-center h-64">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
        </div>
    </div>
</main>

<script>
// Logic render giỏ hàng bằng JS (Gọi API)
async function renderCartInfo() {
    try {
        const res = await fetch('<?= SITE_URL ?>/api/cart.php?action=get');
        const data = await res.json();

        const container = document.getElementById('cart-container');

        if (!data.items || data.items.length === 0) {
            container.innerHTML = `
                <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-3xl shadow-sm border border-outline-variant/30">
                    <span class="material-symbols-outlined text-8xl text-outline-variant mb-4">production_quantity_limits</span>
                    <h2 class="text-2xl font-bold text-primary mb-2">Giỏ hàng trống</h2>
                    <p class="text-on-surface-variant mb-8">Bạn chưa chọn sản phẩm nào để mua.</p>
                    <a href="<?= SITE_URL ?>/shop.php" class="bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-primary-container transition-all">
                        Tiếp tục mua sắm
                    </a>
                </div>
            `;
            if(typeof updateCartBadge==='function') updateCartBadge(0);
            return;
        }

        // Render Items List
        let itemsHtml = '<div class="space-y-4">';
        data.items.forEach(item => {
            const itemPriceFmt = formatCurrency(item.price);
            const variantInfo = [item.color, item.storage].filter(Boolean).join(' - ');
            itemsHtml += `
                <div class="bg-white p-5 rounded-2xl flex flex-col sm:flex-row items-center gap-6 shadow-sm relative group border border-outline-variant/30">
                    <button onclick="removeCartItem(${item.id})" class="absolute top-4 right-4 text-outline hover:text-error transition-colors">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                    <a href="<?= SITE_URL ?>/product.php?id=${item.product_id}" class="w-24 h-24 flex-shrink-0 bg-surface-container-low rounded-xl p-2">
                        <img src="${item.thumbnail}" alt="${item.name}" class="w-full h-full object-contain"/>
                    </a>
                    <div class="flex-1 w-full text-center sm:text-left">
                        <a href="<?= SITE_URL ?>/product.php?id=${item.product_id}" class="font-bold text-primary hover:text-secondary text-lg line-clamp-1">${item.name}</a>
                        ${variantInfo ? `<p class="text-xs text-on-surface-variant mt-1 font-medium bg-surface-container-low inline-block px-2 py-0.5 rounded">${variantInfo}</p>` : ''}
                        <div class="flex items-center justify-between mt-4 sm:pr-8">
                            <span class="font-black text-error">${itemPriceFmt}</span>
                            <div class="flex items-center bg-surface-container-low rounded-full px-2 py-1">
                                <button onclick="updateCartItem(${item.id}, ${item.quantity - 1})" class="w-8 h-8 flex justify-center items-center font-bold hover:text-primary transition-colors text-lg">−</button>
                                <span class="w-8 text-center text-sm font-bold">${item.quantity}</span>
                                <button onclick="updateCartItem(${item.id}, ${item.quantity + 1})" class="w-8 h-8 flex justify-center items-center font-bold hover:text-primary transition-colors text-lg">+</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        itemsHtml += '</div>';

        // Render Summary
        const hasCoupon = data.discount > 0;
        let summaryHtml = `
            <div class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/30 h-fit sticky top-24 shadow-sm">
                <h3 class="font-headline font-black text-xl text-primary mb-6">Tóm tắt đơn hàng</h3>
                
                <div class="space-y-4 text-sm mb-6">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Tạm tính (${data.count} sp)</span>
                        <span class="font-bold text-primary">${formatCurrency(data.subtotal)}</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Phí vận chuyển</span>
                        <span class="font-bold text-green-600">Miễn phí</span>
                    </div>
                    ${hasCoupon ? `
                    <div class="flex justify-between text-green-600 font-medium">
                        <span>Mã giảm giá</span>
                        <span class="font-bold">-${formatCurrency(data.discount)}</span>
                    </div>
                    ` : ''}
                </div>
                
                <div class="border-t border-surface-container-high py-6 mb-6">
                    <div class="flex justify-between items-end">
                        <span class="font-bold text-primary text-sm">Tổng cộng:</span>
                        <span class="font-black text-error text-3xl shrink-0">${formatCurrency(data.total)}</span>
                    </div>
                    <p class="text-[10px] text-right text-on-surface-variant mt-1">Đã bao gồm VAT</p>
                </div>

                <!-- Input Coupon -->
                <div class="mb-6 relative">
                    ${hasCoupon ? `
                        <div class="bg-green-50 text-green-700 border border-green-200 px-4 py-3 rounded-xl flex justify-between items-center text-sm font-medium">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">check_circle</span>
                                Đã áp dụng mã
                            </div>
                            <button onclick="removeCoupon()" class="text-green-800 hover:text-red-600 text-xs underline">Gỡ bỏ</button>
                        </div>
                    ` : `
                        <div class="flex gap-2">
                            <input id="coupon_input" type="text" placeholder="Nhập mã giảm giá..." 
                                   class="flex-1 bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary uppercase transition-all" />
                            <button onclick="handleCoupon()" class="bg-primary text-white px-5 rounded-xl font-bold text-sm hover:bg-primary-container transition-all whitespace-nowrap">Áp dụng</button>
                        </div>
                    `}
                </div>

                <a href="<?= SITE_URL ?>/checkout.php" class="block w-full text-center py-4 bg-gradient-to-r from-error to-red-700 text-white rounded-full font-bold text-lg hover:opacity-90 transition-all shadow-lg">
                    Tiến hành thanh toán
                </a>
                
                <div class="mt-6 flex items-center justify-center gap-2 text-xs text-on-surface-variant">
                    <span class="material-symbols-outlined text-sm">lock</span>
                    Thanh toán an toàn & Bảo mật 100%
                </div>
            </div>
        `;

        container.innerHTML = `
            <div class="relative">${itemsHtml}</div>
            <div>${summaryHtml}</div>
        `;
        
        if(typeof updateCartBadge==='function') updateCartBadge(data.count);
    } catch (e) {
        console.error(e);
        document.getElementById('cart-container').innerHTML = '<p class="text-error font-bold">Lỗi tải giỏ hàng, vui lòng tải lại trang.</p>';
    }
}

function handleCoupon() {
    const input = document.getElementById('coupon_input');
    if (input) applyCoupon(input.value);
}

// Khởi chạy khi load
document.addEventListener('DOMContentLoaded', renderCartInfo);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
