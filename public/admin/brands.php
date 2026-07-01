<?php
// ============================================================
// admin/brands.php - Quản lý Thương hiệu
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Brand.php';

requireAdmin();

// Xử lý thao tác
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $id = (int)post('id');

    if ($action === 'delete' && $id) {
        // Chỉ xóa trong bảng brands, không xóa sản phẩm
        if (Brand::delete($id)) {
            setFlash('success', 'Đã xóa thương hiệu thành công.');
        } else {
            setFlash('error', 'Lỗi khi xóa thương hiệu.');
        }
    } elseif ($action === 'toggle_featured' && $id) {
        if (Brand::toggleFeatured($id)) {
            setFlash('success', 'Đã cập nhật trạng thái nổi bật.');
        }
    }
    redirect('brands.php');
}

$brands = Brand::getAll();
$pageTitle = 'Quản lý Thương hiệu - Admin';
require_once __DIR__ . '/includes/header.php';
?>
        <div class="max-w-5xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-2xl font-black text-slate-800 font-headline tracking-tight">Quản lý Thương hiệu</h1>
                        <p class="text-slate-500 text-sm mt-1">Quản lý danh sách và cấu hình hiển thị thương hiệu nổi bật trên trang chủ.</p>
                    </div>
                    <a href="brand_form.php" class="bg-red-600 text-white px-5 py-2.5 rounded-full font-bold text-sm hover:bg-red-700 transition-all flex items-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">add</span>
                        Thêm thương hiệu
                    </a>
                </div>



                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider font-bold">
                                <th class="p-4 pl-6 w-20">ID</th>
                                <th class="p-4">Thương hiệu</th>
                                <th class="p-4">Logo</th>
                                <th class="p-4 text-center">Nổi bật (Trang chủ)</th>
                                <th class="p-4 pr-6 text-right w-32">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php if (empty($brands)): ?>
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-500 text-sm">Chưa có thương hiệu nào.</td>
                            </tr>
                            <?php else: foreach ($brands as $b): ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4 pl-6 text-sm text-slate-500">#<?= $b['id'] ?></td>
                                <td class="p-4">
                                    <span class="font-bold text-slate-800 text-sm"><?= e($b['name']) ?></span>
                                </td>
                                <td class="p-4">
                                    <?php if ($b['logo_url']): ?>
                                        <div class="w-16 h-8 bg-white border border-slate-200 rounded flex items-center justify-center p-1">
                                            <img src="<?= e(getImageUrl($b['logo_url'])) ?>" alt="<?= e($b['name']) ?>" class="max-h-full max-w-full object-contain">
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400 bg-slate-100 px-2 py-1 rounded">Chưa có logo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-center">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="action" value="toggle_featured">
                                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                        <button type="submit" class="w-10 h-6 rounded-full relative transition-colors focus:outline-none <?= $b['is_featured'] ? 'bg-green-500' : 'bg-slate-300' ?>">
                                            <span class="absolute top-1 left-1 bg-white w-4 h-4 rounded-full transition-transform <?= $b['is_featured'] ? 'translate-x-4' : '' ?>"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="p-4 pr-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="brand_form.php?id=<?= $b['id'] ?>" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-800 hover:bg-slate-800 hover:text-white transition-colors" title="Sửa">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </a>
                                        <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa thương hiệu này không? Sản phẩm của thương hiệu này vẫn sẽ được giữ lại.');" class="inline">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                            <button type="submit" class="w-8 h-8 rounded-full bg-red-100 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition-colors" title="Xóa">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
        </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
