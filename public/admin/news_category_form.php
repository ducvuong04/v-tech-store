<?php
$pageTitle = "Thêm/Sửa Danh mục Tin tức";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/NewsCategory.php';

requireEditor();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = ['name' => '', 'slug' => '', 'sort_order' => 0];

if ($id) {
    $category = NewsCategory::getById($id);
    if (!$category) redirect('news_categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'slug' => $_POST['slug'],
        'sort_order' => (int)$_POST['sort_order']
    ];
    if ($id) {
        NewsCategory::update($id, $data);
    } else {
        NewsCategory::insert($data);
    }
    redirect('news_categories.php?msg=saved');
}
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10 px-6 py-4 flex items-center gap-4">
        <a href="news_categories.php" class="text-slate-500 hover:text-slate-800"><span class="material-symbols-outlined">arrow_back</span></a>
        <h1 class="text-2xl font-black text-slate-800"><?= $id ? 'Sửa Danh mục' : 'Thêm Danh mục Mới' ?></h1>
    </header>

    <div class="p-6 max-w-2xl mx-auto">
        <form method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tên danh mục</label>
                    <input type="text" name="name" id="name" value="<?= e($category['name']) ?>" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Đường dẫn thân thiện (Slug)</label>
                    <input type="text" name="slug" id="slug" value="<?= e($category['slug']) ?>" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 font-mono text-sm">
                    <p class="text-xs text-slate-500 mt-1">Viết thường, không dấu, cách nhau bằng dấu gạch ngang (-). VD: tin-tuc-cong-nghe</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Thứ tự hiển thị (Sort Order)</label>
                    <input type="number" name="sort_order" value="<?= e($category['sort_order']) ?>" class="w-32 rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
            </div>
            <div class="mt-8 border-t border-slate-200 pt-4 text-right">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg transition-colors">Lưu Danh Mục</button>
            </div>
        </form>
    </div>
</main>

<script>
// Auto generate slug
document.getElementById('name').addEventListener('input', function() {
    <?php if(!$id): ?>
    let slug = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    slug = slug.replace(/đ/g, 'd').replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
    document.getElementById('slug').value = slug;
    <?php endif; ?>
});
</script>
</body>
</html>
