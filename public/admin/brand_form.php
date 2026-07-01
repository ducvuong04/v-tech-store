<?php
// ============================================================
// admin/brand_form.php - Thêm / Sửa Thương hiệu
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Brand.php';

requireAdmin();

$id = (int)get('id', 0);
$brand = null;
if ($id > 0) {
    $brand = Brand::getById($id);
    if (!$brand) {
        setFlash('error', 'Không tìm thấy thương hiệu.');
        redirect('brands.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('name');
    $isFeatured = post('is_featured') ? 1 : 0;
    
    // Check trùng tên
    $existing = Brand::getByName($name);
    if ($existing && $existing['id'] !== $id) {
        setFlash('error', 'Tên thương hiệu đã tồn tại.');
    } else {
        $data = [
            'name' => $name,
            'is_featured' => $isFeatured
        ];

        // Xử lý upload logo
        $logoUrl = $brand['logo_url'] ?? null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadedPath = uploadImage($_FILES['logo'], 'assets/images/brands/');
            if ($uploadedPath) {
                $logoUrl = $uploadedPath;
            } else {
                setFlash('error', 'Lỗi khi upload logo. Vui lòng kiểm tra định dạng và dung lượng file.');
                redirect($id ? "brand_form.php?id=$id" : "brand_form.php");
            }
        }
        $data['logo_url'] = $logoUrl;

        if ($id > 0) {
            Brand::update($id, $data);
            setFlash('success', 'Đã cập nhật thương hiệu.');
        } else {
            Brand::create($data);
            setFlash('success', 'Đã thêm thương hiệu mới.');
        }
        redirect('brands.php');
    }
}

$pageTitle = ($id ? 'Sửa' : 'Thêm') . ' Thương hiệu - Admin';
require_once __DIR__ . '/includes/header.php';
?>
            <div class="max-w-3xl mx-auto pb-20">
                <div class="flex items-center gap-4 mb-8">
                    <a href="brands.php" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-slate-200 transition-colors">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </a>
                    <div>
                        <h1 class="text-2xl font-black text-slate-800 font-headline tracking-tight"><?= $id ? 'Sửa Thương hiệu' : 'Thêm Thương hiệu' ?></h1>
                    </div>
                </div>



                <form method="POST" enctype="multipart/form-data" class="bg-white rounded-[2rem] shadow-sm border border-slate-200 p-8 space-y-6">
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Tên Thương hiệu <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required value="<?= e($brand['name'] ?? '') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none" placeholder="VD: Apple, Samsung...">
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Logo Thương hiệu (Tùy chọn)</label>
                        <input type="file" name="logo" accept="image/png, image/jpeg, image/webp" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-red-600 hover:file:bg-red-100 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">Hỗ trợ PNG/JPG/WEBP. Kích thước khuyến nghị: 200x100px.</p>
                        
                        <?php if (!empty($brand['logo_url'])): ?>
                            <div class="mt-4 p-4 border border-dashed border-slate-300 rounded-xl w-fit bg-slate-50">
                                <p class="text-xs font-bold text-slate-500 mb-2">Logo hiện tại:</p>
                                <img src="<?= e(getImageUrl($brand['logo_url'])) ?>" class="h-12 object-contain bg-white px-2 py-1 border border-slate-200 rounded">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <label class="flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                        <div class="relative flex items-center">
                            <input type="checkbox" name="is_featured" value="1" <?= (!$id || ($brand['is_featured'] ?? 0)) ? 'checked' : '' ?> class="peer sr-only">
                            <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-red-600 transition-colors"></div>
                            <div class="w-4 h-4 bg-white rounded-full absolute left-1 top-1 peer-checked:translate-x-5 transition-transform duration-200"></div>
                        </div>
                        <div>
                            <span class="text-sm font-bold text-slate-800 block">Hiển thị Nổi bật trên Trang chủ</span>
                            <span class="text-[10px] text-slate-500 block mt-0.5">Sẽ xuất hiện ở dãy logo thương hiệu trên trang chủ</span>
                        </div>
                    </label>

                    <div class="pt-4 border-t border-slate-100 text-right">
                        <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-full font-bold text-sm hover:bg-red-700 transition-colors shadow-sm">
                            <?= $id ? 'Lưu Thay đổi' : 'Thêm Thương hiệu' ?>
                        </button>
                    </div>
                </form>
            </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
