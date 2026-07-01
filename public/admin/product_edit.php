<?php
// admin/product_edit.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/Product.php';

$id = (int)get('id');
$product = $id > 0 ? Product::getById($id) : null;

// Nếu có ID nhưng không tìm thấy sản phẩm
if ($id > 0 && !$product) {
    setFlash('error', 'Không tìm thấy sản phẩm!');
    redirect('products.php');
}

// Khởi tạo dữ liệu mặc định cho sản phẩm mới
if (!$product) {
    $product = [
        'id'              => 0,
        'name'            => '',
        'category_id'     => 1,
        'brand'           => '',
        'description'     => '',
        'price'           => 0,
        'original_price'  => 0,
        'stock'           => 100,
        'thumbnail'       => '',
        'images'          => '[]',
        'colors'          => '[]',
        'storage_options' => '[]',
        'is_featured'     => 0,
        'is_active'       => 1,
        'low_stock_threshold' => 5
    ];
}

$categories = DB::query("SELECT * FROM categories");
require_once __DIR__ . '/../../app/Models/Brand.php';
$brandsList = Brand::getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 0. Xử lý Upload Ảnh (Thumbnail & Gallery)
    $thumbnail = post('thumbnail');
    if (!empty($_FILES['thumbnail_file']['name'])) {
        $uploadedPath = uploadImage($_FILES['thumbnail_file']);
        if ($uploadedPath) $thumbnail = $uploadedPath;
    }

    $gallery = post('gallery', []);
    // Xử lý upload thêm ảnh cho gallery
    if (!empty($_FILES['gallery_files']['name'][0])) {
        foreach ($_FILES['gallery_files']['tmp_name'] as $key => $tmpName) {
            $fileData = [
                'name'     => $_FILES['gallery_files']['name'][$key],
                'type'     => $_FILES['gallery_files']['type'][$key],
                'tmp_name' => $tmpName,
                'error'    => $_FILES['gallery_files']['error'][$key],
                'size'     => $_FILES['gallery_files']['size'][$key]
            ];
            $uploadedPath = uploadImage($fileData);
            if ($uploadedPath) {
                $gallery[] = $uploadedPath;
            }
        }
    }
    $gallery = array_filter($gallery); // Bỏ các ô trống

    // 2. Xử lý Màu sắc
    $colors = [];
    $colorNames          = post('color_name', []);
    $colorImgs           = post('color_img', []);
    $colorMods           = post('color_modifier', []);
    $colorStocks         = post('color_in_stock', []);
    $colorPrices         = post('color_price', []);
    $colorOriginalPrices = post('color_original_price', []);

    foreach ($colorNames as $index => $name) {
        if (trim($name) === '') continue;
        
        $imgUrl = $colorImgs[$index] ?? '';

        // Xử lý upload ảnh cho từng màu
        if (!empty($_FILES['color_file']['name'][$index])) {
            $fileData = [
                'name'     => $_FILES['color_file']['name'][$index],
                'type'     => $_FILES['color_file']['type'][$index],
                'tmp_name' => $_FILES['color_file']['tmp_name'][$index],
                'error'    => $_FILES['color_file']['error'][$index],
                'size'     => $_FILES['color_file']['size'][$index]
            ];
            $uploadedPath = uploadImage($fileData);
            if ($uploadedPath) {
                $imgUrl = $uploadedPath;
            }
        }

        $colors[] = [
            'name'           => $name,
            'img_url'        => $imgUrl,
            'price'          => (isset($colorPrices[$index]) && $colorPrices[$index] !== '') ? (float)$colorPrices[$index] : null,
            'original_price' => (isset($colorOriginalPrices[$index]) && $colorOriginalPrices[$index] !== '') ? (float)$colorOriginalPrices[$index] : null,
            'price_modifier' => (float)($colorMods[$index] ?? 0),
            'in_stock'       => isset($colorStocks[$index]) ? true : false
        ];
    }

    // 3. Xử lý Dung lượng
    $storages = [];
    $storageNames          = post('storage_name', []);
    $storageMods           = post('storage_modifier', []);
    $storageStocks         = post('storage_in_stock', []);
    $storagePrices         = post('storage_price', []);
    $storageOriginalPrices = post('storage_original_price', []);

    foreach ($storageNames as $index => $name) {
        if (trim($name) === '') continue;
        $storages[] = [
            'name'           => $name,
            'price'          => (isset($storagePrices[$index]) && $storagePrices[$index] !== '') ? (float)$storagePrices[$index] : null,
            'original_price' => (isset($storageOriginalPrices[$index]) && $storageOriginalPrices[$index] !== '') ? (float)$storageOriginalPrices[$index] : null,
            'price_modifier' => (float)($storageMods[$index] ?? 0),
            'in_stock'       => isset($storageStocks[$index]) ? true : false
        ];
    }

    // 4. Xử lý Thông số kỹ thuật theo nhóm
    $specsGrouped = [];
    $sgGroupNames = post('sg_group_name', []);
    $sgKeys       = post('sg_key', []);   // [groupIdx][rowIdx] => key
    $sgVals       = post('sg_val', []);   // [groupIdx][rowIdx] => val

    foreach ($sgGroupNames as $gIdx => $gName) {
        if (trim($gName) === '') continue;
        $groupRows = [];
        if (isset($sgKeys[$gIdx]) && is_array($sgKeys[$gIdx])) {
            foreach ($sgKeys[$gIdx] as $rIdx => $rKey) {
                if (trim($rKey) === '') continue;
                $groupRows[$rKey] = $sgVals[$gIdx][$rIdx] ?? '';
            }
        }
        if (!empty($groupRows)) {
            $specsGrouped[$gName] = $groupRows;
        }
    }

    $data = [
        'name'           => post('name'),
        'category_id'    => (int)post('category_id'),
        'brand'          => post('brand'),
        'description'    => post('description'),
        'price'          => (float)post('price'),
        'original_price' => post('original_price') ? (float)post('original_price') : null,
        'stock'          => (int)post('stock'),
        'low_stock_threshold' => (int)post('low_stock_threshold', 5),
        'thumbnail'      => $thumbnail,
        'images'         => json_encode(array_values($gallery), JSON_UNESCAPED_UNICODE),
        'colors'         => json_encode($colors, JSON_UNESCAPED_UNICODE),
        'storage_options' => json_encode($storages, JSON_UNESCAPED_UNICODE),
        'specs_grouped'  => json_encode($specsGrouped, JSON_UNESCAPED_UNICODE),
        'is_featured'    => (int)post('is_featured', 0),
        'is_active'      => (int)post('is_active', 0)
    ];

    if ($id > 0) {
        try {
            Product::update($id, $data);
            setFlash('success', 'Đã cập nhật thông tin sản phẩm thành công!');
            redirect("product_edit.php?id=$id");
        } catch (Exception $e) {
            $error = "Cập nhật thất bại: " . $e->getMessage();
        }
    } else {
        try {
            $newId = Product::create($data);
            setFlash('success', 'Đã thêm sản phẩm mới thành công!');
            redirect("product_edit.php?id=$newId");
        } catch (Exception $e) {
            $error = "Thêm sản phẩm thất bại: " . $e->getMessage();
        }
    }
}

// Decode JSON data for display
$currentGallery      = decodeJson($product['images'] ?? '[]');
$currentColors       = decodeJson($product['colors'] ?? '[]');
$currentStorage      = decodeJson($product['storage_options'] ?? '[]');
$currentSpecsGrouped = isset($product['specs_grouped']) ? decodeJson($product['specs_grouped'], []) : [];

$pageTitle = ($id > 0 ? 'Chỉnh sửa' : 'Thêm mới') . ' sản phẩm | Admin';
require_once __DIR__ . '/includes/header.php';
?>

<div class="max-w-5xl mx-auto pb-20">
    <div class="flex items-center gap-4 mb-6">
        <a href="products.php" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-slate-200 text-slate-500 hover:text-slate-800 transition-colors">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h2 class="text-2xl font-black text-slate-800">
            <?= $id > 0 ? 'Cấu hình sản phẩm: ' . e($product['name']) : 'Thêm sản phẩm mới' ?>
        </h2>
    </div>

    <?php if (!empty($error)): ?>
    <div class="mb-6 px-4 py-3 rounded-xl shadow-sm text-sm font-bold bg-red-100 text-red-700 border border-red-200">
        <?= e($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-8">
        <!-- 1. THÔNG TIN CƠ BẢN -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">info</span> Thông tin cơ bản
                </h3>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-600 mb-2">Tên sản phẩm</label>
                    <input type="text" name="name" value="<?= e($product['name']) ?>" required
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"/>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2">Danh mục</label>
                    <select name="category_id" class="w-full border-slate-200 rounded-xl px-4 py-3">
                        <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2">Thương hiệu</label>
                    <select name="brand" class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500" required>
                        <option value="">-- Chọn thương hiệu --</option>
                        <?php foreach($brandsList as $b): ?>
                        <option value="<?= e($b['name']) ?>" <?= strcasecmp($b['name'], $product['brand']) === 0 ? 'selected' : '' ?>>
                            <?= e($b['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2">Giá bán (₫)</label>
                    <input type="number" name="price" value="<?= (float)$product['price'] ?>" required
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500 text-red-600 font-bold"/>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2">Giá niêm yết (₫)</label>
                    <input type="number" name="original_price" value="<?= (float)$product['original_price'] ?>"
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"/>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2" title="Số lượng sản phẩm thực tế trong kho">Tồn kho hiện tại</label>
                    <input type="number" name="stock" value="<?= (int)$product['stock'] ?>" required
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500 bg-orange-50"/>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2 text-red-600" title="Nếu Tồn kho < con số này thì sẽ báo động">Ngưỡng báo động tồn kho</label>
                    <input type="number" name="low_stock_threshold" value="<?= (int)($product['low_stock_threshold'] ?? 5) ?>" required
                           class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500 bg-red-50"/>
                </div>
            </div>
        </div>

        <!-- 2. HÌNH ẢNH & MÔ TẢ -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-slate-50 px-6 py-3 border-b border-slate-200">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">image</span> Hình ảnh & Mô tả
                </h3>
            </div>
            <div class="p-6 space-y-6">
                <!-- Thumbnail -->
                <div>
                    <label class="block text-sm font-bold text-slate-600 mb-2">Ảnh đại diện (Thumbnail)</label>
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <label class="block text-xs text-slate-500 mb-1">Tải ảnh lên từ máy</label>
                            <input type="file" name="thumbnail_file" id="thumbnail-file" accept="image/*"
                                   class="w-full text-xs border border-slate-200 rounded-lg p-2 bg-slate-50"/>
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs text-slate-500 mb-1">Hoặc nhập URL ảnh</label>
                            <input type="text" name="thumbnail" id="thumbnail-input" value="<?= e($product['thumbnail']) ?>"
                                   class="w-full border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500"
                                   placeholder="URL ảnh hoặc assets/images/..."/>
                        </div>
                        <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 shrink-0 overflow-hidden self-end">
                            <img id="thumb-preview" src="<?= e(getImageUrl($product['thumbnail'])) ?>" class="w-full h-full object-contain p-1" onerror="this.src='../assets/images/placeholder.jpg'"/>
                        </div>
                    </div>
                </div>

                <!-- Gallery -->
                <div id="gallery-manager">
                    <label class="block text-sm font-bold text-slate-600 mb-2">Ảnh mô tả (Góc cạnh khác)</label>
                    <div id="gallery-list" class="space-y-3">
                        <?php foreach($currentGallery as $img): ?>
                        <div class="flex gap-2 group">
                            <input type="text" name="gallery[]" value="<?= e($img) ?>" 
                                   class="flex-1 border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                            <button type="button" onclick="this.parentElement.remove()" class="p-2 text-slate-400 hover:text-red-600">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" onclick="addGalleryRow()" class="mt-3 text-sm font-bold text-blue-600 flex items-center gap-1 hover:underline">
                        <span class="material-symbols-outlined text-sm">add_circle</span> Thêm ô nhập URL
                    </button>
                    <div class="mt-4 pt-4 border-t border-dashed border-slate-200">
                        <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Hoặc tải nhiều ảnh cùng lúc</label>
                        <input type="file" name="gallery_files[]" multiple accept="image/*"
                               class="w-full text-sm border-2 border-dashed border-slate-200 rounded-xl px-4 py-6 text-slate-400 cursor-pointer hover:border-red-300 hover:bg-red-50/10 transition-all"/>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-sm font-bold text-slate-600 mb-2">Mô tả sản phẩm</label>
                    <textarea name="description" rows="5"
                              class="w-full border-slate-200 rounded-xl px-4 py-3 focus:ring-red-500 focus:border-red-500"><?= e($product['description']) ?></textarea>
                </div>
            </div>
        </div>

        <!-- 3. QUẢN LÝ BIẾN THỂ (MÀU SẮC & DUNG LƯỢNG) -->
        <div class="space-y-6">
            <!-- Màu sắc -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-50 px-6 py-3 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">palette</span> Quản lý Màu sắc
                    </h3>
                </div>
                <div class="p-4">
                    <table class="w-full text-sm">
                        <thead class="text-slate-500 text-left">
                            <tr>
                                <th class="pb-2 font-medium w-28">Tên màu</th>
                                <th class="pb-2 font-medium">Ảnh biến thể</th>
                                <th class="pb-2 font-medium">Giá bán (₫)</th>
                                <th class="pb-2 font-medium">Giá niêm yết (₫)</th>
                                <th class="pb-2 font-medium text-center">Bật/Tắt</th>
                                <th class="pb-2 w-8"></th>
                            </tr>
                        </thead>
                        <tbody id="color-list">
                            <?php foreach($currentColors as $idx => $c): ?>
                            <tr class="border-b border-slate-50 last:border-0">
                                <td class="py-3 pr-2 align-top">
                                    <input type="text" name="color_name[<?= $idx ?>]" value="<?= e($c['name']) ?>" placeholder="Tên màu"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
                                </td>
                                <td class="py-3 pr-2">
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded bg-slate-100 border border-slate-200 shrink-0 overflow-hidden">
                                                <img src="<?= e(getImageUrl($c['img_url']??'')) ?>" class="w-full h-full object-contain p-0.5" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'"/>
                                            </div>
                                            <input type="file" name="color_file[<?= $idx ?>]" accept="image/*"
                                                   class="flex-1 text-[10px] text-slate-400 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-100 file:text-slate-600 hover:file:bg-slate-200 cursor-pointer"/>
                                        </div>
                                        <input type="text" name="color_img[<?= $idx ?>]" value="<?= e($c['img_url']??'') ?>" placeholder="Hoặc nhập URL ảnh"
                                               class="w-full border-slate-200 rounded-lg px-2 py-1 text-[10px] text-slate-500"/>
                                    </div>
                                </td>
                                <td class="py-3 pr-2 align-top">
                                    <input type="number" name="color_price[<?= $idx ?>]"
                                           value="<?= (isset($c['price']) && $c['price'] !== null) ? (float)$c['price'] : '' ?>"
                                           placeholder="Để trống = tự động"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
                                </td>
                                <td class="py-3 pr-2 align-top">
                                    <input type="number" name="color_original_price[<?= $idx ?>]"
                                           value="<?= (isset($c['original_price']) && $c['original_price'] !== null) ? (float)$c['original_price'] : '' ?>"
                                           placeholder="Để trống"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
                                </td>
                                <td class="py-3 text-center align-top">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="color_in_stock[<?= $idx ?>]" value="1" <?= ($c['in_stock'] ?? true) ? 'checked' : '' ?> class="sr-only peer">
                                        <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-slate-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                                    </label>
                                </td>
                                <td class="py-3 align-top">
                                    <button type="button" onclick="this.closest('tr').remove()" class="text-slate-300 hover:text-red-500 transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="button" onclick="addColorRow()" class="mt-4 text-xs font-bold text-blue-600 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">add</span> Thêm màu sắc mới
                    </button>
                </div>
            </div>

            <!-- Dung lượng -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-50 px-6 py-3 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="font-bold text-slate-700 flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">storage</span> Phiên bản GB
                    </h3>
                </div>
                <div class="p-4">
                    <table class="w-full text-sm">
                        <thead class="text-slate-500 text-left">
                            <tr>
                                <th class="pb-2 font-medium w-24">Phiên bản</th>
                                <th class="pb-2 font-medium">Giá bán (₫)</th>
                                <th class="pb-2 font-medium">Giá niêm yết (₫)</th>
                                <th class="pb-2 font-medium">Cộng thêm (+₫)</th>
                                <th class="pb-2 font-medium text-center">Bật/Tắt</th>
                                <th class="pb-2 w-8"></th>
                            </tr>
                        </thead>
                        <tbody id="storage-list">
                            <?php foreach($currentStorage as $idx => $s): ?>
                            <tr>
                                <td class="py-2 pr-2">
                                    <input type="text" name="storage_name[<?= $idx ?>]" value="<?= e($s['name']) ?>" placeholder="256GB"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="number" name="storage_price[<?= $idx ?>]"
                                           value="<?= (isset($s['price']) && $s['price'] !== null) ? (float)$s['price'] : '' ?>"
                                           placeholder="Để trống = tự động"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="number" name="storage_original_price[<?= $idx ?>]"
                                           value="<?= (isset($s['original_price']) && $s['original_price'] !== null) ? (float)$s['original_price'] : '' ?>"
                                           placeholder="Để trống"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
                                </td>
                                <td class="py-2 pr-2">
                                    <input type="number" name="storage_modifier[<?= $idx ?>]" value="<?= (float)($s['price_modifier']??0) ?>"
                                           class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
                                </td>
                                <td class="py-2 text-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="storage_in_stock[<?= $idx ?>]" value="1" <?= ($s['in_stock'] ?? true) ? 'checked' : '' ?> class="sr-only peer">
                                        <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-slate-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                                    </label>
                                </td>
                                <td class="py-2 align-top">
                                    <button type="button" onclick="this.closest('tr').remove()" class="text-slate-300 hover:text-red-500 transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <button type="button" onclick="addStorageRow()" class="mt-4 text-xs font-bold text-blue-600 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">add</span> Thêm phiên bản mới
                    </button>
                </div>
            </div>
        </div>

        <!-- 4. THÔNG SỐ KỸ THUẬT THEO NHÓM -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden" id="specs-grouped-section">
            <div class="bg-slate-50 px-6 py-3 border-b border-slate-200 flex justify-between items-center">
                <h3 class="font-bold text-slate-700 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">memory</span> Thông số kỹ thuật (theo nhóm)
                </h3>
                <button type="button" onclick="addSpecGroup()" class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:underline">
                    <span class="material-symbols-outlined text-sm">add_circle</span> Thêm nhóm
                </button>
            </div>
            <div class="p-6">
                <p class="text-xs text-slate-400 mb-4">Tổ chức thông số theo nhóm (Màn hình, Camera, RAM & lưu trữ, ...) để hiển thị dạng tab trên trang sản phẩm.</p>
                <div id="spec-groups-container" class="space-y-6">
                    <?php
                    $sgIdx = 0;
                    foreach ($currentSpecsGrouped as $groupName => $groupRows):
                    ?>
                    <div class="spec-group bg-slate-50 rounded-xl p-4 border border-slate-200" data-gidx="<?= $sgIdx ?>">
                        <div class="flex items-center gap-3 mb-3">
                            <input type="text" name="sg_group_name[<?= $sgIdx ?>]" value="<?= e($groupName) ?>"
                                   placeholder="Tên nhóm (vd: Màn hình, Camera...)"
                                   class="flex-1 border-slate-200 rounded-lg px-3 py-2 text-sm font-bold focus:ring-red-500"/>
                            <button type="button" onclick="this.closest('.spec-group').remove()"
                                    class="text-slate-300 hover:text-red-500 transition-colors">
                                <span class="material-symbols-outlined">delete</span>
                            </button>
                        </div>
                        <table class="w-full text-sm mb-2">
                            <thead class="text-slate-400 text-left">
                                <tr>
                                    <th class="pb-1 font-medium w-2/5">Tên thông số</th>
                                    <th class="pb-1 font-medium">Giá trị</th>
                                    <th class="pb-1 w-8"></th>
                                </tr>
                            </thead>
                            <tbody class="spec-rows-body">
                                <?php foreach ($groupRows as $rKey => $rVal): ?>
                                <tr class="spec-row">
                                    <td class="py-1 pr-2">
                                        <input type="text" name="sg_key[<?= $sgIdx ?>][]" value="<?= e($rKey) ?>"
                                               placeholder="VD: Kích thước màn hình"
                                               class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </td>
                                    <td class="py-1 pr-2">
                                        <input type="text" name="sg_val[<?= $sgIdx ?>][]" value="<?= e($rVal) ?>"
                                               placeholder="VD: 6.9 inches"
                                               class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </td>
                                    <td class="py-1">
                                        <button type="button" onclick="this.closest('tr').remove()"
                                                class="text-slate-300 hover:text-red-500 transition-colors">
                                            <span class="material-symbols-outlined text-sm">remove_circle</span>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <button type="button" onclick="addSpecRow(this)"
                                class="text-xs font-bold text-blue-500 flex items-center gap-1 hover:underline">
                            <span class="material-symbols-outlined text-xs">add</span> Thêm dòng
                        </button>
                    </div>
                    <?php $sgIdx++; endforeach; ?>
                </div>
                <?php if (empty($currentSpecsGrouped)): ?>
                <p class="text-slate-400 text-sm text-center py-4" id="sg-empty-hint">Chưa có nhóm thông số nào. Nhấn "Thêm nhóm" để bắt đầu.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- 5. LƯU THAY ĐỔI -->
        <div class="sticky bottom-6 flex justify-between items-center bg-slate-900 border border-slate-800 text-white rounded-2xl px-8 py-4 shadow-2xl">
            <div class="flex items-center gap-8">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>
                           class="rounded text-red-600 focus:ring-red-500 bg-slate-800 border-slate-700"/>
                    <span class="text-sm font-bold">Nổi bật</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?>
                           class="rounded text-red-600 focus:ring-red-500 bg-slate-800 border-slate-700"/>
                    <span class="text-sm font-bold">Đang hiển thị trên web</span>
                </label>
            </div>
            <div class="flex gap-4">
                <a href="products.php" class="px-6 py-2 rounded-xl text-slate-400 hover:text-white transition-colors font-bold">Hủy</a>
                <button type="submit" class="px-8 py-2 rounded-xl bg-red-600 text-white font-black hover:bg-red-700 transition-all shadow-lg shadow-red-900/20">
                    LƯU CẤU HÌNH
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    // Live preview for thumbnail
    const thumbInput = document.getElementById('thumbnail-input');
    const thumbPreview = document.getElementById('thumb-preview');
    thumbInput.addEventListener('input', (e) => {
        thumbPreview.src = e.target.value;
    });

    // Preview for file upload
    const thumbFile = document.getElementById('thumbnail-file');
    thumbFile.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                thumbPreview.src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // ---- Color variant image preview (event delegation) ----
    function getColorImgEl(input) {
        // img nằm trong cùng row với input file/url
        return input.closest('td').querySelector('img');
    }

    document.getElementById('color-list').addEventListener('change', function(e) {
        // Khi chọn file ảnh cho màu
        if (e.target.matches('input[type="file"][name^="color_file"]')) {
            const file = e.target.files[0];
            if (!file) return;
            const img = getColorImgEl(e.target);
            if (!img) return;
            const reader = new FileReader();
            reader.onload = ev => { img.src = ev.target.result; };
            reader.readAsDataURL(file);

            // Xóa URL text input (ưu tiên file)
            const urlInput = e.target.closest('.space-y-2').querySelector('input[type="text"]');
            if (urlInput) urlInput.value = '';
        }
    });

    document.getElementById('color-list').addEventListener('input', function(e) {
        // Khi nhập URL ảnh cho màu
        if (e.target.matches('input[type="text"][name^="color_img"]')) {
            const img = getColorImgEl(e.target);
            if (img) img.src = e.target.value || '<?= SITE_URL ?>/assets/images/placeholder.jpg';
        }
    });

    // Gallery Manager
    function addGalleryRow() {
        const list = document.getElementById('gallery-list');
        const div = document.createElement('div');
        div.className = 'flex gap-2 group animate-in fade-in slide-in-from-top-1';
        div.innerHTML = `
            <input type="text" name="gallery[]" value="" placeholder="Nhập URL ảnh mô tả góc cạnh..."
                   class="flex-1 border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
            <button type="button" onclick="this.parentElement.remove()" class="p-2 text-slate-400 hover:text-red-600">
                <span class="material-symbols-outlined">delete</span>
            </button>
        `;
        list.appendChild(div);
    }

    // Color Manager
    function addColorRow() {
        const list = document.getElementById('color-list');
        const count = list.children.length;
        const tr = document.createElement('tr');
        tr.className = 'animate-in fade-in slide-in-from-top-1 border-b border-slate-50 last:border-0';
        tr.innerHTML = `
            <td class="py-3 pr-2 align-top">
                <input type="text" name="color_name[${count}]" value="" placeholder="Tên màu"
                       class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
            </td>
            <td class="py-3 pr-2">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded bg-slate-100 border border-slate-200 shrink-0 overflow-hidden">
                            <img src="" class="w-full h-full object-contain p-0.5" onerror="this.src='<?= SITE_URL ?>/assets/images/placeholder.jpg'"/>
                        </div>
                        <input type="file" name="color_file[${count}]" accept="image/*"
                               class="flex-1 text-[10px] text-slate-400 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:bg-slate-100 file:text-slate-600 hover:file:bg-slate-200 cursor-pointer"/>
                    </div>
                    <input type="text" name="color_img[${count}]" value="" placeholder="Hoặc nhập URL ảnh"
                           class="w-full border-slate-200 rounded-lg px-2 py-1 text-[10px] text-slate-500"/>
                </div>
            </td>
            <td class="py-3 pr-2 align-top">
                <input type="number" name="color_price[${count}]" value="" placeholder="Để trống = tự động"
                       class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
            </td>
            <td class="py-3 pr-2 align-top">
                <input type="number" name="color_original_price[${count}]" value="" placeholder="Để trống"
                       class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-red-500"/>
            </td>
            <td class="py-3 text-center align-top">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="color_in_stock[${count}]" value="1" checked class="sr-only peer">
                    <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-slate-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                </label>
            </td>
            <td class="py-3 align-top">
                <button type="button" onclick="this.closest('tr').remove()" class="text-slate-300 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined text-sm">delete</span>
                </button>
            </td>
        `;
        list.appendChild(tr);
    }

    // Storage Manager
    function addStorageRow() {
        const list = document.getElementById('storage-list');
        const count = list.children.length;
        const tr = document.createElement('tr');
        tr.className = 'animate-in fade-in slide-in-from-top-1';
        tr.innerHTML = `
            <td class="py-2 pr-2">
                <input type="text" name="storage_name[${count}]" value="" placeholder="256GB"
                       class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
            </td>
            <td class="py-2 pr-2">
                <input type="number" name="storage_price[${count}]" value="" placeholder="Để trống = tự động"
                       class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
            </td>
            <td class="py-2 pr-2">
                <input type="number" name="storage_original_price[${count}]" value="" placeholder="Để trống"
                       class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
            </td>
            <td class="py-2 pr-2">
                <input type="number" name="storage_modifier[${count}]" value="0"
                       class="w-full border-slate-200 rounded-lg px-2 py-1 text-xs"/>
            </td>
            <td class="py-2 text-center">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="storage_in_stock[${count}]" value="1" checked class="sr-only peer">
                    <div class="w-10 h-6 bg-slate-200 rounded-full peer peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:border-slate-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-4"></div>
                </label>
            </td>
            <td class="py-2">
                <button type="button" onclick="this.closest('tr').remove()" class="text-slate-300 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined text-sm">delete</span>
                </button>
            </td>
        `;
        list.appendChild(tr);
    }

    // ========= SPEC GROUPS MANAGER =========
    let sgGroupCount = <?= max(count($currentSpecsGrouped), 0) ?>;

    function addSpecGroup() {
        const hint = document.getElementById('sg-empty-hint');
        if (hint) hint.remove();
        const container = document.getElementById('spec-groups-container');
        const gIdx = sgGroupCount++;
        const div = document.createElement('div');
        div.className = 'spec-group bg-slate-50 rounded-xl p-4 border border-slate-200';
        div.dataset.gidx = gIdx;
        div.innerHTML = `
            <div class="flex items-center gap-3 mb-3">
                <input type="text" name="sg_group_name[${gIdx}]" value=""
                       placeholder="Tên nhóm (vd: Màn hình, Camera, RAM & lưu trữ...)"
                       class="flex-1 border-slate-200 rounded-lg px-3 py-2 text-sm font-bold focus:ring-red-500"/>
                <button type="button" onclick="this.closest('.spec-group').remove()"
                        class="text-slate-300 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined">delete</span>
                </button>
            </div>
            <table class="w-full text-sm mb-2">
                <thead class="text-slate-400 text-left">
                    <tr>
                        <th class="pb-1 font-medium w-2/5">Tên thông số</th>
                        <th class="pb-1 font-medium">Giá trị</th>
                        <th class="pb-1 w-8"></th>
                    </tr>
                </thead>
                <tbody class="spec-rows-body">
                    <tr class="spec-row">
                        <td class="py-1 pr-2">
                            <input type="text" name="sg_key[${gIdx}][]" value=""
                                   placeholder="VD: Kích thước màn hình"
                                   class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                        </td>
                        <td class="py-1 pr-2">
                            <input type="text" name="sg_val[${gIdx}][]" value=""
                                   placeholder="VD: 6.9 inches"
                                   class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                        </td>
                        <td class="py-1">
                            <button type="button" onclick="this.closest('tr').remove()"
                                    class="text-slate-300 hover:text-red-500 transition-colors">
                                <span class="material-symbols-outlined text-sm">remove_circle</span>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="button" onclick="addSpecRow(this)"
                    class="text-xs font-bold text-blue-500 flex items-center gap-1 hover:underline">
                <span class="material-symbols-outlined text-xs">add</span> Thêm dòng
            </button>
        `;
        container.appendChild(div);
    }

    function addSpecRow(btn) {
        const group = btn.closest('.spec-group');
        const gIdx  = group.dataset.gidx;
        const tbody = group.querySelector('.spec-rows-body');
        const tr = document.createElement('tr');
        tr.className = 'spec-row';
        tr.innerHTML = `
            <td class="py-1 pr-2">
                <input type="text" name="sg_key[${gIdx}][]" value=""
                       placeholder="Tên thông số"
                       class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </td>
            <td class="py-1 pr-2">
                <input type="text" name="sg_val[${gIdx}][]" value=""
                       placeholder="Giá trị"
                       class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </td>
            <td class="py-1">
                <button type="button" onclick="this.closest('tr').remove()"
                        class="text-slate-300 hover:text-red-500 transition-colors">
                    <span class="material-symbols-outlined text-sm">remove_circle</span>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
