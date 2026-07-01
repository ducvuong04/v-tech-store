<?php
// ============================================================
// profile.php - Tài khoản và Quản lý Đơn hàng
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Order.php';
require_once __DIR__ . '/../app/Models/UserAddress.php';

requireLogin();

$user = currentUser();
$profile = User::getProfile($user['id']);
$page = (int)get('page', 1);
$statusFilter = get('status', '');
$ordersResult = Order::getByUser($user['id'], $page, $statusFilter);
$orders = $ordersResult['orders'];
$pager = $ordersResult['pager'];

$addresses = UserAddress::getByUser($user['id']);

require_once __DIR__ . '/../app/Models/Coupon.php';
$vouchersData = Coupon::getUserVouchers($user['id']);
$activeVouchers = $vouchersData['active'];
$historyVouchers = $vouchersData['history'];
// Xử lý cập nhật form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'update_profile') {
        $updateData = [
            'first_name' => post('first_name'),
            'last_name'  => post('last_name'),
            'phone'      => post('phone'),
            'gender'     => post('gender'),
            'dob'        => post('dob') ?: null,
        ];
        if (User::updateProfile($user['id'], $updateData)) {
            setFlash('success', 'Đã cập nhật thông tin thành công.');
            redirect('profile.php');
        } else {
            setFlash('error', 'Cập nhật thất bại hoặc không có thay đổi.');
        }
    } elseif ($action === 'change_password') {
        $old = post('old_password');
        $new = post('new_password');
        $confirm = post('confirm_password');
        if (strlen($new) < 6) {
            setFlash('error', 'Mật khẩu mới phải từ 6 ký tự.');
        } elseif ($new !== $confirm) {
            setFlash('error', 'Mật khẩu xác nhận không khớp.');
        } else {
            $res = User::changePassword($user['id'], $old, $new);
            setFlash($res['success']?'success':'error', $res['message']);
        }
        redirect('profile.php#password');
    } elseif ($action === 'add_address') {
        $addressData = [
            'full_name' => post('full_name'),
            'phone' => post('phone'),
            'province' => post('province'),
            'district' => post('district'),
            'address' => post('address'),
            'is_default' => post('is_default') ? 1 : 0
        ];
        UserAddress::add($user['id'], $addressData);
        setFlash('success', 'Đã thêm địa chỉ giao hàng.');
        redirect('profile.php#addresses');
    } elseif ($action === 'delete_address') {
        $addressId = (int)post('address_id');
        UserAddress::delete($addressId, $user['id']);
        setFlash('success', 'Đã xóa địa chỉ.');
        redirect('profile.php#addresses');
    } elseif ($action === 'set_default_address') {
        $addressId = (int)post('address_id');
        UserAddress::setDefault($addressId, $user['id']);
        setFlash('success', 'Đã đặt làm địa chỉ mặc định.');
        redirect('profile.php#addresses');
    }
}

$pageTitle = 'Tài khoản của tôi | V-Tech';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-[250px_1fr] gap-10">
        <!-- Sidebar -->
        <aside class="space-y-2">
            <div class="bg-surface-container-low p-6 rounded-2xl mb-6 text-center border border-outline-variant/30">
                <!-- Avatar Container with hover effect and camera overlay -->
                <div class="relative w-20 h-20 mx-auto mb-4 group cursor-pointer" onclick="document.getElementById('avatar-upload-input').click();">
                    <div id="avatar-display-container" class="w-full h-full bg-primary-container text-primary rounded-full flex items-center justify-center font-black text-3xl border-4 border-white shadow-sm overflow-hidden transition-all duration-300 group-hover:brightness-90 relative">
                        <?php if (!empty($profile['avatar'])): ?>
                            <img id="avatar-img-element" src="<?= SITE_URL . '/' . e($profile['avatar']) ?>" class="w-full h-full object-cover" alt="Avatar" />
                        <?php else: ?>
                            <span id="avatar-letter-element"><?= strtoupper(substr($profile['first_name'], 0, 1)) ?></span>
                        <?php endif; ?>
                        
                        <!-- Upload loading spinner overlay -->
                        <div id="avatar-loading-spinner" class="absolute inset-0 bg-black/50 items-center justify-center hidden" style="display: none;">
                            <span class="material-symbols-outlined text-white text-xl animate-spin">sync</span>
                        </div>
                    </div>
                    <!-- Camera Edit Hover Overlay -->
                    <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="material-symbols-outlined text-white text-xl">photo_camera</span>
                    </div>
                    <!-- Hidden file input -->
                    <input type="file" id="avatar-upload-input" accept="image/*" class="hidden" onchange="uploadProfileAvatar(this);" />
                </div>
                <h3 class="font-bold text-primary"><?= e($profile['first_name'] . ' ' . $profile['last_name']) ?></h3>
                <p class="text-xs text-on-surface-variant mt-1"><?= e($profile['email']) ?></p>
            </div>
            
            <button type="button" id="tab-btn-info" class="tab-btn w-full flex items-center justify-between p-4 rounded-xl font-bold text-sm" data-tab="info">
                <span>Thông tin chung</span>
                <span class="material-symbols-outlined text-[20px]">person</span>
            </button>
            <button type="button" id="tab-btn-addresses" class="tab-btn w-full flex items-center justify-between p-4 rounded-xl font-bold text-sm" data-tab="addresses">
                <span>Sổ địa chỉ</span>
                <span class="material-symbols-outlined text-[20px]">location_on</span>
            </button>
            <button type="button" id="tab-btn-orders" class="tab-btn w-full flex items-center justify-between p-4 rounded-xl font-bold text-sm" data-tab="orders">
                <span>Lịch sử đơn hàng</span>
                <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            </button>
            <button type="button" id="tab-btn-vouchers" class="tab-btn w-full flex items-center justify-between p-4 rounded-xl font-bold text-sm" data-tab="vouchers">
                <span>Ví Voucher</span>
                <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
            </button>
            <button type="button" id="tab-btn-password" class="tab-btn w-full flex items-center justify-between p-4 rounded-xl font-bold text-sm" data-tab="password">
                <span>Đổi mật khẩu</span>
                <span class="material-symbols-outlined text-[20px]">lock_reset</span>
            </button>
            <a href="logout.php" class="w-full flex items-center justify-between p-4 rounded-xl font-bold text-error hover:bg-red-50 transition-all text-sm mt-4">
                <span>Đăng xuất</span>
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </a>
        </aside>

        <!-- Nội dung -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-outline-variant/30">
            
            <!-- Tab: Info -->
            <div id="tab-info" class="tab-content">
                <h2 class="text-2xl font-black font-headline text-primary mb-8 border-b border-surface-container-high pb-4">Thông tin cá nhân</h2>
                <form method="POST" class="max-w-2xl space-y-6">
                    <input type="hidden" name="action" value="update_profile"/>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Họ</label>
                            <input name="first_name" required value="<?= e($profile['first_name']) ?>" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Tên</label>
                            <input name="last_name" required value="<?= e($profile['last_name']) ?>" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Email (Không thể thay đổi)</label>
                        <input type="text" disabled value="<?= e($profile['email']) ?>" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm text-on-surface-variant opacity-70 cursor-not-allowed"/>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Số điện thoại</label>
                        <input name="phone" type="tel" value="<?= e($profile['phone']) ?>" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider block">Giới tính</label>
                            <select name="gender" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary">
                                <option value="male" <?= $profile['gender']==='male'?'selected':'' ?>>Nam</option>
                                <option value="female" <?= $profile['gender']==='female'?'selected':'' ?>>Nữ</option>
                                <option value="other" <?= $profile['gender']==='other'?'selected':'' ?>>Khác</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider block">Ngày sinh</label>
                            <input name="dob" type="date" value="<?= e($profile['dob']) ?>" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary"/>
                        </div>
                    </div>
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-primary-container transition-all">Lưu thay đổi</button>
                </form>
            </div>

            <!-- Tab: Addresses -->
            <div id="tab-addresses" class="tab-content">
                <h2 class="text-2xl font-black font-headline text-primary mb-8 border-b border-surface-container-high pb-4">Sổ địa chỉ giao hàng</h2>
                
                <?php if (empty($addresses)): ?>
                    <div class="text-center py-8 mb-8 border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface">
                        <span class="material-symbols-outlined text-4xl text-on-surface-variant/50 mb-2">location_off</span>
                        <p class="text-on-surface-variant">Bạn chưa thêm địa chỉ nào.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <?php foreach ($addresses as $addr): ?>
                            <div class="border <?= $addr['is_default'] ? 'border-secondary bg-secondary-fixed/10' : 'border-outline-variant/40 bg-surface' ?> rounded-2xl p-5 relative">
                                <?php if ($addr['is_default']): ?>
                                    <span class="absolute top-4 right-4 bg-secondary text-white text-[10px] uppercase font-bold px-2 py-1 rounded">Mặc định</span>
                                <?php endif; ?>
                                <h3 class="font-bold text-primary mb-1"><?= e($addr['full_name']) ?></h3>
                                <p class="text-sm text-on-surface-variant mb-1">📞 <?= e($addr['phone']) ?></p>
                                <p class="text-sm text-on-surface-variant mb-4">📍 <?= e($addr['address']) ?>, <?= e($addr['district']) ?>, <?= e($addr['province']) ?></p>
                                
                                <div class="flex gap-2">
                                    <?php if (!$addr['is_default']): ?>
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="set_default_address">
                                        <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
                                        <button type="submit" class="text-xs font-bold text-secondary hover:underline px-2 py-1 bg-surface-container-high rounded">Đặt mặc định</button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    <form method="POST" class="inline" onsubmit="confirmForm(event, 'Bạn có chắc chắn muốn xóa địa chỉ này?');">
                                        <input type="hidden" name="action" value="delete_address">
                                        <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
                                        <button type="submit" class="text-xs font-bold text-error hover:underline px-2 py-1 bg-red-50 rounded">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-3xl p-6 md:p-8 shadow-sm max-w-2xl">
                    <h3 class="font-black text-lg text-primary mb-6 flex items-center gap-2"><span class="material-symbols-outlined">add_location</span> Thêm địa chỉ mới</h3>
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="add_address">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Họ và tên *</label>
                                <input name="full_name" required type="text" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary"/>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Số điện thoại *</label>
                                <input name="phone" required type="tel" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary"/>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Tỉnh / Thành phố *</label>
                            <select id="profile_province" name="province" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary">
                                <option value="">Chọn Tỉnh/Thành phố</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Quận / Huyện *</label>
                            <select id="profile_district" name="district" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary">
                                <option value="">Chọn Quận/Huyện</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Địa chỉ chi tiết *</label>
                            <input name="address" required type="text" placeholder="Số nhà, tên đường..." class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-primary"/>
                        </div>
                        <div class="flex items-center gap-2 pt-2">
                            <input type="checkbox" name="is_default" id="is_default" class="w-4 h-4 text-primary focus:ring-primary rounded">
                            <label for="is_default" class="text-sm text-on-surface-variant">Đặt làm địa chỉ mặc định</label>
                        </div>
                        <button type="submit" class="mt-4 bg-primary text-white px-6 py-3 rounded-full font-bold hover:bg-primary-container transition-all">Thêm địa chỉ</button>
                    </form>
                </div>
            </div>

            <!-- Tab: Orders -->
            <div id="tab-orders" class="tab-content">
                <h2 class="text-2xl font-black font-headline text-primary mb-6 border-b border-surface-container-high pb-4">Lịch sử đơn hàng</h2>
                
                <!-- Status Filter Tabs -->
                <?php
                $filters = [
                    '' => 'Tất cả',
                    'pending' => 'Chờ xử lý',
                    'processing' => 'Đang xử lý',
                    'shipped' => 'Đang giao',
                    'delivered' => 'Đã giao',
                    'cancelled' => 'Đã hủy'
                ];
                ?>
                <div class="flex flex-wrap gap-2 mb-6">
                    <?php foreach($filters as $val => $label): 
                        $active = ($statusFilter === $val);
                    ?>
                    <a href="?status=<?= $val ?>#orders" class="px-4 py-2 rounded-full text-sm font-bold whitespace-nowrap transition-all border <?= $active ? 'bg-primary text-white border-primary shadow-sm' : 'bg-white text-on-surface-variant border-outline-variant/30 hover:border-primary/50 hover:text-primary' ?>">
                        <?= $label ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <?php if(empty($orders)): ?>
                    <div class="text-center py-12 bg-surface-container-lowest rounded-3xl border border-outline-variant/20">
                        <span class="material-symbols-outlined text-6xl text-on-surface-variant opacity-30 mb-4">receipt_long</span>
                        <p class="text-on-surface-variant font-medium">Không tìm thấy đơn hàng nào.</p>

                        <a href="<?= SITE_URL ?>/shop.php" class="inline-block mt-4 text-secondary font-bold hover:underline">Khám phá sản phẩm V-Tech</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach($orders as $o): $badge = Order::statusBadge($o['status']); ?>
                        <div class="order-card border border-outline-variant/40 bg-white rounded-2xl p-5 hover:border-primary/30 hover:shadow-lg transition-all flex flex-col gap-4">
                            <!-- Header: Mã đơn & Trạng thái -->
                            <div class="flex flex-wrap justify-between items-start gap-3 border-b border-surface-container-high pb-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="material-symbols-outlined text-secondary text-[20px]">receipt_long</span>
                                        <span class="font-black text-primary text-base uppercase tracking-wide">#<?= e($o['order_number']) ?></span>
                                    </div>
                                    <span class="text-xs font-medium text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        <?= date('H:i - d/m/Y', strtotime($o['created_at'])) ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="order-status-badge px-3 py-1.5 rounded-full text-xs font-bold bg-<?= $badge['color'] ?>-50 border border-<?= $badge['color'] ?>-200 text-<?= $badge['color'] ?>-700 flex items-center justify-center shadow-sm">
                                        <?= $badge['label'] ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Body: Thông tin tiền & số lượng -->
                            <div class="flex justify-between items-center bg-surface-container-lowest rounded-xl p-3.5 border border-outline-variant/30">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                                    </div>
                                    <div>
                                        <p class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Sản phẩm</p>
                                        <p class="font-bold text-on-surface text-sm"><?= $o['item_count'] ?> món</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider mb-0.5">Tổng thanh toán</p>
                                    <p class="font-black text-error text-lg"><?= formatPrice($o['total']) ?></p>
                                </div>
                            </div>

                            <!-- Footer: Hành động -->
                            <div class="flex flex-wrap justify-between items-center gap-3 pt-1">
                                <div>
                                    <?php if ($o['status'] === 'pending'): ?>
                                        <button type="button" onclick="cancelOrder(<?= $o['id'] ?>, this)" class="text-xs font-bold text-error hover:bg-error/10 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">cancel</span> Hủy đơn
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="invoice.php?number=<?= e($o['order_number']) ?>" target="_blank" class="text-on-surface-variant font-bold text-xs hover:text-primary bg-surface-container hover:bg-surface-container-high px-3 py-2 rounded-lg transition-colors flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">print</span> Hóa đơn
                                    </a>
                                    <a href="order-detail.php?number=<?= e($o['order_number']) ?>" class="bg-primary text-white font-bold text-xs hover:bg-primary/90 px-4 py-2 rounded-lg transition-colors flex items-center gap-1 shadow-sm">
                                        Xem chi tiết <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Pagination -->
                    <?php if ($pager['totalPages'] > 1): ?>
                    <div class="flex justify-center gap-2 mt-8">
                        <?php for ($i=1; $i<=$pager['totalPages']; $i++): ?>
                        <a href="?page=<?= $i ?>&status=<?= e($statusFilter) ?>#orders" class="w-8 h-8 flex items-center justify-center rounded border <?= $i===$pager['page']?'bg-primary text-white border-primary':'border-outline-variant text-on-surface-variant hover:bg-surface-container-high' ?> text-sm font-bold">
                            <?= $i ?>
                        </a>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Tab: Vouchers -->
            <div id="tab-vouchers" class="tab-content">
                <h2 class="text-2xl font-black font-headline text-primary mb-8 border-b border-surface-container-high pb-4">Ví Voucher</h2>
                
                <h3 class="font-bold text-lg mb-4 text-slate-800">Mã đang có hiệu lực (<?= count($activeVouchers) ?>)</h3>
                <?php if (empty($activeVouchers)): ?>
                    <p class="text-sm text-slate-500 mb-8 p-4 bg-slate-50 rounded-xl">Ví của bạn hiện tại chưa có mã giảm giá nào. Hãy săn thêm mã tại trang chủ nhé!</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        <?php foreach ($activeVouchers as $v): ?>
                            <div class="bg-white rounded-2xl p-5 border border-dashed border-red-300 relative overflow-hidden flex flex-col hover:shadow-xl transition-all">
                                <div class="absolute top-1/2 -left-3 w-6 h-6 bg-white rounded-full -translate-y-1/2 border border-dashed border-red-300 border-l-transparent border-t-transparent border-b-transparent"></div>
                                <div class="absolute top-1/2 -right-3 w-6 h-6 bg-white rounded-full -translate-y-1/2 border border-dashed border-red-300 border-r-transparent border-t-transparent border-b-transparent"></div>
                                
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-2">
                                        <div class="bg-red-50 text-red-600 p-1.5 rounded-lg">
                                            <span class="material-symbols-outlined text-[16px]">sell</span>
                                        </div>
                                        <h3 class="font-black text-slate-800 text-base leading-tight uppercase"><?= e($v['code']) ?></h3>
                                    </div>
                                    <p class="text-xs font-bold text-red-600 uppercase">
                                        -<?= $v['discount_type'] === 'percent' ? $v['discount_value'].'%' : formatPrice($v['discount_value']) ?>
                                    </p>
                                </div>
                                <p class="text-[11px] text-slate-500 mb-2">Đơn tối thiểu <?= formatPrice($v['min_order']) ?><?php if ($v['max_discount'] > 0): ?> - Giảm tối đa <?= formatPrice($v['max_discount']) ?><?php endif; ?></p>
                                <div class="text-[10px] text-slate-400 mt-auto">
                                    Đã lưu lúc: <?= date('H:i d/m/Y', strtotime($v['collected_at'])) ?><br>
                                    HSD: <?= $v['expires_at'] ? date('H:i d/m/Y', strtotime($v['expires_at'])) : 'Không thời hạn' ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <h3 class="font-bold text-lg mb-4 text-slate-800 border-t border-surface-container-high pt-6">Lịch sử Voucher (<?= count($historyVouchers) ?>)</h3>
                <?php if (empty($historyVouchers)): ?>
                    <p class="text-sm text-slate-500 p-4 bg-slate-50 rounded-xl">Không có lịch sử sử dụng mã giảm giá.</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($historyVouchers as $v): ?>
                            <div class="bg-slate-50 rounded-2xl p-5 border border-dashed border-slate-200 relative overflow-hidden flex flex-col opacity-70 grayscale">
                                <div class="absolute top-1/2 -left-3 w-6 h-6 bg-white rounded-full -translate-y-1/2 border border-dashed border-slate-200 border-l-transparent border-t-transparent border-b-transparent"></div>
                                <div class="absolute top-1/2 -right-3 w-6 h-6 bg-white rounded-full -translate-y-1/2 border border-dashed border-slate-200 border-r-transparent border-t-transparent border-b-transparent"></div>
                                
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="font-black text-slate-600 text-base leading-tight uppercase"><?= e($v['code']) ?></h3>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $v['is_used'] ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-500' ?>">
                                        <?= $v['is_used'] ? 'Đã sử dụng' : 'Hết hạn' ?>
                                    </span>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-auto">
                                    <?= $v['is_used'] ? 'Sử dụng lúc: ' . date('H:i d/m/Y', strtotime($v['used_at'])) : 'Đã hết hạn' ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tab: Password -->
            <div id="tab-password" class="tab-content">
                 <h2 class="text-2xl font-black font-headline text-primary mb-8 border-b border-surface-container-high pb-4">Đổi mật khẩu</h2>
                 <form id="password-form" method="POST" class="max-w-md space-y-5">
                    <input type="hidden" name="action" value="change_password"/>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Mật khẩu hiện tại</label>
                        <div class="relative">
                            <input id="old_password" name="old_password" type="password" required class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl pl-4 pr-12 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            <button type="button" onclick="togglePasswordVisibility('old_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px] select-none">visibility</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Mật khẩu mới</label>
                        <div class="relative">
                            <input id="new_password" name="new_password" type="password" required class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl pl-4 pr-12 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            <button type="button" onclick="togglePasswordVisibility('new_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px] select-none">visibility</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Xác nhận mật khẩu mới</label>
                        <div class="relative">
                            <input id="confirm_password" name="confirm_password" type="password" required class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-xl pl-4 pr-12 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent"/>
                            <button type="button" onclick="togglePasswordVisibility('confirm_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center">
                                <span class="material-symbols-outlined text-[20px] select-none">visibility</span>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-primary text-white py-3 rounded-full font-bold hover:bg-primary-container transition-all">Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
</main>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }

/* Tab active/inactive styles using plain CSS - no Tailwind dynamic classes */
.tab-btn {
    background: transparent;
    color: #44474e;
    border: none;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
}
.tab-btn:hover {
    background: #edf6ea;
}
.tab-btn.active {
    background: #031f41;
    color: #ffffff;
}
.tab-content {
    display: none;
    animation: fadeIn 0.3s ease;
}
.tab-content.active {
    display: block;
}
</style>

<script>
function switchTab(id) {
    // Ẩn tất cả tab content
    document.querySelectorAll('.tab-content').forEach(c => {
        c.classList.remove('active');
    });
    // Bỏ active tất cả nút
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('active');
    });

    // Hiện tab và button được chọn
    const tab = document.getElementById('tab-' + id);
    const btn = document.getElementById('tab-btn-' + id);
    if (tab) tab.classList.add('active');
    if (btn) btn.classList.add('active');

    // Cập nhật URL hash (không trigger hashchange)
    if (history.replaceState) {
        history.replaceState(null, null, '#' + id);
    }
}

function convertSelectToInput(selectElement, placeholder) {
    if (!selectElement) return;
    const input = document.createElement('input');
    input.type = 'text';
    input.name = selectElement.name;
    input.required = selectElement.required;
    input.className = selectElement.className;
    input.id = selectElement.id;
    input.placeholder = placeholder;
    input.value = '';
    selectElement.parentNode.replaceChild(input, selectElement);
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('.material-symbols-outlined');
    if (input && icon) {
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Gán click cho tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            if (tabId) switchTab(tabId);
        });
    });

    // Xử lý hash ban đầu
    const initHash = window.location.hash.replace('#', '');
    if (initHash && document.getElementById('tab-' + initHash)) {
        switchTab(initHash);
    } else {
        switchTab('info'); // Mặc định tab đầu tiên
    }

    // Lắng nghe hash thay đổi (từ link bên ngoài)
    window.addEventListener('hashchange', () => {
        const h = window.location.hash.replace('#', '');
        if (h && document.getElementById('tab-' + h)) {
            switchTab(h);
        }
    });

    // ===== Logic Tỉnh/Huyện cho form thêm địa chỉ =====
    const provSelect = document.getElementById('profile_province');
    const distSelect = document.getElementById('profile_district');

    if (provSelect && distSelect) {
        let allProvinces = [];

        fetch('https://provinces.open-api.vn/api/?depth=2')
            .then(r => {
                if (!r.ok) throw new Error('API error ' + r.status);
                return r.json();
            })
            .then(data => {
                if (!Array.isArray(data)) throw new Error('Dữ liệu không hợp lệ');
                allProvinces = data;
                // Đổ danh sách tỉnh
                data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.name;
                    opt.textContent = p.name;
                    provSelect.appendChild(opt);
                });
            })
            .catch(err => {
                console.warn('Không load được API tỉnh/thành, dùng ô nhập tay:', err);
                convertSelectToInput(provSelect, 'Nhập Tỉnh/Thành phố...');
                convertSelectToInput(distSelect, 'Nhập Quận/Huyện...');
            });

        provSelect.addEventListener('change', function() {
            if (this.tagName === 'INPUT') return;
            distSelect.innerHTML = '<option value="">Chọn Quận/Huyện</option>';
            const prov = allProvinces.find(x => x.name === this.value);
            if (prov && prov.districts) {
                prov.districts.forEach(d => {
                    const opt = document.createElement('option');
                    opt.value = d.name;
                    opt.textContent = d.name;
                    distSelect.appendChild(opt);
                });
            }
        });
    }

    // ===== Validate form đổi mật khẩu =====
    const passwordForm = document.getElementById('password-form');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const newPwd = document.getElementById('new_password');
            const confirmPwd = document.getElementById('confirm_password');
            let isValid = true;

            // Xóa lỗi cũ
            [newPwd, confirmPwd].forEach(input => {
                input.style.borderColor = '';
                input.style.background = '';
                const parent = input.closest('.space-y-1\\.5') || input.parentNode.parentNode;
                const errSpan = parent.querySelector('.pwd-error-msg');
                if (errSpan) errSpan.remove();
            });

            if (newPwd.value.length < 6) {
                isValid = false;
                newPwd.style.borderColor = '#ba1a1a';
                newPwd.style.background = '#fff5f5';
                const parent = newPwd.parentNode.parentNode;
                const errSpan = document.createElement('span');
                errSpan.className = 'pwd-error-msg';
                errSpan.style.cssText = 'color:#ba1a1a;font-size:12px;margin-top:4px;display:flex;align-items:center;gap:4px;';
                errSpan.innerHTML = '<span class="material-symbols-outlined" style="font-size:14px;">error</span> Mật khẩu mới phải từ 6 ký tự trở lên';
                parent.appendChild(errSpan);
            }

            if (newPwd.value !== confirmPwd.value) {
                isValid = false;
                confirmPwd.style.borderColor = '#ba1a1a';
                confirmPwd.style.background = '#fff5f5';
                const parent = confirmPwd.parentNode.parentNode;
                const errSpan = document.createElement('span');
                errSpan.className = 'pwd-error-msg';
                errSpan.style.cssText = 'color:#ba1a1a;font-size:12px;margin-top:4px;display:flex;align-items:center;gap:4px;';
                errSpan.innerHTML = '<span class="material-symbols-outlined" style="font-size:14px;">error</span> Xác nhận mật khẩu không khớp';
                parent.appendChild(errSpan);
            }

            if (!isValid) e.preventDefault();
        });
    }
});

// ===== Hủy đơn hàng AJAX =====
function cancelOrder(orderId, btn) {
    Swal.fire({
        title: 'Hủy đơn hàng?',
        text: 'Bạn có chắc chắn muốn hủy đơn hàng này không? Quá trình này không thể hoàn tác.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined text-[14px] animate-spin">sync</span> Đang xử lý...';
            
            const formData = new FormData();
            formData.append('order_id', orderId);
            
            fetch('api/cancel_order.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Cập nhật giao diện
                    const orderCard = btn.closest('.order-card');
                    const badge = orderCard.querySelector('.order-status-badge');
                    
                    // Xóa nút hủy
                    btn.remove();
                    
                    // Cập nhật badge thành Đã hủy (màu đỏ)
                    if (badge) {
                        badge.className = 'order-status-badge px-3 py-1.5 rounded-full text-xs font-bold bg-error-50 border border-error-200 text-error-700 flex items-center justify-center shadow-sm';
                        badge.textContent = 'Đã hủy';
                    }
                    
                    Swal.fire('Thành công', 'Hủy đơn hàng thành công!', 'success');
                } else {
                    Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra.', 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<span class="material-symbols-outlined text-[14px]">cancel</span> Hủy đơn';
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Lỗi', 'Lỗi kết nối đến máy chủ.', 'error');
                btn.disabled = false;
                btn.innerHTML = '<span class="material-symbols-outlined text-[14px]">cancel</span> Hủy đơn';
            });
        }
    });
}
// ===== Tải ảnh đại diện lên AJAX =====
function uploadProfileAvatar(input) {
    if (!input.files || !input.files[0]) return;
    
    const file = input.files[0];
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!allowedTypes.includes(file.type)) {
        Swal.fire('Lỗi', 'Chỉ chấp nhận file ảnh JPG, PNG, GIF, WEBP.', 'error');
        input.value = '';
        return;
    }
    
    if (file.size > 5 * 1024 * 1024) {
        Swal.fire('Lỗi', 'Dung lượng ảnh không được vượt quá 5MB.', 'error');
        input.value = '';
        return;
    }
    
    const displayContainer = document.getElementById('avatar-display-container');
    const loadingOverlay = document.getElementById('avatar-loading-spinner');
    
    if (loadingOverlay) {
        loadingOverlay.style.display = 'flex';
    }
    
    const formData = new FormData();
    formData.append('avatar', file);
    
    fetch('api/upload_avatar.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
        
        if (data.success) {
            // Cập nhật ảnh ở trang cá nhân
            let img = document.getElementById('avatar-img-element');
            if (!img) {
                // Nếu chưa có ảnh, tạo mới img và xóa chữ đại diện
                const letterSpan = document.getElementById('avatar-letter-element');
                if (letterSpan) {
                    letterSpan.remove();
                }
                img = document.createElement('img');
                img.id = 'avatar-img-element';
                img.className = 'w-full h-full object-cover';
                img.alt = 'Avatar';
                displayContainer.appendChild(img);
            }
            img.src = data.avatar_url;
            
            // Cập nhật ảnh trên header/navbar nếu có
            const navbarAvatar = document.querySelector('header button img');
            if (navbarAvatar) {
                navbarAvatar.src = data.avatar_url;
            } else {
                // Nếu navbar đang là chữ cái, chuyển thành ảnh
                const navbarAvatarContainer = document.querySelector('header button div.rounded-full');
                if (navbarAvatarContainer) {
                    navbarAvatarContainer.innerHTML = `<img src="${data.avatar_url}" class="w-full h-full object-cover" alt="Avatar" />`;
                }
            }
            
            Swal.fire('Thành công', data.message, 'success');
        } else {
            Swal.fire('Lỗi', data.message || 'Có lỗi xảy ra.', 'error');
        }
        input.value = '';
    })
    .catch(err => {
        console.error(err);
        if (loadingOverlay) {
            loadingOverlay.style.display = 'none';
        }
        Swal.fire('Lỗi', 'Lỗi kết nối đến máy chủ.', 'error');
        input.value = '';
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

