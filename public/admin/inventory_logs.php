<?php
// admin/inventory_logs.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Inventory.php';

$product_id = (int)get('product_id');
$type = get('type');
$page = max(1, (int)get('page', 1));

$filters = [];
if ($product_id > 0) $filters['product_id'] = $product_id;
if ($type) $filters['type'] = $type;

$result = Inventory::getLogs($page, $filters);

// Fetch products for filter dropdown
$products = DB::query("SELECT id, name, sku FROM products ORDER BY name ASC");

$pageTitle = 'Lịch sử biến động kho | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';

function getTypeBadge(string $type): string {
    return match($type) {
        'inbound'    => '<span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-md flex items-center gap-1 w-max"><span class="material-symbols-outlined text-[14px]">download</span> Nhập kho</span>',
        'sale'       => '<span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-md flex items-center gap-1 w-max"><span class="material-symbols-outlined text-[14px]">shopping_cart</span> Bán hàng</span>',
        'adjustment' => '<span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-1 rounded-md flex items-center gap-1 w-max"><span class="material-symbols-outlined text-[14px]">sync_alt</span> Điều chỉnh</span>',
        'return'     => '<span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-1 rounded-md flex items-center gap-1 w-max"><span class="material-symbols-outlined text-[14px]">assignment_return</span> Trả hàng</span>',
        default      => '<span class="bg-slate-100 text-slate-700 text-xs font-bold px-2 py-1 rounded-md">Khác</span>'
    };
}
?>

<div class="mb-6">
    <a href="inventory.php" class="text-sm text-slate-500 hover:text-slate-800 flex items-center gap-1">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Quay lại Tổng quan Kho
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-slate-800">Lịch sử Audit Log</h2>
        <form method="GET" class="flex gap-3">
            <select name="type" class="border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-slate-500 focus:border-slate-500">
                <option value="">Tất cả thao tác</option>
                <option value="inbound" <?= $type==='inbound'?'selected':'' ?>>Nhập kho</option>
                <option value="sale" <?= $type==='sale'?'selected':'' ?>>Bán hàng</option>
                <option value="adjustment" <?= $type==='adjustment'?'selected':'' ?>>Điều chỉnh</option>
                <option value="return" <?= $type==='return'?'selected':'' ?>>Trả hàng</option>
            </select>
            <select name="product_id" class="border-slate-200 rounded-lg text-sm px-3 py-2 focus:ring-slate-500 focus:border-slate-500 max-w-[200px]">
                <option value="">Tất cả sản phẩm</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $product_id===$p['id']?'selected':'' ?>>
                        <?= e($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-700">Lọc</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg">Thời gian</th>
                    <th class="px-4 py-3 font-medium">Loại</th>
                    <th class="px-4 py-3 font-medium">Sản phẩm</th>
                    <th class="px-4 py-3 font-medium text-center">Thay đổi</th>
                    <th class="px-4 py-3 font-medium">Lý do / Tham chiếu</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg">Người thực hiện</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($result['logs'])): ?>
                <tr><td colspan="6" class="text-center py-8 text-slate-500">Không có dữ liệu lịch sử.</td></tr>
                <?php endif; ?>
                <?php foreach($result['logs'] as $log): ?>
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-4 text-slate-500"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                    <td class="px-4 py-4"><?= getTypeBadge($log['type']) ?></td>
                    <td class="px-4 py-4">
                        <div class="font-bold text-slate-800"><?= e($log['product_name']) ?></div>
                        <div class="text-xs text-slate-500 font-mono">SKU: <?= e($log['sku'] ?? 'N/A') ?></div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="font-bold <?= $log['quantity_change'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $log['quantity_change'] > 0 ? '+'.$log['quantity_change'] : $log['quantity_change'] ?>
                        </span>
                    </td>
                    <td class="px-4 py-4">
                        <?php if ($log['reason']): ?>
                            <div class="text-slate-800"><?= e($log['reason']) ?></div>
                        <?php endif; ?>
                        <?php if ($log['reference_no']): ?>
                            <div class="text-xs text-slate-500">Tham chiếu: <?= e($log['reference_no']) ?></div>
                        <?php endif; ?>
                        <?php if ($log['import_price'] && $log['type'] === 'inbound'): ?>
                            <div class="text-xs text-blue-600 font-medium">Giá nhập: <?= formatPrice($log['import_price']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-4 text-slate-600">
                        <?= $log['created_by'] ? e($log['first_name'] . ' ' . $log['last_name']) : 'Hệ thống' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($result['pager']['totalPages'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($i=1; $i<=$result['pager']['totalPages']; $i++): ?>
        <a href="?page=<?= $i ?>&type=<?= urlencode($type) ?>&product_id=<?= $product_id ?>" class="w-8 h-8 flex items-center justify-center rounded border <?= $i===$result['pager']['page']?'bg-slate-800 text-white border-slate-800':'border-slate-200 text-slate-500 hover:bg-slate-100' ?> text-sm font-medium">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
