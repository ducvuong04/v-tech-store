<?php
$pageTitle = "Danh mục Tin tức";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/NewsCategory.php';

requireEditor();

if (isset($_GET['delete'])) {
    NewsCategory::delete((int)$_GET['delete']);
    redirect('news_categories.php?msg=deleted');
}

$categories = NewsCategory::getAll();
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-2xl font-black text-slate-800">Quản lý Danh mục Tin tức</h1>
            <a href="news_category_form.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">add</span> Thêm Danh mục
            </a>
        </div>
    </header>

    <div class="p-6 max-w-5xl mx-auto">
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'saved'): ?>
            <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 font-medium">Lưu thành công!</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 font-medium">Xóa thành công!</div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-800 uppercase font-bold text-xs">
                    <tr>
                        <th class="px-6 py-4 border-b border-slate-200">Thứ tự</th>
                        <th class="px-6 py-4 border-b border-slate-200">Tên danh mục</th>
                        <th class="px-6 py-4 border-b border-slate-200">Slug (URL)</th>
                        <th class="px-6 py-4 border-b border-slate-200 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($categories as $cat): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-500"><?= $cat['sort_order'] ?></td>
                        <td class="px-6 py-4 font-bold text-slate-800"><?= e($cat['name']) ?></td>
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs"><?= e($cat['slug']) ?></td>
                        <td class="px-6 py-4 text-right">
                            <a href="news_category_form.php?id=<?= $cat['id'] ?>" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-2 rounded transition-colors inline-block mr-1"><span class="material-symbols-outlined text-sm align-middle">edit</span></a>
                            <a href="news_categories.php?delete=<?= $cat['id'] ?>" onclick="return confirm('Xóa danh mục này?')" class="text-red-600 hover:text-red-800 bg-red-50 p-2 rounded transition-colors inline-block"><span class="material-symbols-outlined text-sm align-middle">delete</span></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Chưa có danh mục nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
