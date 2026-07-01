<?php
$pageTitle = "Quản lý Bài viết";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/News.php';

requireEditor();

if (isset($_GET['delete'])) {
    News::delete((int)$_GET['delete']);
    redirect('news.php?msg=deleted');
}

$newsList = News::getAllAdmin();
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-2xl font-black text-slate-800">Quản lý Bài viết</h1>
            <a href="news_form.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-colors">
                <span class="material-symbols-outlined text-sm">edit_document</span> Viết bài mới
            </a>
        </div>
    </header>

    <div class="p-6 max-w-7xl mx-auto">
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
                        <th class="px-6 py-4 border-b border-slate-200 w-16">Ảnh</th>
                        <th class="px-6 py-4 border-b border-slate-200">Tiêu đề</th>
                        <th class="px-6 py-4 border-b border-slate-200">Danh mục</th>
                        <th class="px-6 py-4 border-b border-slate-200">Trạng thái</th>
                        <th class="px-6 py-4 border-b border-slate-200">Ngày xuất bản</th>
                        <th class="px-6 py-4 border-b border-slate-200 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($newsList as $n): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-16 h-10 rounded bg-slate-100 overflow-hidden">
                                <?php if ($n['thumbnail']): ?>
                                <img src="<?= e($n['thumbnail']) ?>" class="w-full h-full object-cover">
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800 line-clamp-2"><?= e($n['title']) ?></p>
                            <p class="text-xs text-slate-500 mt-1"><span class="material-symbols-outlined text-[14px] align-middle">visibility</span> <?= number_format($n['views_count']) ?> lượt xem</p>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-600"><?= e($n['category_name']) ?></td>
                        <td class="px-6 py-4">
                            <?php if ($n['status'] === 'published'): ?>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">Công khai</span>
                            <?php elseif ($n['status'] === 'scheduled'): ?>
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-1 rounded-full">Hẹn giờ</span>
                            <?php else: ?>
                            <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2 py-1 rounded-full">Bản nháp</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-slate-500 font-mono text-xs">
                            <?= $n['published_at'] ? date('d/m/Y H:i', strtotime($n['published_at'])) : '-' ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="<?= SITE_URL ?>/news_detail.php?slug=<?= $n['slug'] ?>" target="_blank" class="text-green-600 hover:text-green-800 bg-green-50 p-2 rounded transition-colors inline-block mr-1" title="Xem trên web"><span class="material-symbols-outlined text-sm align-middle">visibility</span></a>
                            <a href="news_form.php?id=<?= $n['id'] ?>" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-2 rounded transition-colors inline-block mr-1"><span class="material-symbols-outlined text-sm align-middle">edit</span></a>
                            <a href="news.php?delete=<?= $n['id'] ?>" onclick="return confirm('Xóa bài viết này?')" class="text-red-600 hover:text-red-800 bg-red-50 p-2 rounded transition-colors inline-block"><span class="material-symbols-outlined text-sm align-middle">delete</span></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($newsList)): ?>
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Chưa có bài viết nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
