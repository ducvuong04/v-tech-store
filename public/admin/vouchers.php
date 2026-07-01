<?php
// ============================================================
// admin/vouchers.php - Quản lý Voucher / Coupon
// ============================================================
require_once __DIR__ . '/../../app/Core/db.php';
$pageTitle = 'Quản lý Voucher';
require_once __DIR__ . '/includes/header.php';

// Xử lý Xóa / Đổi trạng thái
if (isset($_POST['action'])) {
    $id = (int)$_POST['id'];
    if ($_POST['action'] === 'toggle') {
        DB::execute('UPDATE coupons SET is_active = NOT is_active WHERE id = ?', [$id]);
        setFlash('success', 'Đã thay đổi trạng thái voucher!');
    } elseif ($_POST['action'] === 'delete') {
        DB::execute('DELETE FROM coupons WHERE id = ?', [$id]);
        setFlash('success', 'Đã xóa voucher!');
    }
    redirect('vouchers.php');
}

$vouchers = DB::query('SELECT * FROM coupons ORDER BY id DESC');
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-black text-slate-800">Danh sách Voucher</h2>
    <a href="voucher_form.php" class="bg-red-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-red-700 transition flex items-center gap-2 shadow-sm">
        <span class="material-symbols-outlined text-sm">add</span> Thêm Voucher mới
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-xs">
                <tr>
                    <th class="px-6 py-4">Mã Voucher</th>
                    <th class="px-6 py-4">Giảm giá</th>
                    <th class="px-6 py-4">Đơn tối thiểu</th>
                    <th class="px-6 py-4 text-center">Đã dùng / Tổng</th>
                    <th class="px-6 py-4 text-center">Hạn sử dụng</th>
                    <th class="px-6 py-4 text-center">Trạng thái</th>
                    <th class="px-6 py-4 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($vouchers)): ?>
                <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">Chưa có voucher nào.</td></tr>
                <?php else: foreach ($vouchers as $v): 
                    $discountStr = $v['discount_type'] === 'percent' 
                        ? (float)$v['discount_value'] . '%' . ($v['max_discount'] > 0 ? ' (Tối đa ' . formatPrice($v['max_discount']) . ')' : '')
                        : formatPrice($v['discount_value']);
                    $isExpired = $v['expires_at'] && strtotime($v['expires_at']) < time();
                    $notStarted = $v['start_time'] && strtotime($v['start_time']) > time();
                    $badgeClass = 'bg-green-100 text-green-700';
                    $badgeText = 'Đang chạy';
                    if (!$v['is_active']) { $badgeClass = 'bg-slate-100 text-slate-600'; $badgeText = 'Đã tắt'; }
                    elseif ($isExpired) { $badgeClass = 'bg-red-100 text-red-700'; $badgeText = 'Hết hạn'; }
                    elseif ($notStarted) { $badgeClass = 'bg-amber-100 text-amber-700'; $badgeText = 'Sắp tới'; }
                ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-black text-slate-800 text-base"><?= e($v['code']) ?></div>
                        <?php if ($v['applicable_brands']): ?>
                            <div class="text-xs text-slate-500 mt-1">Hãng: <?= e($v['applicable_brands']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 font-medium text-red-600">
                        <?= $discountStr ?>
                    </td>
                    <td class="px-6 py-4 text-slate-600">
                        <?= formatPrice($v['min_order']) ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-bold <?= $v['used_count'] >= $v['max_uses'] ? 'text-red-500' : 'text-slate-700' ?>">
                            <?= $v['used_count'] ?>
                        </span> / <?= $v['max_uses'] ?>
                    </td>
                    <td class="px-6 py-4 text-center text-slate-600 text-xs">
                        <?php if ($v['start_time']): ?>Từ: <?= date('d/m/Y H:i', strtotime($v['start_time'])) ?><br><?php endif; ?>
                        <?php if ($v['expires_at']): ?>Đến: <?= date('d/m/Y H:i', strtotime($v['expires_at'])) ?><?php else: ?>Không giới hạn<?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-lg <?= $badgeClass ?>"><?= $badgeText ?></span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" class="inline">
                            <input type="hidden" name="id" value="<?= $v['id'] ?>">
                            <input type="hidden" name="action" value="toggle">
                            <button type="submit" class="text-slate-400 hover:text-amber-500 p-2 transition" title="Bật/Tắt">
                                <span class="material-symbols-outlined text-xl"><?= $v['is_active'] ? 'toggle_on' : 'toggle_off' ?></span>
                            </button>
                        </form>
                        <a href="voucher_form.php?id=<?= $v['id'] ?>" class="text-slate-400 hover:text-blue-500 p-2 inline-block transition" title="Sửa">
                            <span class="material-symbols-outlined text-xl">edit</span>
                        </a>
                        <form method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa voucher này?');">
                            <input type="hidden" name="id" value="<?= $v['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="text-slate-400 hover:text-red-500 p-2 transition" title="Xóa">
                                <span class="material-symbols-outlined text-xl">delete</span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
