<?php
// admin/flash_sale_edit.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/FlashSale.php';
require_once __DIR__ . '/../../app/Models/Product.php';

requireLogin('admin/index.php');
requirePermission('marketing');

$id = (int)get('id', 0);
$campaign = null;
$items = [];
$error = '';

if ($id > 0) {
    $campaign = FlashSale::getById($id);
    if (!$campaign) {
        setFlash('error', 'Không tìm thấy chiến dịch!');
        redirect('flash_sales.php');
    }
    $items = FlashSale::getItems($id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    
    // Lưu thông tin chiến dịch
    if ($action === 'save_campaign') {
        $data = [
            'name' => post('name'),
            'start_time' => post('start_time'),
            'end_time' => post('end_time'),
            'is_active' => (int)post('is_active', 0)
        ];
        
        if (strtotime($data['end_time']) <= strtotime($data['start_time'])) {
            $error = 'Thời gian kết thúc phải lớn hơn thời gian bắt đầu!';
        } else {
            if ($id > 0) {
                FlashSale::update($id, $data);
                if ($data['is_active']) {
                    FlashSale::syncCache($id); // Kích hoạt -> Đồng bộ kho ảo
                }
                setFlash('success', 'Đã lưu cấu hình chiến dịch!');
                redirect("flash_sale_edit.php?id=$id");
            } else {
                $newId = FlashSale::create($data);
                setFlash('success', 'Đã tạo chiến dịch mới, vui lòng thêm sản phẩm!');
                redirect("flash_sale_edit.php?id=$newId");
            }
        }
    }
    
    // Thêm sản phẩm vào chiến dịch
    if ($action === 'add_item' && $id > 0) {
        $variantColor   = trim(post('variant_color', '')) ?: null;
        $variantStorage = trim(post('variant_storage', '')) ?: null;
        $data = [
            'product_id'      => (int)post('product_id'),
            'variant_color'   => $variantColor,
            'variant_storage' => $variantStorage,
            'flash_price'     => (int)str_replace('.', '', post('flash_price')),
            'stock_total'     => (int)post('stock_total'),
            'limit_per_user'  => (int)post('limit_per_user', 1)
        ];
        FlashSale::addItem($id, $data);
        if ($campaign['is_active']) {
            FlashSale::syncCache($id); // Cập nhật lại kho ảo nếu đang active
        }
        setFlash('success', 'Đã thêm sản phẩm vào chiến dịch!');
        redirect("flash_sale_edit.php?id=$id");
    }
    
    // Xóa sản phẩm khỏi chiến dịch
    if ($action === 'delete_item' && $id > 0) {
        $itemId = (int)post('item_id');
        FlashSale::deleteItem($itemId);
        setFlash('success', 'Đã xóa sản phẩm khỏi chiến dịch!');
        redirect("flash_sale_edit.php?id=$id");
    }
    
    // Sync Cache (thủ công)
    if ($action === 'sync_cache' && $id > 0) {
        FlashSale::syncCache($id);
        setFlash('success', 'Đã đồng bộ tồn kho ảo (Virtual Cache) thành công!');
        redirect("flash_sale_edit.php?id=$id");
    }
}

// Lấy danh sách sản phẩm để chọn (dành cho combobox)
// Trong thực tế nên dùng AJAX search, ở đây dùng select cơ bản cho đơn giản hoặc load all nhẹ.
$allProducts = DB::query("SELECT id, name, price FROM products WHERE is_active = 1 ORDER BY name ASC");

$pageTitle = ($id > 0 ? 'Chi tiết Chiến dịch' : 'Tạo Chiến dịch') . ' | Admin';
$currentPage = 'flash_sale_edit';
require_once __DIR__ . '/includes/header.php';
?>

<div class="space-y-6">
    <!-- Nút quay lại -->
    <a href="flash_sales.php" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Quay lại danh sách
    </a>

    <?php if ($error): ?>
    <div class="px-4 py-3 rounded-xl shadow-sm text-sm font-bold bg-red-100 text-red-700 border border-red-200">
        <?= e($error) ?>
    </div>
    <?php endif; ?>

    <!-- STEP 1: Cấu hình chiến dịch -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <h2 class="font-bold text-slate-800">1. Cấu hình Chiến dịch</h2>
            <?php if ($id > 0 && $campaign['is_active']): ?>
                <span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span> Đang kích hoạt
                </span>
            <?php endif; ?>
        </div>
        <div class="p-6">
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <input type="hidden" name="action" value="save_campaign"/>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tên chiến dịch</label>
                    <input type="text" name="name" required value="<?= $campaign ? e($campaign['name']) : '' ?>" 
                           placeholder="VD: Hè rực rỡ - Săn Deal Công Nghệ"
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"/>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Thời gian bắt đầu</label>
                    <input type="datetime-local" name="start_time" required value="<?= $campaign ? date('Y-m-d\TH:i', strtotime($campaign['start_time'])) : date('Y-m-d\TH:i') ?>" 
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"/>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Thời gian kết thúc</label>
                    <input type="datetime-local" name="end_time" required value="<?= $campaign ? date('Y-m-d\TH:i', strtotime($campaign['end_time'])) : date('Y-m-d\TH:i', strtotime('+3 hours')) ?>" 
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"/>
                </div>

                <div class="md:col-span-2 flex items-center gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <input type="checkbox" name="is_active" value="1" id="is_active" <?= ($campaign && $campaign['is_active']) ? 'checked' : '' ?>
                           class="w-5 h-5 text-red-600 rounded focus:ring-red-500 border-slate-300"/>
                    <div>
                        <label for="is_active" class="font-bold text-slate-800 cursor-pointer">Kích hoạt chiến dịch</label>
                        <p class="text-xs text-slate-500">Hệ thống sẽ tự động hiển thị đếm ngược trên trang chủ nếu thời gian hợp lệ. Kho ảo sẽ được đồng bộ ngay lập tức.</p>
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-8 rounded-xl shadow-lg transition-colors">
                        Lưu Cấu Hình
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- STEP 2: Thêm sản phẩm (Chỉ hiện khi đã tạo campaign) -->
    <?php if ($id > 0): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <h2 class="font-bold text-slate-800">2. Sản phẩm trong Khung giờ vàng</h2>
            <form method="POST">
                <input type="hidden" name="action" value="sync_cache"/>
                <button type="submit" class="text-sm font-bold text-slate-600 bg-slate-200 hover:bg-slate-300 px-4 py-1.5 rounded-lg transition flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">sync</span> Đồng bộ Kho Ảo
                </button>
            </form>
        </div>
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <form method="POST" class="space-y-4" id="add-item-form">
                <input type="hidden" name="action" value="add_item"/>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Chọn sản phẩm</label>
                        <select name="product_id" id="fs-product-select" required class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500" onchange="loadVariants(this.value)">
                            <option value="">-- Chọn điện thoại --</option>
                            <?php foreach($allProducts as $p): ?>
                                <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>"><?= e($p['name']) ?> (Gốc: <?= formatPrice($p['price']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Variant selectors (ẩn ban đầu, hiện sau khi chọn sản phẩm) -->
                    <div id="variant-selector" class="md:col-span-2 hidden">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <p class="text-xs font-bold text-blue-700 uppercase mb-3 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">tune</span>
                                Chọn biến thể áp dụng Flash Sale
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Màu sắc</label>
                                    <select name="variant_color" id="fs-color-select" class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500" onchange="updateVariantPrice()">
                                        <option value="">-- Tất cả màu --</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Dung lượng</label>
                                    <select name="variant_storage" id="fs-storage-select" class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500" onchange="updateVariantPrice()">
                                        <option value="">-- Tất cả dung lượng --</option>
                                    </select>
                                </div>
                            </div>
                            <p id="variant-price-hint" class="text-xs text-slate-500 mt-2">Giá biến thể: <span id="variant-actual-price" class="font-bold text-slate-800">—</span></p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Giá Flash Sale (VNĐ)</label>
                        <input type="number" name="flash_price" id="fs-flash-price" required min="0" placeholder="VD: 25000000"
                               class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Kho mở bán</label>
                        <input type="number" name="stock_total" required min="1" placeholder="Số lượng" value="10"
                               class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Giới hạn/User</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="limit_per_user" required min="1" value="1"
                                   class="w-full border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                            <button type="submit" class="bg-slate-800 text-white rounded-lg px-4 py-2 hover:bg-slate-700 transition whitespace-nowrap">Thêm</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-medium">Sản phẩm</th>
                        <th class="px-6 py-3 font-medium">Biến thể</th>
                        <th class="px-6 py-3 font-medium text-right">Giá gốc biến thể</th>
                        <th class="px-6 py-3 font-medium text-right text-red-600">Giá Sale</th>
                        <th class="px-6 py-3 font-medium text-center">Tiến độ</th>
                        <th class="px-6 py-3 font-medium text-center">Tồn kho Ảo</th>
                        <th class="px-6 py-3 font-medium text-center">Giới hạn</th>
                        <th class="px-6 py-3 font-medium text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(empty($items)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-400">Chưa có sản phẩm nào trong chiến dịch này.</td>
                    </tr>
                    <?php endif; ?>
                    <?php foreach($items as $i): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="<?= e(getImageUrl($i['product_thumb'])) ?>" class="w-10 h-10 object-contain rounded-lg bg-slate-100 p-1"/>
                                <span class="font-bold text-slate-800 line-clamp-1"><?= e($i['product_name']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php 
                                $variantLabel = [];
                                if (!empty($i['variant_color']))   $variantLabel[] = $i['variant_color'];
                                if (!empty($i['variant_storage'])) $variantLabel[] = $i['variant_storage'];
                                $labelStr = !empty($variantLabel) ? implode(' / ', $variantLabel) : 'Tất cả biến thể';
                                $badgeClass = !empty($variantLabel) ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500';
                            ?>
                            <span class="inline-block px-2 py-1 rounded-lg text-xs font-bold <?= $badgeClass ?>"><?= e($labelStr) ?></span>
                        </td>
                        <td class="px-6 py-4 text-right text-slate-500 line-through"><?= formatPrice($i['original_price']) ?></td>
                        <td class="px-6 py-4 text-right font-black text-red-600 text-base"><?= formatPrice($i['flash_price']) ?></td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <span class="text-xs font-bold text-slate-600"><?= $i['stock_sold'] ?> / <?= $i['stock_total'] ?></span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-1.5 mt-1">
                                <?php $pct = $i['stock_total'] > 0 ? min(100, round(($i['stock_sold'] / $i['stock_total']) * 100)) : 0; ?>
                                <div class="bg-red-500 h-1.5 rounded-full" style="width: <?= $pct ?>%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 font-bold rounded-lg text-xs">
                                <?= $i['current_cache_stock'] ?? 'Chưa Sync' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-slate-600"><?= $i['limit_per_user'] ?>/user</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" onsubmit="return confirm('Xóa sản phẩm khỏi Flash Sale?');">
                                <input type="hidden" name="action" value="delete_item"/>
                                <input type="hidden" name="item_id" value="<?= $i['id'] ?>"/>
                                <button type="submit" class="text-red-500 hover:text-red-700 material-symbols-outlined text-lg">delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>


<script>
let variantData = { colors: [], storages: [], price_map: {} };
const SITE_URL = '<?= SITE_URL ?>';

function formatVND(n) {
    return new Intl.NumberFormat('vi-VN').format(n) + 'đ';
}

async function loadVariants(productId) {
    const selector = document.getElementById('variant-selector');
    const colorSel = document.getElementById('fs-color-select');
    const storageSel = document.getElementById('fs-storage-select');

    // Reset
    colorSel.innerHTML   = '<option value="">-- Tất cả màu --</option>';
    storageSel.innerHTML = '<option value="">-- Tất cả dung lượng --</option>';
    document.getElementById('variant-actual-price').textContent = '—';

    if (!productId) { selector.classList.add('hidden'); return; }

    try {
        const res  = await fetch(`${SITE_URL}/api/get_product_variants.php?product_id=${productId}`);
        const data = await res.json();
        if (!data.success) { selector.classList.add('hidden'); return; }

        variantData = data;

        data.colors.forEach(c => {
            const opt = document.createElement('option');
            opt.value = opt.textContent = c;
            colorSel.appendChild(opt);
        });
        data.storages.forEach(s => {
            const opt = document.createElement('option');
            opt.value = opt.textContent = s;
            storageSel.appendChild(opt);
        });

        selector.classList.remove('hidden');
        updateVariantPrice();
    } catch(e) {
        selector.classList.add('hidden');
    }
}

function updateVariantPrice() {
    const color   = document.getElementById('fs-color-select').value;
    const storage = document.getElementById('fs-storage-select').value;
    const key     = (color || '') + '|' + (storage || '');

    const priceEl = document.getElementById('variant-actual-price');

    if (!color && !storage) {
        priceEl.textContent = 'Áp dụng tất cả biến thể';
        return;
    }

    // Tìm giá khớp
    const price = variantData.price_map[key];
    if (price !== undefined) {
        priceEl.textContent = formatVND(price);
    } else {
        // Tìm gần đúng (chỉ match một vế)
        let found = null;
        for (const [k, v] of Object.entries(variantData.price_map)) {
            const [c, s] = k.split('|');
            if ((color && c === color) || (storage && s === storage)) {
                found = v; break;
            }
        }
        priceEl.textContent = found ? '~' + formatVND(found) : 'Không tìm thấy biến thể';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
