<?php
// ============================================================
// admin/voucher_form.php - Thêm / Sửa Voucher
// ============================================================
require_once __DIR__ . '/../../app/Core/db.php';
$pageTitle = 'Thêm / Sửa Voucher';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$voucher = null;

if ($id) {
    $voucher = DB::queryOne('SELECT * FROM coupons WHERE id = ?', [$id]);
    if (!$voucher) {
        setFlash('error', 'Không tìm thấy voucher!');
        redirect('vouchers.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper(trim(post('code')));
    $discountType = post('discount_type');
    $discountValue = (float)post('discount_value');
    $maxDiscount = (float)post('max_discount');
    $minOrder = (float)post('min_order');
    $maxUses = (int)post('max_uses');
    $applicableBrands = trim(post('applicable_brands'));
    $startTime = post('start_time') ?: null;
    $expiresAt = post('expires_at') ?: null;
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    $errors = [];
    if (empty($code)) $errors[] = 'Mã voucher không được để trống.';
    if ($discountValue <= 0) $errors[] = 'Giá trị giảm phải lớn hơn 0.';
    if ($discountType === 'percent' && $discountValue > 100) $errors[] = 'Phần trăm giảm tối đa là 100%.';

    // Kiểm tra trùng mã
    $check = DB::queryOne('SELECT id FROM coupons WHERE code = ? AND id != ?', [$code, $id]);
    if ($check) {
        $errors[] = 'Mã voucher này đã tồn tại!';
    }

    if (empty($errors)) {
        if ($id) {
            DB::execute(
                'UPDATE coupons SET code=?, discount_type=?, discount_value=?, max_discount=?, min_order=?, max_uses=?, applicable_brands=?, start_time=?, expires_at=?, is_active=? WHERE id=?',
                [$code, $discountType, $discountValue, $maxDiscount, $minOrder, $maxUses, $applicableBrands, $startTime, $expiresAt, $isActive, $id]
            );
            setFlash('success', 'Đã cập nhật voucher!');
        } else {
            DB::insert(
                'INSERT INTO coupons (code, discount_type, discount_value, max_discount, min_order, max_uses, applicable_brands, start_time, expires_at, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$code, $discountType, $discountValue, $maxDiscount, $minOrder, $maxUses, $applicableBrands, $startTime, $expiresAt, $isActive]
            );
            setFlash('success', 'Đã thêm voucher mới!');
        }
        redirect('vouchers.php');
    }
}

// Convert format for datetime-local input
$startTimeInput = $voucher && $voucher['start_time'] ? date('Y-m-d\TH:i', strtotime($voucher['start_time'])) : '';
$expiresAtInput = $voucher && $voucher['expires_at'] ? date('Y-m-d\TH:i', strtotime($voucher['expires_at'])) : '';
?>

<div class="flex items-center gap-4 mb-6">
    <a href="vouchers.php" class="text-slate-400 hover:text-slate-600 transition"><span class="material-symbols-outlined text-3xl">arrow_back</span></a>
    <h2 class="text-2xl font-black text-slate-800"><?= $id ? 'Sửa Voucher: ' . e($voucher['code']) : 'Thêm Voucher mới' ?></h2>
</div>

<?php if (!empty($errors)): ?>
<div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">
    <?php foreach ($errors as $err) echo "<div>• " . e($err) . "</div>"; ?>
</div>
<?php endif; ?>

<div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 max-w-4xl">
    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Mã Voucher *</label>
                <input name="code" required type="text" value="<?= e(post('code', $voucher['code'] ?? '')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 uppercase" placeholder="Ví dụ: VTECH500">
                <p class="text-xs text-slate-400">Viết liền không dấu, không chứa ký tự đặc biệt.</p>
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Trạng thái</label>
                <div class="flex items-center h-12">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" class="sr-only peer" <?= ($voucher['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        <span class="ml-3 text-sm font-bold text-slate-600">Cho phép sử dụng</span>
                    </label>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Loại giảm giá</label>
                <select name="discount_type" id="discount_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    <option value="percent" <?= (post('discount_type', $voucher['discount_type'] ?? '') === 'percent') ? 'selected' : '' ?>>Giảm theo phần trăm (%)</option>
                    <option value="fixed" <?= (post('discount_type', $voucher['discount_type'] ?? '') === 'fixed') ? 'selected' : '' ?>>Giảm số tiền cố định (VNĐ)</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Mức giảm *</label>
                <input name="discount_value" required type="number" step="0.01" min="0" value="<?= e(post('discount_value', $voucher['discount_value'] ?? '0')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="space-y-2 percent-only">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Giảm tối đa (VNĐ)</label>
                <input name="max_discount" type="number" min="0" value="<?= e(post('max_discount', $voucher['max_discount'] ?? '0')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <p class="text-xs text-slate-400">Chỉ áp dụng khi loại giảm giá là (%). Để 0 nếu không giới hạn.</p>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Đơn tối thiểu (VNĐ)</label>
                <input name="min_order" type="number" min="0" value="<?= e(post('min_order', $voucher['min_order'] ?? '0')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Tổng số lượt dùng</label>
                <input name="max_uses" required type="number" min="1" value="<?= e(post('max_uses', $voucher['max_uses'] ?? '100')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
                <p class="text-xs text-slate-400">Mỗi người dùng chỉ được sử dụng 1 lần.</p>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Giới hạn Thương hiệu</label>
                <input name="applicable_brands" type="text" value="<?= e(post('applicable_brands', $voucher['applicable_brands'] ?? '')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Samsung, Apple">
                <p class="text-xs text-slate-400">Nhập tên các thương hiệu được áp dụng, cách nhau bằng dấu phẩy. Bỏ trống nếu áp dụng cho tất cả.</p>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Thời gian bắt đầu</label>
                <input name="start_time" type="datetime-local" value="<?= $startTimeInput ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Thời gian kết thúc</label>
                <input name="expires_at" type="datetime-local" value="<?= $expiresAtInput ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
            </div>
        </div>

        <div class="pt-6 border-t border-slate-200 flex justify-end gap-3">
            <a href="vouchers.php" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hủy</a>
            <button type="submit" class="bg-red-600 text-white px-8 py-2.5 rounded-xl font-bold hover:bg-red-700 transition shadow-sm">
                Lưu Voucher
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const typeSelect = document.getElementById('discount_type');
        const percentFields = document.querySelectorAll('.percent-only');
        
        function toggleFields() {
            if (typeSelect.value === 'fixed') {
                percentFields.forEach(el => el.style.display = 'none');
            } else {
                percentFields.forEach(el => el.style.display = 'block');
            }
        }
        
        typeSelect.addEventListener('change', toggleFields);
        toggleFields();
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
