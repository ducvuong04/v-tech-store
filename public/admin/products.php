<?php
// admin/products.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Product.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    if ($action === 'toggle_active') {
        $id = (int)post('id');
        $status = (int)post('status');
        DB::execute("UPDATE products SET is_active = ? WHERE id = ?", [$status, $id]);
        setFlash('success', 'Đã cập nhật trạng thái sản phẩm!');
        redirect('products.php');
    }
}

$q = get('q');
$page = max(1, (int)get('page', 1));
$result = Product::getAllAdmin($page, $q);

$pageTitle = 'Quản lý Sản phẩm | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <form method="GET" class="flex gap-2 w-full max-w-sm">
            <input type="text" name="q" placeholder="Tìm kiếm sản phẩm..." value="<?= e($q) ?>"
                   class="flex-1 border-slate-200 rounded-lg text-sm px-4 py-2 focus:ring-red-500 focus:border-red-500"/>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-700">Tìm</button>
        </form>
        <a href="product_edit.php" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-red-700">
            <span class="material-symbols-outlined text-[18px]">add</span> Thêm sản phẩm mới
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg w-16">ID</th>
                    <th class="px-4 py-3 font-medium">Sản phẩm</th>
                    <th class="px-4 py-3 font-medium">Danh mục</th>
                    <th class="px-4 py-3 font-medium">Giá bán</th>
                    <th class="px-4 py-3 font-medium">Kho</th>
                    <th class="px-4 py-3 font-medium text-center">Đang bán</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach($result['products'] as $p): ?>
                <tr class="hover:bg-slate-50/50">
                    <td class="px-4 py-4 text-slate-500">#<?= $p['id'] ?></td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3">
                            <img src="<?= e(getImageUrl($p['thumbnail'])) ?>" class="w-10 h-10 object-contain bg-slate-100 rounded-lg p-1"/>
                            <span class="font-bold text-slate-800"><?= e($p['name']) ?></span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-slate-600"><?= e($p['category_name']) ?></td>
                    <td class="px-4 py-4 font-medium text-red-600"><?= formatPrice($p['price']) ?></td>
                    <td class="px-4 py-4 text-slate-600"><?= $p['stock'] ?></td>
                    <td class="px-4 py-4 text-center">
                        <form method="POST" class="inline-block">
                            <input type="hidden" name="action" value="toggle_active"/>
                            <input type="hidden" name="id" value="<?= $p['id'] ?>"/>
                            <input type="hidden" name="status" value="<?= $p['is_active'] ? '0' : '1' ?>"/>
                            <button type="submit" class="w-10 h-5 rounded-full relative transition-colors focus:outline-none <?= $p['is_active'] ? 'bg-green-500' : 'bg-slate-300' ?>">
                                <span class="absolute top-0.5 left-0.5 bg-white w-4 h-4 rounded-full transition-transform <?= $p['is_active'] ? 'translate-x-5' : '' ?>"></span>
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-4 text-right">
                        <a href="product_edit.php?id=<?= $p['id'] ?>" class="text-blue-600 hover:underline mr-3 text-sm">Sửa</a>
                        <a href="<?= SITE_URL ?>/product.php?id=<?= $p['id'] ?>" target="_blank" class="text-slate-500 hover:text-slate-800 material-symbols-outlined text-[18px] align-middle">open_in_new</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($result['pager']['totalPages'] > 1): ?>
    <div class="flex justify-center gap-2 mt-6">
        <?php for ($i=1; $i<=$result['pager']['totalPages']; $i++): ?>
        <a href="?page=<?= $i ?>&q=<?= e($q) ?>" class="w-8 h-8 flex items-center justify-center rounded border <?= $i===$result['pager']['page']?'bg-slate-800 text-white border-slate-800':'border-slate-200 text-slate-500 hover:bg-slate-100' ?> text-sm font-medium">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
