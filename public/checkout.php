<?php
// ============================================================
// checkout.php - Thanh toán
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Cart.php';
require_once __DIR__ . '/../app/Models/Order.php';
require_once __DIR__ . '/../app/Models/UserAddress.php';

$cartCount = Cart::getCount();
if ($cartCount === 0) {
    setFlash('error', 'Giỏ hàng của bạn đang trống.');
    redirect('shop.php');
}

$user = currentUser();
$couponCode = $_SESSION['coupon_code'] ?? null;
$summary = Cart::getSummary($couponCode);
$errors = [];
$addresses = $user ? UserAddress::getByUser($user['id']) : [];

$myVouchers = [];
if ($user) {
    require_once __DIR__ . '/../app/Models/Coupon.php';
    $myVouchers = Coupon::getUserVouchers($user['id'])['active'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user) {
        $errors[] = 'Vui lòng đăng nhập để thanh toán.';
    } else {
        // Validate
        $shipping = [
            'full_name'       => post('full_name'),
            'phone'           => post('phone'),
            'email'           => post('email'),
            'address'         => post('address'),
            'province'        => post('province'),
            'district'        => post('district'),
            'shipping_method' => post('shipping_method', 'fast'),
        ];
        $paymentMethod = post('payment_method', 'cod');
        $notes = post('notes');

        if (empty($shipping['full_name']) || empty($shipping['phone']) || empty($shipping['address']) || empty($shipping['province']) || empty($shipping['district'])) {
            $errors[] = 'Vui lòng nhập đầy đủ thông tin giao hàng bắt buộc (*).';
        }

        if (empty($errors)) {
            // Tạo đơn
            $userId = $user['id'];
            $result = Order::create(
                $userId,
                $summary['items'],
                $shipping,
                $paymentMethod,
                $summary['subtotal'],
                $summary['discount'],
                $summary['shipping_fee'],
                $summary['total'],
                $couponCode,
                $notes
            );

            if ($result['success']) {
                Cart::clear();
                unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
                
                // Gửi Email xác nhận đơn hàng
                require_once __DIR__ . '/../app/Core/mail.php';
                $newOrder = Order::getByNumber($result['order_number']);
                if ($newOrder) {
                    sendOrderEmail($newOrder);
                }
                
                if ($paymentMethod === 'vnpay') {
                    redirect('vnpay_create.php?order_number=' . urlencode($result['order_number']));
                } elseif ($paymentMethod === 'bank') {
                    setFlash('success', 'Tạo đơn hàng thành công! Vui lòng thanh toán.');
                    redirect('order-success.php?number=' . urlencode($result['order_number']));
                } else {
                    setFlash('success', 'Đặt hàng thành công!');
                    redirect('order-success.php?number=' . urlencode($result['order_number']));
                }
            } else {
                $errors[] = $result['message'];
            }
        }
    }
}

$defaultAddress = null;
if (!empty($addresses)) {
    foreach ($addresses as $addr) {
        if ($addr['is_default']) {
            $defaultAddress = $addr;
            break;
        }
    }
}

$pageTitle = 'Thanh toán an toàn | V-Tech';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-6 py-12">
    <!-- Progress bar -->
    <div class="flex items-center justify-center mb-12">
        <div class="flex items-center">
            <div class="w-8 h-8 bg-error text-white rounded-full flex items-center justify-center font-bold text-sm z-10 shadow-lg">1</div>
            <div class="h-1 w-16 md:w-32 bg-error"></div>
        </div>
        <div class="flex items-center">
            <div class="w-8 h-8 bg-error text-white rounded-full flex items-center justify-center font-bold text-sm z-10 shadow-lg">2</div>
            <div class="h-1 w-16 md:w-32 bg-surface-container-highest"></div>
        </div>
        <div class="w-8 h-8 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center font-bold text-sm z-10">3</div>
    </div>
    <div class="flex justify-center gap-12 md:gap-28 text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-12">
        <span class="text-error">Giỏ hàng</span>
        <span class="text-error">Thanh toán</span>
        <span>Hoàn tất</span>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="mb-8 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">
        <?php foreach ($errors as $err) echo "<div>• " . e($err) . "</div>"; ?>
    </div>
    <?php endif; ?>

    <h1 class="text-3xl font-black font-headline text-primary mb-8 border-b-2 border-primary inline-block pb-2">Thanh toán an toàn</h1>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_420px] gap-10">
        <form method="POST" id="checkout-form" class="space-y-8">
            <!-- 1. Thông tin giao hàng -->
            <section class="bg-white p-8 rounded-3xl shadow-sm border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-surface-container-high">
                    <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1;">local_shipping</span>
                    <h2 class="text-xl font-black text-primary font-headline">Thông tin giao hàng</h2>
                </div>
                
                <?php if (!$user): ?>
                <div class="mb-6 p-4 bg-primary-fixed/30 rounded-xl text-sm text-primary flex justify-between items-center">
                    <span>Bạn đã có tài khoản?</span>
                    <a href="login.php?next=checkout.php" class="font-bold underline">Đăng nhập ngay</a>
                </div>
                <?php elseif (!empty($addresses)): ?>
                <div class="mb-6 p-4 bg-secondary-fixed/20 border border-secondary/30 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-2 text-secondary">
                        <span class="material-symbols-outlined">location_on</span>
                        <span class="font-bold text-sm">Bạn đã có địa chỉ lưu sẵn?</span>
                    </div>
                    <button type="button" onclick="openAddressModal()" class="text-xs font-bold bg-secondary text-white px-4 py-2 rounded-lg hover:bg-secondary/90 transition-colors shadow-sm">
                        📍 Chọn địa chỉ của tôi
                    </button>
                </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold uppercase text-on-surface-variant tracking-wider">Họ và tên *</label>
                        <input name="full_name" required type="text" value="<?= e(post('full_name', $defaultAddress['full_name'] ?? ($user ? trim($user['first_name'] . ' ' . $user['last_name']) : ''))) ?>"
                               class="w-full bg-surface-container-low border-none rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-secondary"/>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase text-on-surface-variant tracking-wider">Số điện thoại *</label>
                        <input name="phone" required type="tel" value="<?= e(post('phone', $defaultAddress['phone'] ?? ($user['phone'] ?? ''))) ?>"
                               class="w-full bg-surface-container-low border-none rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-secondary"/>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold uppercase text-on-surface-variant tracking-wider">Email</label>
                        <input name="email" type="email" value="<?= e(post('email', $user['email'] ?? '')) ?>"
                               class="w-full bg-surface-container-low border-none rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-secondary"/>
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-xs font-bold uppercase text-on-surface-variant tracking-wider">Địa chỉ giao hàng (Số nhà, đường) *</label>
                        <input name="address" required type="text" value="<?= e(post('address', $defaultAddress['address'] ?? '')) ?>"
                               class="w-full bg-surface-container-low border-none rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-secondary"/>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-on-surface-variant mb-2">Tỉnh / Thành phố *</label>
                        <select id="province" name="province" required class="w-full bg-surface-container-lowest border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary" data-selected="<?php echo e(post('province', $defaultAddress['province'] ?? '')); ?>">
                            <option value="">Chọn Tỉnh/Thành phố</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-on-surface-variant mb-2">Quận / Huyện *</label>
                        <select id="district" name="district" required class="w-full bg-surface-container-lowest border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary" data-selected="<?php echo e(post('district', $defaultAddress['district'] ?? '')); ?>">
                            <option value="">Chọn Quận/Huyện</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- 2. Phương thức vận chuyển & Thanh toán -->
            <section class="bg-white p-8 rounded-3xl shadow-sm border border-outline-variant/30">
                 <div class="flex items-center gap-3 mb-6 pb-4 border-b border-surface-container-high">
                    <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1;">payments</span>
                    <h2 class="text-xl font-black text-primary font-headline">Tùy chọn thanh toán</h2>
                </div>

                <div class="space-y-4 mb-8">
                    <h3 class="text-sm font-bold text-primary mb-4">Phương thức giao hàng</h3>
                    <div class="space-y-4">
                        <label class="flex items-center p-5 rounded-xl cursor-pointer transition-all border-2 has-[:checked]:border-secondary has-[:checked]:bg-surface-container-lowest has-[:not(:checked)]:border-transparent has-[:not(:checked)]:bg-surface-container-low hover:has-[:not(:checked)]:border-outline-variant">
                            <input checked="" class="w-5 h-5 text-secondary border-outline-variant focus:ring-secondary" name="shipping_method" value="fast" type="radio"/>
                            <div class="ml-4 flex flex-col">
                                <span class="font-bold flex items-center gap-2 text-primary">🚀 Giao hàng nhanh (2-3 ngày)</span>
                                <span class="text-sm text-on-surface-variant">Thanh toán ngay để nhận ưu đãi vận chuyển</span>
                            </div>
                            <span class="ml-auto font-bold text-secondary">FREE</span>
                        </label>
                        <label class="flex items-center p-5 rounded-xl cursor-pointer transition-all border-2 has-[:checked]:border-secondary has-[:checked]:bg-surface-container-lowest has-[:not(:checked)]:border-transparent has-[:not(:checked)]:bg-surface-container-low hover:has-[:not(:checked)]:border-outline-variant">
                            <input class="w-5 h-5 text-secondary border-outline-variant focus:ring-secondary" name="shipping_method" value="standard" type="radio"/>
                            <div class="ml-4 flex flex-col">
                                <span class="font-bold flex items-center gap-2 text-primary">📦 Giao hàng tiêu chuẩn (4-7 ngày)</span>
                                <span class="text-sm text-on-surface-variant">Tiết kiệm và an tâm</span>
                            </div>
                            <span class="ml-auto font-bold text-secondary">FREE</span>
                        </label>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-primary mb-4">Phương thức thanh toán</h3>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="credit_card" class="peer hidden" onchange="document.getElementById('card-form-container').classList.remove('hidden')"/>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-transparent bg-surface-container-low text-on-surface-variant hover:border-outline-variant transition-all gap-2 peer-checked:border-secondary peer-checked:bg-surface-container-lowest peer-checked:text-secondary font-bold">
                                <span class="material-symbols-outlined text-2xl" data-icon="credit_card">credit_card</span>
                                <span class="text-[10px] uppercase tracking-tight text-center">Thẻ tín dụng</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="bank" class="peer hidden" onchange="document.getElementById('card-form-container').classList.add('hidden')"/>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-transparent bg-surface-container-low text-on-surface-variant hover:border-outline-variant transition-all gap-2 peer-checked:border-secondary peer-checked:bg-surface-container-lowest peer-checked:text-secondary font-bold">
                                <span class="material-symbols-outlined text-2xl" data-icon="account_balance">account_balance</span>
                                <span class="text-[10px] uppercase tracking-tight text-center">Chuyển khoản</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked class="peer hidden" onchange="document.getElementById('card-form-container').classList.add('hidden')"/>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-transparent bg-surface-container-low text-on-surface-variant hover:border-outline-variant transition-all gap-2 peer-checked:border-secondary peer-checked:bg-surface-container-lowest peer-checked:text-secondary font-bold">
                                <span class="material-symbols-outlined text-2xl" data-icon="payments">payments</span>
                                <span class="text-[10px] uppercase tracking-tight text-center">Tiền mặt</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="vnpay" class="peer hidden" onchange="document.getElementById('card-form-container').classList.add('hidden')"/>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-transparent bg-surface-container-low text-on-surface-variant hover:border-outline-variant transition-all gap-2 peer-checked:border-secondary peer-checked:bg-surface-container-lowest peer-checked:text-secondary font-bold">
                                <img src="https://vnpay.vn/s1/statics.vnpay.vn/2023/6/0oxhzjmxbksr1686814746087.png" alt="VNPAY" class="h-6 object-contain">
                                <span class="text-[10px] uppercase tracking-tight text-center">Thanh toán VNPAY</span>
                            </div>
                        </label>
                    </div>

                    <div id="card-form-container" class="hidden p-8 rounded-2xl bg-primary-container text-white shadow-xl space-y-6 transition-all mb-4">
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] uppercase font-bold text-on-primary-container tracking-widest">Số thẻ</label>
                            <input class="w-full bg-white/10 border-0 border-b border-white/30 px-0 py-3 text-lg font-mono focus:ring-0 focus:border-white transition-colors outline-none placeholder:text-white/20" placeholder="0000 0000 0000 0000" type="text" name="card_number"/>
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            <div class="flex flex-col gap-2">
                                <label class="text-[10px] uppercase font-bold text-on-primary-container tracking-widest">Hết hạn (MM/YY)</label>
                                <input class="w-full bg-white/10 border-0 border-b border-white/30 px-0 py-3 text-lg focus:ring-0 focus:border-white transition-colors outline-none placeholder:text-white/20" placeholder="MM/YY" type="text" name="card_expiry"/>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-[10px] uppercase font-bold text-on-primary-container tracking-widest">CVV</label>
                                <input class="w-full bg-white/10 border-0 border-b border-white/30 px-0 py-3 text-lg focus:ring-0 focus:border-white transition-colors outline-none placeholder:text-white/20" placeholder="***" type="password" name="card_cvv"/>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-[10px] uppercase font-bold text-on-primary-container tracking-widest">Tên trên thẻ</label>
                            <input class="w-full bg-white/10 border-0 border-b border-white/30 px-0 py-3 text-lg font-bold uppercase tracking-wide focus:ring-0 focus:border-white transition-colors outline-none placeholder:text-white/20" placeholder="NGUYEN VAN A" type="text" name="card_name"/>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Ghi chú -->
            <section class="bg-white p-8 rounded-3xl shadow-sm border border-outline-variant/30">
                <label class="text-xs font-bold uppercase text-on-surface-variant tracking-wider block mb-2">Ghi chú đơn hàng (Tùy chọn)</label>
                <textarea name="notes" rows="3" class="w-full bg-surface-container-low border-none rounded-xl px-5 py-3 text-sm focus:ring-2 focus:ring-secondary" placeholder="Ví dụ: Giao hàng giờ hành chính..."><?= e(post('notes')) ?></textarea>
            </section>
        </form>

        <!-- Bill Tóm tắt -->
        <aside>
            <div class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/30 h-fit sticky top-24 shadow-sm">
                <h3 class="font-headline font-black text-xl text-primary mb-6">Đơn hàng của bạn</h3>
                
                <div class="space-y-4 max-h-[300px] overflow-y-auto mb-6 pr-2">
                    <?php foreach ($summary['items'] as $item): ?>
                    <div class="flex gap-4">
                        <div class="relative">
                            <div class="w-16 h-16 bg-surface-container-low rounded-lg p-1 border border-outline-variant/30">
                                <img src="<?= e($item['thumbnail']) ?>" alt="<?= e($item['name']) ?>" class="w-full h-full object-contain"/>
                            </div>
                            <span class="absolute -top-2 -right-2 bg-secondary text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full font-bold">
                                <?= $item['quantity'] ?>
                            </span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-primary line-clamp-2 leading-tight"><?= e($item['name']) ?></p>
                            <?php if ($item['color'] || $item['storage']): ?>
                            <p class="text-[10px] text-on-surface-variant mt-1"><?= e($item['color']) ?> - <?= e($item['storage']) ?></p>
                            <?php endif; ?>
                            <p class="text-sm font-bold text-error mt-1"><?= formatPrice($item['price']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="space-y-4 py-6 border-t border-surface-container-highest">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-bold text-on-surface-variant">Mã giảm giá</span>
                        <?php if ($user): ?>
                            <button type="button" onclick="document.getElementById('voucher-modal').classList.remove('hidden')" class="text-primary font-bold text-sm hover:underline flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
                                Chọn từ Ví (<?= count($myVouchers) ?>)
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="flex gap-2">
                        <input id="coupon_input" class="flex-grow bg-surface-container-low border-0 border-b-2 border-surface-container-highest px-4 py-2 focus:ring-0 focus:border-secondary transition-colors outline-none text-sm uppercase" placeholder="Nhập mã giảm giá" type="text" value="<?= e($couponCode ?? '') ?>"/>
                        <button type="button" onclick="applyCheckoutCoupon()" class="px-6 py-2 bg-primary text-white font-bold rounded-lg text-sm transition-opacity hover:opacity-90">Áp dụng</button>
                    </div>
                    <p id="checkout_coupon_msg" class="text-xs"></p>
                </div>

                <div class="border-t border-surface-container-highest pt-4 space-y-3 text-sm mb-6">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Tạm tính</span>
                        <span class="font-bold text-primary"><?= formatPrice($summary['subtotal']) ?></span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Phí vận chuyển</span>
                        <span class="font-bold text-green-600">Miễn phí</span>
                    </div>
                    <?php if ($summary['discount'] > 0): ?>
                    <div class="flex justify-between text-green-600 font-medium">
                        <span>Giảm giá (<?= e($couponCode) ?>)</span>
                        <span class="font-bold">-<?= formatPrice($summary['discount']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="border-t border-surface-container-high py-6 mb-6">
                    <div class="flex justify-between items-end">
                        <span class="font-bold text-primary text-sm">Tổng cộng</span>
                        <div class="text-right">
                            <span class="font-black text-error text-3xl shrink-0 block"><?= formatPrice($summary['total']) ?></span>
                            <span class="text-[10px] text-on-surface-variant uppercase font-bold">Đã bao gồm VAT</span>
                        </div>
                    </div>
                </div>

                <button type="submit" form="checkout-form" class="w-full py-4 bg-gradient-to-r from-error to-red-700 text-white rounded-full font-bold text-lg hover:opacity-90 transition-all shadow-lg flex justify-center items-center gap-2">
                    Tiếp tục → Xác nhận đơn hàng
                </button>
            </div>
        </aside>
    </div>
</main>

<script>
function convertSelectToInput(selectElement, placeholder) {
    if (!selectElement) return;
    const input = document.createElement('input');
    input.type = 'text';
    input.name = selectElement.name;
    input.required = selectElement.required;
    input.className = selectElement.className;
    input.id = selectElement.id;
    input.placeholder = placeholder;
    input.value = selectElement.value || selectElement.dataset.selected || '';
    selectElement.parentNode.replaceChild(input, selectElement);
}

document.addEventListener('DOMContentLoaded', () => {
    const provinceSelect = document.getElementById('province');
    const districtSelect = document.getElementById('district');
    if (provinceSelect && districtSelect) {
        let provincesData = [];

        // Fetch provinces and districts data
        fetch('https://provinces.open-api.vn/api/?depth=2')
            .then(response => {
                if (!response.ok) throw new Error('Network response error');
                return response.json();
            })
            .then(data => {
                if (Array.isArray(data)) {
                    provincesData = data;
                    
                    // Clear and Populate provinces
                    provinceSelect.innerHTML = '<option value="">Chọn Tỉnh/Thành phố</option>';
                    data.forEach(province => {
                        const option = document.createElement('option');
                        option.value = province.name;
                        option.textContent = province.name;
                        provinceSelect.appendChild(option);
                    });
                    
                    const activeProvince = provinceSelect.dataset.selected;
                    const activeDistrict = districtSelect.dataset.selected;
                    if (activeProvince) {
                        provinceSelect.value = activeProvince;
                        populateDistricts(activeProvince, activeDistrict);
                    }
                } else {
                    throw new Error('Data is not array');
                }
            })
            .catch(error => {
                console.warn('Error fetching provinces, falling back to text inputs:', error);
                convertSelectToInput(provinceSelect, 'Nhập Tỉnh/Thành phố...');
                convertSelectToInput(districtSelect, 'Nhập Quận/Huyện...');
            });

        provinceSelect.addEventListener('change', function() {
            if (this.tagName === 'INPUT') return;
            populateDistricts(this.value, null);
        });

        function populateDistricts(provinceName, preSelectedDistrict) {
            // Clear current districts
            districtSelect.innerHTML = '<option value="">Chọn Quận/Huyện</option>';
            
            const province = provincesData.find(p => p.name === provinceName);
            if (province && province.districts) {
                province.districts.forEach(district => {
                    const option = document.createElement('option');
                    option.value = district.name;
                    option.textContent = district.name;
                    if (district.name === preSelectedDistrict) {
                        option.selected = true;
                    }
                    districtSelect.appendChild(option);
                });
            }
        }

        // Define global selectAddress function
        window.selectAddress = function(addr) {
            document.querySelector('input[name="full_name"]').value = addr.full_name || '';
            document.querySelector('input[name="phone"]').value = addr.phone || '';
            document.querySelector('input[name="address"]').value = addr.address || '';
            
            // Điền email (lấy từ dữ liệu truyền vào hoặc lấy email user hiện tại)
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput && addr.email) {
                emailInput.value = addr.email;
            }
            
            const pSel = document.getElementById('province');
            const dSel = document.getElementById('district');
            
            // Hàm tiện ích bỏ dấu tiếng Việt để so sánh chuỗi (fuzzy match)
            const removeAccents = str => {
                if (!str) return '';
                return str.normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d").replace(/Đ/g, "D").toLowerCase().trim();
            };

            if (pSel && dSel) {
                if (pSel.tagName === 'INPUT') {
                    pSel.value = addr.province || '';
                    if (dSel.tagName === 'INPUT') {
                        dSel.value = addr.district || '';
                    }
                } else {
                    // Try to find the exact or fuzzy matched province
                    let matchedProv = null;
                    if (provincesData.length > 0 && addr.province) {
                        const targetProv = removeAccents(addr.province).replace(/^(tinh|thanh pho)\s+/i, '').trim();
                        matchedProv = provincesData.find(p => {
                            const pName = removeAccents(p.name);
                            return pName.includes(targetProv) || targetProv.includes(pName.replace(/^(tinh|thanh pho)\s+/i, '').trim());
                        });
                    }
                    
                    const finalProvince = matchedProv ? matchedProv.name : addr.province;
                    pSel.value = finalProvince;
                    pSel.dataset.selected = finalProvince;

                    if (dSel.tagName === 'INPUT') {
                        dSel.value = addr.district || '';
                    } else {
                        let finalDistrict = addr.district;
                        if (matchedProv && matchedProv.districts && addr.district) {
                            const targetDist = removeAccents(addr.district).replace(/^(quan|huyen|thi xa|thanh pho)\s+/i, '').trim();
                            const matchedDist = matchedProv.districts.find(d => {
                                const dName = removeAccents(d.name);
                                return dName.includes(targetDist) || targetDist.includes(dName.replace(/^(quan|huyen|thi xa|thanh pho)\s+/i, '').trim());
                            });
                            if (matchedDist) {
                                finalDistrict = matchedDist.name;
                            }
                        }
                        
                        dSel.dataset.selected = finalDistrict;
                        if (provincesData.length > 0) {
                            populateDistricts(finalProvince, finalDistrict);
                        }
                    }
                }
            }

            if (typeof closeAddressModal === 'function') {
                closeAddressModal();
            }
            
            // Hiển thị thông báo toast nhỏ
            const flash = document.createElement('div');
            flash.style.cssText = 'position:fixed;bottom:16px;left:50%;transform:translateX(-50%);background:#dce5d9;color:#161d16;padding:12px 24px;border-radius:9999px;box-shadow:0 10px 30px rgba(0,0,0,.15);font-weight:500;font-size:14px;display:flex;align-items:center;gap:8px;z-index:50;';
            flash.innerHTML = '<span class="material-symbols-outlined" style="color:#22c55e;">check_circle</span> Đã điền địa chỉ giao hàng';
            document.body.appendChild(flash);
            setTimeout(() => {
                flash.style.opacity = '0';
                flash.style.transition = 'opacity 0.3s ease';
                setTimeout(() => flash.remove(), 300);
            }, 3000);
        };
    }
});

function applyCheckoutCoupon() {
    const code = document.getElementById('coupon_input').value.trim();
    const msgEl = document.getElementById('checkout_coupon_msg');
    
    if (!code) {
        msgEl.className = 'text-xs text-error font-medium';
        msgEl.textContent = 'Vui lòng nhập mã giảm giá';
        return;
    }
    
    fetch('api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=coupon&code=' + encodeURIComponent(code)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            msgEl.className = 'text-xs text-green-600 font-medium';
            msgEl.textContent = data.message;
            setTimeout(() => location.reload(), 1000);
        } else {
            msgEl.className = 'text-xs text-error font-medium';
            msgEl.textContent = data.message;
        }
    })
    .catch(err => {
        msgEl.className = 'text-xs text-error font-medium';
        msgEl.textContent = 'Có lỗi xảy ra, vui lòng thử lại.';
    });
}

const checkoutForm = document.getElementById('checkout-form');
if (checkoutForm) {
    checkoutForm.addEventListener('submit', function(e) {
        <?php if (!$user): ?>
        e.preventDefault();
        openLoginModal();
        return;
        <?php endif; ?>

        let isValid = true;
        const requiredInputs = checkoutForm.querySelectorAll('[required]');

        // Clear previous errors
        requiredInputs.forEach(input => {
            input.style.borderColor = '';
            input.style.border = '';
            input.style.background = '';
            const errSpan = input.parentNode.querySelector('.error-msg');
            if (errSpan) errSpan.remove();
        });

        let firstInvalid = null;
        requiredInputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.border = '2px solid #ba1a1a';
                input.style.background = '#fff5f5';
                if (!firstInvalid) firstInvalid = input;
                
                const errSpan = document.createElement('span');
                errSpan.className = 'error-msg';
                errSpan.style.cssText = 'color:#ba1a1a;font-size:12px;font-weight:500;margin-top:4px;display:flex;align-items:center;gap:4px;';
                errSpan.innerHTML = '<span class="material-symbols-outlined" style="font-size:14px;">error</span> Vui lòng nhập thông tin này';
                input.parentNode.appendChild(errSpan);
            }
        });

        if (!isValid) {
            e.preventDefault();
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }
    });
}
</script>

<!-- Login Modal -->
<?php if (!$user): ?>
<div id="login-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity opacity-0">
    <div class="bg-white rounded-3xl p-6 md:p-8 max-w-sm w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300 relative text-center">
        <button type="button" onclick="closeLoginModal()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-surface-container hover:bg-surface-container-high transition-colors text-on-surface-variant">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
        
        <h3 class="text-2xl font-black text-error mb-4 font-headline">V-Tech Member</h3>
        <div class="w-24 h-24 mx-auto mb-4 border-4 border-error/20 rounded-full overflow-hidden flex items-center justify-center bg-error/5">
             <span class="material-symbols-outlined text-5xl text-error" style="font-variation-settings: 'FILL' 1">account_circle</span>
        </div>
        <p class="text-on-surface-variant font-medium text-sm leading-relaxed mb-6">Vui lòng đăng nhập tài khoản <b>V-Tech Member</b> để xem ưu đãi và thanh toán dễ dàng hơn.</p>
        
        <div class="grid grid-cols-2 gap-4">
            <a href="register.php?next=checkout.php" class="py-3 px-4 border-2 border-error text-error rounded-xl font-bold hover:bg-error/5 transition-colors text-center text-sm">Đăng ký</a>
            <a href="login.php?next=checkout.php" class="py-3 px-4 bg-error text-white rounded-xl font-bold hover:bg-red-700 transition-colors shadow-lg text-center text-sm">Đăng nhập</a>
        </div>
    </div>
</div>
<script>
    function openLoginModal() {
        const modal = document.getElementById('login-modal');
        modal.classList.remove('hidden');
        // Trigger reflow
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modal.querySelector('div').classList.remove('scale-95');
    }

    function closeLoginModal() {
        const modal = document.getElementById('login-modal');
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
<?php endif; ?>

<!-- Address Book Modal -->
<?php if ($user && !empty($addresses)): ?>
<div id="address-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 opacity-0 hidden transition-opacity duration-300">
    <div class="absolute inset-0 bg-surface-container-highest/80 backdrop-blur-sm" onclick="closeAddressModal()"></div>
    
    <div class="relative bg-surface-container-lowest w-full max-w-2xl rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 border border-outline-variant/30 flex flex-col max-h-[90vh]">
        <div class="p-6 border-b border-surface-container-high flex justify-between items-center bg-surface">
            <h2 class="text-xl font-black text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">location_on</span>
                Sổ địa chỉ của bạn
            </h2>
            <button type="button" onclick="closeAddressModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-highest text-on-surface-variant hover:bg-error hover:text-white transition-colors">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto space-y-4 bg-surface-container-lowest flex-1">
            <?php foreach ($addresses as $addr): ?>
            <div class="border <?= $addr['is_default'] ? 'border-secondary bg-secondary-fixed/10' : 'border-outline-variant/50 bg-surface' ?> rounded-2xl p-5 cursor-pointer hover:border-secondary hover:shadow-md transition-all group" 
                 onclick="selectAddress(<?= htmlspecialchars(json_encode([
                    'full_name' => $addr['full_name'],
                    'phone' => $addr['phone'],
                    'email' => $user['email'] ?? '',
                    'province' => $addr['province'],
                    'district' => $addr['district'],
                    'address' => $addr['address']
                 ])) ?>)">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-primary text-lg group-hover:text-secondary transition-colors"><?= e($addr['full_name']) ?></h3>
                    <?php if ($addr['is_default']): ?>
                        <span class="bg-secondary text-white text-[10px] uppercase font-bold px-2 py-1 rounded">Mặc định</span>
                    <?php endif; ?>
                </div>
                <div class="text-sm text-on-surface-variant space-y-1">
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">call</span> <?= e($addr['phone']) ?></p>
                    <p class="flex items-start gap-1"><span class="material-symbols-outlined text-[16px] mt-0.5">home_pin</span> <span><?= e($addr['address']) ?>, <?= e($addr['district']) ?>, <?= e($addr['province']) ?></span></p>
                </div>
                <div class="mt-4 text-right">
                    <span class="inline-block text-xs font-bold text-secondary opacity-0 group-hover:opacity-100 transition-opacity">
                        Chọn địa chỉ này &rarr;
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Voucher Modal -->
<?php if ($user && !empty($myVouchers)): ?>
<div id="voucher-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 opacity-0 hidden transition-opacity duration-300">
    <div class="absolute inset-0 bg-surface-container-highest/80 backdrop-blur-sm" onclick="closeVoucherModal()"></div>
    
    <div class="relative bg-surface-container-lowest w-full max-w-lg rounded-[2rem] shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300 border border-outline-variant/30 flex flex-col max-h-[90vh]">
        <div class="p-6 border-b border-surface-container-high flex justify-between items-center bg-surface">
            <h2 class="text-xl font-black text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">confirmation_number</span>
                Ví Voucher Của Bạn
            </h2>
            <button type="button" onclick="closeVoucherModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-surface-container-highest text-on-surface-variant hover:bg-error hover:text-white transition-colors">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto space-y-4 bg-surface-container-lowest flex-1">
            <?php foreach ($myVouchers as $v): 
                $isEligible = $summary['subtotal'] >= $v['min_order'];
            ?>
            <div class="border <?= $isEligible ? 'border-red-300 bg-white hover:shadow-md hover:border-red-500 cursor-pointer' : 'border-slate-200 bg-slate-50 opacity-60 cursor-not-allowed' ?> border-dashed rounded-2xl p-4 transition-all relative overflow-hidden group"
                 <?= $isEligible ? 'onclick="selectVoucher(\''.e($v['code']).'\')"' : '' ?>>
                
                <div class="absolute top-1/2 -left-3 w-6 h-6 <?= $isEligible ? 'bg-surface-container-lowest border-red-300' : 'bg-surface-container-lowest border-slate-200' ?> rounded-full -translate-y-1/2 border border-dashed border-l-transparent border-t-transparent border-b-transparent"></div>
                <div class="absolute top-1/2 -right-3 w-6 h-6 <?= $isEligible ? 'bg-surface-container-lowest border-red-300' : 'bg-surface-container-lowest border-slate-200' ?> rounded-full -translate-y-1/2 border border-dashed border-r-transparent border-t-transparent border-b-transparent"></div>
                
                <div class="flex justify-between items-start mb-2 ml-4">
                    <h3 class="font-black text-slate-800 text-base uppercase flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-500 text-lg">sell</span>
                        <?= e($v['code']) ?>
                    </h3>
                    <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded-lg uppercase">
                        -<?= $v['discount_type'] === 'percent' ? $v['discount_value'].'%' : formatPrice($v['discount_value']) ?>
                    </span>
                </div>
                <p class="text-xs text-slate-500 ml-4 mb-2">Đơn tối thiểu <?= formatPrice($v['min_order']) ?><?php if ($v['max_discount'] > 0): ?> - Tối đa <?= formatPrice($v['max_discount']) ?><?php endif; ?></p>
                
                <?php if (!$isEligible): ?>
                    <p class="text-[10px] text-error font-bold ml-4">Chưa đủ điều kiện (Thiếu <?= formatPrice($v['min_order'] - $summary['subtotal']) ?>)</p>
                <?php else: ?>
                    <p class="text-[10px] text-green-600 font-bold ml-4 opacity-0 group-hover:opacity-100 transition-opacity">Bấm để sử dụng &rarr;</p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    function openAddressModal() {
        const modal = document.getElementById('address-modal');
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modal.querySelector('div.relative').classList.remove('scale-95');
    }

    function closeAddressModal() {
        const modal = document.getElementById('address-modal');
        modal.classList.add('opacity-0');
        modal.querySelector('div.relative').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
