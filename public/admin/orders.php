<?php
// admin/orders.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Order.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id');
    $status = post('status');
    if (Order::updateStatus($id, $status)) {
        setFlash('success', 'Đã cập nhật trạng thái đơn hàng!');
    } else {
        setFlash('error', 'Cập nhật thất bại.');
    }
    redirect('orders.php');
}

$statusFilter = get('status');
$page = max(1, (int)get('page', 1));
$result = Order::getAllAdmin($page, $statusFilter);

$pageTitle = 'Quản lý Đơn hàng | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <form method="GET" class="flex gap-2">
            <select name="status" class="border-slate-200 rounded-lg text-sm px-4 py-2 focus:ring-red-500 focus:border-red-500" onchange="this.form.submit()">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" <?= $statusFilter==='pending'?'selected':'' ?>>Chờ xử lý</option>
                <option value="processing" <?= $statusFilter==='processing'?'selected':'' ?>>Đang xử lý</option>
                <option value="shipped" <?= $statusFilter==='shipped'?'selected':'' ?>>Đang giao</option>
                <option value="delivered" <?= $statusFilter==='delivered'?'selected':'' ?>>Đã giao</option>
                <option value="cancelled" <?= $statusFilter==='cancelled'?'selected':'' ?>>Đã huỷ</option>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg">Mã ĐH</th>
                    <th class="px-4 py-3 font-medium">Khách hàng</th>
                    <th class="px-4 py-3 font-medium">Liên hệ</th>
                    <th class="px-4 py-3 font-medium border-l border-r">Cập nhật trạng thái</th>
                    <th class="px-4 py-3 font-medium">Tổng tiền</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg text-right">Ngày đặt</th>
                    <th class="px-4 py-3 font-medium text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach($result['orders'] as $o): $badge = Order::statusBadge($o['status']); ?>
                <tr class="hover:bg-slate-50/50 <?= $o['status'] === 'cancelled' ? 'bg-red-50' : '' ?>">
                    <td class="px-4 py-4">
                        <span class="font-bold text-slate-800">#<?= e($o['order_number']) ?></span>
                        <?php if ($o['status'] === 'cancelled'): ?>
                            <br><span class="inline-block mt-1 bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Khách hủy</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-4">
                        <p class="font-bold"><?= e($o['full_name']) ?></p>
                        <p class="text-xs text-slate-500"><?= $o['user_id'] ? 'Thành viên' : 'Khách vãng lai' ?></p>
                    </td>
                    <td class="px-4 py-4 text-slate-600">
                        <p><?= e($o['phone']) ?></p>
                        <p class="text-xs"><?= e($o['district']) ?>, <?= e($o['province']) ?></p>
                    </td>
                    <td class="px-4 py-4 border-l border-r bg-slate-50/50">
                        <form method="POST" class="flex gap-2 items-center">
                            <input type="hidden" name="id" value="<?= $o['id'] ?>"/>
                            <!-- Indicator color -->
                            <div class="w-3 h-3 rounded-full bg-<?= $badge['color'] ?>-500 flex-shrink-0"></div>
                            <select name="status" class="flex-1 w-full border-slate-200 rounded-md text-xs py-1 px-2 focus:ring-red-500 h-8">
                                <option value="pending" <?= $o['status']==='pending'?'selected':'' ?>>Chờ xử lý</option>
                                <option value="processing" <?= $o['status']==='processing'?'selected':'' ?>>Đang xử lý</option>
                                <option value="shipped" <?= $o['status']==='shipped'?'selected':'' ?>>Đang giao</option>
                                <option value="delivered" <?= $o['status']==='delivered'?'selected':'' ?>>Đã giao</option>
                                <option value="cancelled" <?= $o['status']==='cancelled'?'selected':'' ?>>Đã huỷ</option>
                            </select>
                            <button type="submit" class="bg-slate-800 text-white rounded-md h-8 w-8 flex items-center justify-center hover:bg-slate-700">
                                <span class="material-symbols-outlined text-[16px]">save</span>
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-4 font-medium text-red-600"><?= formatPrice($o['total']) ?></td>
                    <td class="px-4 py-4 text-slate-500 text-right"><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
                    <td class="px-4 py-4 text-center">
                        <a href="invoice.php?number=<?= e($o['order_number']) ?>" target="_blank"
                           title="In hóa đơn"
                           class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition-colors shadow-sm">
                            <span class="material-symbols-outlined text-[15px]">print</span>
                            In HĐ
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($result['pager']['totalPages'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($i=1; $i<=$result['pager']['totalPages']; $i++): ?>
        <a href="?page=<?= $i ?>&status=<?= e($statusFilter) ?>" class="w-8 h-8 flex items-center justify-center rounded border <?= $i===$result['pager']['page']?'bg-slate-800 text-white border-slate-800':'border-slate-200 text-slate-500 hover:bg-slate-100' ?> text-sm font-medium">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
