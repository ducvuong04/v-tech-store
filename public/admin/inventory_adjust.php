<?php
// admin/inventory_adjust.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Inventory.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)post('product_id');
    $adjType = post('adj_type'); // 'add' or 'subtract'
    $qty = (int)post('quantity');
    $reason = post('reason');
    
    if ($productId > 0 && $qty > 0 && in_array($adjType, ['add', 'subtract'])) {
        $qtyChange = $adjType === 'add' ? $qty : -$qty;
        Inventory::addAdjustment($productId, $qtyChange, $reason, currentUser()['id'] ?? null);
        setFlash('success', 'Đã điều chỉnh kho thành công!');
        redirect('inventory.php');
    } else {
        setFlash('error', 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.');
    }
}

// Lấy danh sách sản phẩm cho select
$products = DB::query("SELECT id, name, sku, stock FROM products WHERE is_active = 1 ORDER BY name ASC");

$pageTitle = 'Điều chuyển & Chỉnh lý Kho | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-slate-600">sync_alt</span> Phiếu điều chỉnh kho
        </h2>
        <a href="inventory.php" class="text-sm text-slate-500 hover:text-slate-800">Quay lại</a>
    </div>

    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Sản phẩm <span class="text-red-500">*</span></label>
            <select name="product_id" required class="w-full border-slate-200 rounded-lg focus:ring-slate-500 focus:border-slate-500 p-2.5 text-sm">
                <option value="">-- Chọn sản phẩm --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= e($p['name']) ?> <?= $p['sku'] ? '('.e($p['sku']).')' : '' ?> - Tồn hiện tại: <?= $p['stock'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Loại điều chỉnh <span class="text-red-500">*</span></label>
                <div class="flex gap-4 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="adj_type" value="subtract" checked class="text-red-600 focus:ring-red-600">
                        <span class="text-sm font-medium text-red-600">Trừ kho (Hư hỏng, thất thoát...)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="adj_type" value="add" class="text-green-600 focus:ring-green-600">
                        <span class="text-sm font-medium text-green-600">Cộng kho (Dư thừa kiểm kho)</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Số lượng <span class="text-red-500">*</span></label>
                <input type="number" name="quantity" min="1" required class="w-full border-slate-200 rounded-lg focus:ring-slate-500 focus:border-slate-500 p-2.5 text-sm" placeholder="Ví dụ: 1"/>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Lý do điều chỉnh <span class="text-red-500">*</span></label>
            <input type="text" name="reason" required class="w-full border-slate-200 rounded-lg focus:ring-slate-500 focus:border-slate-500 p-2.5 text-sm" placeholder="VD: Hàng trưng bày (demo), hư hỏng do vận chuyển, trả hàng NSX..."/>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="inventory.php" class="px-6 py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Hủy</a>
            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-slate-800 hover:bg-slate-900 rounded-lg transition-colors shadow-sm">
                Xác nhận Điều chỉnh
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
