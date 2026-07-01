<?php
// admin/flash_sales.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/FlashSale.php';

requireLogin('admin/index.php');
requirePermission('marketing');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'delete') {
        $id = (int)post('id');
        FlashSale::delete($id);
        setFlash('success', 'Đã xóa chiến dịch Flash Sale!');
        redirect('flash_sales.php');
    }
}

$campaigns = FlashSale::getAll();

$pageTitle = 'Quản lý Flash Sale';
$currentPage = 'flash_sales';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-slate-800">Danh sách Khung giờ vàng</h2>
        <a href="flash_sale_edit.php" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-red-700 transition">
            <span class="material-symbols-outlined text-[18px]">add</span> Tạo chiến dịch mới
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg w-16">ID</th>
                    <th class="px-4 py-3 font-medium">Tên chiến dịch</th>
                    <th class="px-4 py-3 font-medium">Thời gian bắt đầu</th>
                    <th class="px-4 py-3 font-medium">Thời gian kết thúc</th>
                    <th class="px-4 py-3 font-medium">Trạng thái</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if(empty($campaigns)): ?>
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">Chưa có chiến dịch nào được tạo.</td>
                </tr>
                <?php endif; ?>
                <?php foreach($campaigns as $c): ?>
                <?php
                    $now = date('Y-m-d H:i:s');
                    $statusHtml = '';
                    if (!$c['is_active']) {
                        $statusHtml = '<span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">Tạm dừng</span>';
                    } elseif ($now < $c['start_time']) {
                        $statusHtml = '<span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold">Sắp diễn ra</span>';
                    } elseif ($now > $c['end_time']) {
                        $statusHtml = '<span class="px-2.5 py-1 bg-gray-200 text-gray-500 rounded-lg text-xs font-bold">Đã kết thúc</span>';
                    } else {
                        $statusHtml = '<span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-bold animate-pulse">Đang diễn ra</span>';
                    }
                ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-4 text-slate-500">#<?= $c['id'] ?></td>
                    <td class="px-4 py-4 font-bold text-slate-800"><?= e($c['name']) ?></td>
                    <td class="px-4 py-4 text-slate-600"><?= date('d/m/Y H:i', strtotime($c['start_time'])) ?></td>
                    <td class="px-4 py-4 text-slate-600"><?= date('d/m/Y H:i', strtotime($c['end_time'])) ?></td>
                    <td class="px-4 py-4"><?= $statusHtml ?></td>
                    <td class="px-4 py-4 text-right space-x-3">
                        <a href="flash_sale_edit.php?id=<?= $c['id'] ?>" class="text-blue-600 hover:underline text-sm font-medium">Chi tiết & Cấu hình</a>
                        <form method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa chiến dịch này không? Tất cả sản phẩm trong chiến dịch sẽ bị xóa.');">
                            <input type="hidden" name="action" value="delete"/>
                            <input type="hidden" name="id" value="<?= $c['id'] ?>"/>
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
