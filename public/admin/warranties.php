<?php
// admin/warranties.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Warranty.php';

$pageTitle = 'Quản lý Bảo hành';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $id = (int)post('id');
    
    if ($action === 'delete') {
        if (Warranty::delete($id)) {
            logActivity('Xóa phiếu bảo hành', ['warranty_id' => $id]);
            setFlash('success', 'Đã xóa phiếu bảo hành!');
        } else {
            setFlash('error', 'Lỗi khi xóa phiếu bảo hành.');
        }
    } elseif ($action === 'update_status') {
        $status = post('status');
        if (in_array($status, ['pending', 'repairing', 'done', 'returned'])) {
            Warranty::updateStatus($id, $status);
            logActivity('Cập nhật trạng thái bảo hành', ['warranty_id' => $id, 'new_status' => $status]);
            setFlash('success', 'Đã cập nhật trạng thái!');
        }
    }
    redirect('warranties.php');
}

$page = max(1, (int)get('page', 1));
$q = get('q');
$status = get('status');

$result = Warranty::getAll($page, 20, $q, $status);
$warranties = $result['warranties'];
$pager = $result['pager'];

function getStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span class="bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold rounded-full">Chờ tiếp nhận</span>';
        case 'repairing': return '<span class="bg-blue-100 text-blue-700 px-3 py-1 text-xs font-bold rounded-full">Đang sửa chữa</span>';
        case 'done': return '<span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full">Đã sửa xong</span>';
        case 'returned': return '<span class="bg-slate-200 text-slate-700 px-3 py-1 text-xs font-bold rounded-full">Đã trả khách</span>';
        default: return '<span class="bg-slate-100 text-slate-500 px-3 py-1 text-xs font-bold rounded-full">Unknown</span>';
    }
}
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-black text-slate-800">Quản lý Bảo hành</h2>
        <p class="text-slate-500 text-sm mt-1">Danh sách phiếu bảo hành, sửa chữa thiết bị.</p>
    </div>
    <a href="warranty_form.php" class="bg-red-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-red-700 transition flex items-center gap-2 shadow-sm whitespace-nowrap">
        <span class="material-symbols-outlined text-sm">add</span> Tạo Phiếu Bảo Hành
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-center">
        <div class="flex-1 min-w-[250px]">
            <input type="text" name="q" placeholder="Tìm IMEI, SĐT, Tên KH, Mã ĐH..." value="<?= e($q) ?>"
                   class="w-full border border-slate-200 rounded-lg text-sm px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"/>
        </div>
        <select name="status" class="border border-slate-200 rounded-lg text-sm px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Chờ tiếp nhận</option>
            <option value="repairing" <?= $status === 'repairing' ? 'selected' : '' ?>>Đang sửa chữa</option>
            <option value="done" <?= $status === 'done' ? 'selected' : '' ?>>Đã sửa xong</option>
            <option value="returned" <?= $status === 'returned' ? 'selected' : '' ?>>Đã trả khách</option>
        </select>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-slate-900 transition shadow-sm">
            Lọc
        </button>
        <?php if($q || $status): ?>
            <a href="warranties.php" class="text-slate-500 hover:text-red-500 text-sm font-medium transition">Xóa lọc</a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase">
                    <th class="px-6 py-4 font-bold">Mã Hóa Đơn</th>
                    <th class="px-6 py-4 font-bold">Khách hàng / IMEI</th>
                    <th class="px-6 py-4 font-bold">Sản phẩm</th>
                    <th class="px-6 py-4 font-bold">Hạn BH</th>
                    <th class="px-6 py-4 font-bold text-center">Trạng thái</th>
                    <th class="px-6 py-4 font-bold text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php if (empty($warranties)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                            Không tìm thấy phiếu bảo hành nào.
                        </td>
                    </tr>
                <?php else: foreach ($warranties as $w): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <a href="invoice.php?id=<?= $w['order_id'] ?>" target="_blank" class="font-bold text-blue-600 hover:text-blue-800 transition">#<?= e($w['order_number']) ?></a>
                            <div class="text-xs text-slate-400 mt-1"><?= date('d/m/Y', strtotime($w['created_at'])) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800"><?= e($w['customer_name']) ?></div>
                            <div class="text-xs text-slate-500 mb-1"><?= e($w['customer_phone']) ?></div>
                            <div class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-[10px] px-2 py-0.5 rounded font-mono font-bold border border-slate-200">
                                <span class="material-symbols-outlined text-[12px]">qr_code_scanner</span> <?= e($w['imei_serial']) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php if($w['thumbnail']): ?>
                                    <img src="<?= e($w['thumbnail']) ?>" class="w-10 h-10 object-contain rounded bg-white border border-slate-100 shrink-0">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-slate-400">image</span>
                                    </div>
                                <?php endif; ?>
                                <div class="font-medium text-slate-800 line-clamp-2"><?= e($w['product_name']) ?></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 text-xs">
                            <div class="mb-1">Bắt đầu: <b><?= date('d/m/Y', strtotime($w['start_date'])) ?></b></div>
                            <div class="<?= strtotime($w['end_date']) < time() ? 'text-red-500' : 'text-green-600' ?>">
                                Kết thúc: <b><?= date('d/m/Y', strtotime($w['end_date'])) ?></b>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <!-- Quick Status Update Form -->
                            <form method="POST" class="inline-block relative group/form">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="id" value="<?= $w['id'] ?>">
                                <?= getStatusBadge($w['status']) ?>
                                <div class="absolute top-0 right-0 h-full w-full opacity-0 group-hover/form:opacity-100 flex items-center justify-center bg-white/90 backdrop-blur-sm transition-opacity rounded cursor-pointer" onclick="this.nextElementSibling.classList.toggle('hidden')">
                                    <span class="material-symbols-outlined text-slate-600 text-lg">edit</span>
                                </div>
                                <select name="status" onchange="this.form.submit()" class="hidden absolute top-full left-1/2 -translate-x-1/2 mt-1 z-10 text-xs rounded border border-slate-300 shadow-lg p-1 bg-white focus:ring-0">
                                    <option value="pending" <?= $w['status']=='pending'?'selected':'' ?>>Chờ tiếp nhận</option>
                                    <option value="repairing" <?= $w['status']=='repairing'?'selected':'' ?>>Đang sửa chữa</option>
                                    <option value="done" <?= $w['status']=='done'?'selected':'' ?>>Đã sửa xong</option>
                                    <option value="returned" <?= $w['status']=='returned'?'selected':'' ?>>Đã trả khách</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="warranty_form.php?id=<?= $w['id'] ?>" class="w-8 h-8 rounded bg-slate-50 hover:bg-slate-100 text-blue-600 border border-slate-200 flex items-center justify-center transition tooltip" title="Sửa chi tiết">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </a>
                                <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phiếu bảo hành này?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $w['id'] ?>">
                                    <button type="submit" class="w-8 h-8 rounded bg-slate-50 hover:bg-red-50 text-red-500 border border-slate-200 hover:border-red-200 flex items-center justify-center transition tooltip" title="Xóa">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($pager['total'] > 20): ?>
    <div class="p-6 border-t border-slate-100 flex justify-center">
        <div class="flex gap-2">
            <?php for($i=1; $i<=$pager['totalPages']; $i++): ?>
                <a href="?page=<?= $i ?>&q=<?= e($q) ?>&status=<?= e($status) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-sm <?= $page == $i ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.tooltip { position: relative; }
.tooltip:hover::after {
    content: attr(title);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-4px);
    background: rgba(15, 23, 42, 0.9);
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    z-index: 20;
    pointer-events: none;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
