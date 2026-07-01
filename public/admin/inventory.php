<?php
// admin/inventory.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Inventory.php';

$q = get('q');
$low_stock = get('low_stock');
$page = max(1, (int)get('page', 1));

$filters = ['q' => $q, 'low_stock' => $low_stock];
$result = Inventory::getOverview($page, $filters);

$pageTitle = 'Tổng quan Kho hàng | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-6 flex gap-4">
    <a href="inventory.php" class="px-4 py-2 <?= !$low_stock ? 'bg-slate-800 text-white font-bold' : 'bg-white text-slate-600 hover:bg-slate-50' ?> rounded-lg shadow-sm text-sm border border-slate-200">
        Tất cả sản phẩm
    </a>
    <a href="inventory.php?low_stock=1" class="px-4 py-2 <?= $low_stock ? 'bg-red-600 text-white font-bold' : 'bg-white text-slate-600 hover:bg-slate-50' ?> rounded-lg shadow-sm text-sm border border-slate-200 flex items-center gap-2">
        <span class="material-symbols-outlined text-[18px]">warning</span> Cảnh báo sắp hết
    </a>
    <a href="inventory_logs.php" class="px-4 py-2 bg-white text-slate-600 hover:bg-slate-50 rounded-lg shadow-sm text-sm border border-slate-200 flex items-center gap-2 ml-auto">
        <span class="material-symbols-outlined text-[18px]">history</span> Lịch sử biến động
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <form method="GET" class="flex gap-2 w-full max-w-sm">
            <?php if ($low_stock): ?><input type="hidden" name="low_stock" value="1"/><?php endif; ?>
            <input type="text" name="q" placeholder="Tìm theo SKU, tên sản phẩm..." value="<?= e($q) ?>"
                   class="flex-1 border-slate-200 rounded-lg text-sm px-4 py-2 focus:ring-red-500 focus:border-red-500"/>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-700">Tìm</button>
        </form>
        <div class="flex gap-2">
            <a href="inventory_adjust.php" class="bg-slate-100 text-slate-800 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-slate-200 border border-slate-200">
                <span class="material-symbols-outlined text-[18px]">sync_alt</span> Điều chuyển
            </a>
            <a href="inventory_inbound.php" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-green-700">
                <span class="material-symbols-outlined text-[18px]">add_box</span> Nhập hàng
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg">Sản phẩm</th>
                    <th class="px-4 py-3 font-medium">SKU</th>
                    <th class="px-4 py-3 font-medium text-right">Tồn vật lý</th>
                    <th class="px-4 py-3 font-medium text-right text-amber-600">Đang giữ</th>
                    <th class="px-4 py-3 font-medium text-right text-green-600">Có thể bán</th>
                    <th class="px-4 py-3 font-medium text-center">ĐVT</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg text-center">Trạng thái</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($result['products'])): ?>
                <tr><td colspan="7" class="text-center py-8 text-slate-500">Không tìm thấy sản phẩm nào.</td></tr>
                <?php endif; ?>
                <?php foreach($result['products'] as $p): 
                    $isLowStock = $p['available_stock'] <= $p['low_stock_threshold'];
                ?>
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3">
                            <img src="<?= e(getImageUrl($p['thumbnail'])) ?>" class="w-10 h-10 object-contain bg-slate-100 rounded-lg p-1" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'"/>
                            <a href="product_edit.php?id=<?= $p['id'] ?>" class="font-bold text-slate-800 hover:text-blue-600"><?= e($p['name']) ?></a>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-slate-600 font-mono text-xs"><?= e($p['sku'] ?? 'N/A') ?></td>
                    <td class="px-4 py-4 font-bold text-slate-800 text-right"><?= $p['stock'] ?></td>
                    <td class="px-4 py-4 text-amber-600 text-right"><?= $p['reserved_stock'] ?></td>
                    <td class="px-4 py-4 font-bold text-green-600 text-right"><?= $p['available_stock'] ?></td>
                    <td class="px-4 py-4 text-center text-slate-500"><?= e($p['unit']) ?></td>
                    <td class="px-4 py-4 text-center">
                        <?php if ($p['available_stock'] <= 0): ?>
                            <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded-md">Hết hàng</span>
                        <?php elseif ($isLowStock): ?>
                            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-1 rounded-md">Sắp hết</span>
                        <?php else: ?>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-md">Còn hàng</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (!empty($p['variants'])): ?>
                <tr class="bg-slate-50/30">
                    <td colspan="7" class="px-4 py-3 pb-4 pl-16 border-b border-slate-100">
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                            <?php foreach ($p['variants'] as $v): ?>
                            <div class="bg-white border <?= $v['stock'] <= 0 ? 'border-red-200 bg-red-50/30' : 'border-slate-200' ?> rounded-lg p-3 text-sm flex justify-between items-center shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex flex-col">
                                    <span class="font-bold text-slate-700"><?= e($v['color_name'] ?: 'Mặc định') ?></span>
                                    <span class="text-xs text-slate-500"><?= e($v['storage_name'] ?: 'Mặc định') ?></span>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Tồn kho</span>
                                    <span class="font-black text-base <?= $v['stock'] > 0 ? 'text-green-600' : 'text-red-600' ?>"><?= $v['stock'] ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($result['pager']['totalPages'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($i=1; $i<=$result['pager']['totalPages']; $i++): ?>
        <a href="?page=<?= $i ?>&q=<?= e($q) ?><?= $low_stock ? '&low_stock=1' : '' ?>" class="w-8 h-8 flex items-center justify-center rounded border <?= $i===$result['pager']['page']?'bg-slate-800 text-white border-slate-800':'border-slate-200 text-slate-500 hover:bg-slate-100' ?> text-sm font-medium">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
