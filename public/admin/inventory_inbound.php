<?php
// admin/inventory_inbound.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Inventory.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)post('product_id');
    $variantId = (int)post('variant_id');
    $qty = (int)post('quantity');
    $invoiceNo = post('invoice_no');
    $supplier = post('supplier');
    $importPrice = (float)post('import_price');
    $location = post('location');
    
    if ($productId > 0 && $qty > 0) {
        $vId = $variantId > 0 ? $variantId : null;
        Inventory::addInbound($productId, $qty, $invoiceNo, $supplier, $importPrice, $location, currentUser()['id'] ?? null, $vId);
        setFlash('success', 'Đã nhập kho thành công!');
        redirect('inventory.php');
    } else {
        setFlash('error', 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.');
    }
}

// Lấy danh sách sản phẩm cho select
$products = DB::query("SELECT id, name, sku FROM products WHERE is_active = 1 ORDER BY name ASC");

$pageTitle = 'Nhập kho | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-green-600">add_box</span> Phiếu nhập kho mới
        </h2>
        <a href="inventory.php" class="text-sm text-slate-500 hover:text-slate-800">Quay lại</a>
    </div>

    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Sản phẩm <span class="text-red-500">*</span></label>
            <select name="product_id" id="product_id" onchange="fetchVariants(this.value)" required class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm">
                <option value="">-- Chọn sản phẩm --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= e($p['name']) ?> <?= $p['sku'] ? '('.e($p['sku']).')' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="variant_container" class="hidden">
            <label class="block text-sm font-bold text-slate-700 mb-1">Phân loại hàng <span class="text-red-500">*</span></label>
            <select name="variant_id" id="variant_id" class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm">
                <option value="">-- Không có phân loại --</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Số lượng nhập <span class="text-red-500">*</span></label>
                <input type="number" name="quantity" min="1" required class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm" placeholder="Ví dụ: 50"/>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Giá nhập (VNĐ)</label>
                <input type="number" name="import_price" min="0" class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm" placeholder="Ví dụ: 15000000"/>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Số hoá đơn nhập</label>
                <input type="text" name="invoice_no" class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm" placeholder="VD: HDN-2023-001"/>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nhà cung cấp</label>
                <input type="text" name="supplier" class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm" placeholder="VD: Apple Vietnam, FPT..."/>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Vị trí lưu kho (Location)</label>
            <input type="text" name="location" class="w-full border-slate-200 rounded-lg focus:ring-green-500 focus:border-green-500 p-2.5 text-sm" placeholder="VD: Kệ A - Tầng 2"/>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="inventory.php" class="px-6 py-2.5 text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors">Hủy</a>
            <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors shadow-sm shadow-green-600/30">
                Xác nhận Nhập kho
            </button>
        </div>
    </form>
</div>

<script>
async function fetchVariants(productId) {
    const container = document.getElementById('variant_container');
    const select = document.getElementById('variant_id');
    
    if (!productId) {
        container.classList.add('hidden');
        select.innerHTML = '<option value="">-- Không có phân loại --</option>';
        select.removeAttribute('required');
        return;
    }

    try {
        const res = await fetch(`api_get_variants.php?product_id=${productId}`);
        const data = await res.json();
        
        if (data.success && data.variants.length > 0) {
            container.classList.remove('hidden');
            select.setAttribute('required', 'true');
            let html = '<option value="">-- Chọn phân loại nhập kho --</option>';
            data.variants.forEach(v => {
                html += `<option value="${v.id}">${v.label} (Tồn hiện tại: ${v.stock})</option>`;
            });
            select.innerHTML = html;
        } else {
            container.classList.add('hidden');
            select.innerHTML = '<option value="">-- Không có phân loại --</option>';
            select.removeAttribute('required');
        }
    } catch (e) {
        console.error(e);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
