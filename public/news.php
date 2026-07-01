<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/News.php';

$pageTitle = 'Tin tức công nghệ | ' . SITE_NAME;
$pageDesc  = 'Cập nhật những tin tức công nghệ mới nhất, đánh giá, trên tay và mẹo vặt hữu ích từ V-Tech.';

// Lấy danh sách tin tức (tối đa 20 bài mới nhất)
$newsList = News::getLatest(20);

require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-slate-50 min-h-screen pb-20">
    <!-- Breadcrumbs -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-sm text-slate-500">
            <a href="<?= SITE_URL ?>/" class="hover:text-red-600 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px]">home</span> Trang chủ
            </a>
            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            <span class="text-slate-800 font-medium">Tin tức công nghệ</span>
        </div>
    </div>

    <!-- Page Header -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 text-white py-12 px-4 mb-8">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-black font-headline mb-4">Tin Tức Công Nghệ</h1>
            <p class="text-slate-300 max-w-2xl mx-auto">Cập nhật nhanh nhất các thông tin về sản phẩm mới, đánh giá chuyên sâu và mẹo vặt công nghệ hữu ích mỗi ngày.</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4">
        <?php if (!empty($newsList)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($newsList as $news): ?>
            <a href="<?= SITE_URL ?>/news_detail.php?slug=<?= e($news['slug']) ?>" class="group bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full">
                <div class="relative overflow-hidden h-48 sm:h-52 shrink-0">
                    <img src="<?= e(getImageUrl($news['thumbnail'])) ?>" alt="<?= e($news['title']) ?>"
                         loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                    <span class="absolute top-3 left-3 flex flex-wrap gap-1">
                        <?php foreach(explode(',', $news['tags'] ?: $news['category_name']) as $tag): ?>
                        <span class="bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-lg"><?= e(trim($tag)) ?></span>
                        <?php endforeach; ?>
                    </span>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="font-bold text-slate-800 text-base line-clamp-2 mb-2 group-hover:text-red-600 transition-colors"><?= e($news['title']) ?></h3>
                    <p class="text-slate-500 text-sm line-clamp-3 mb-4 flex-1"><?= e($news['summary']) ?></p>
                    <div class="flex items-center justify-between text-xs text-slate-400 border-t border-slate-50 pt-4 mt-auto">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                            <?= date('d/m/Y', strtotime($news['published_at'])) ?>
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            <?= number_format($news['views_count']) ?>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-20 bg-white rounded-2xl border border-slate-100 shadow-sm">
            <span class="material-symbols-outlined text-6xl text-slate-300 mb-4">article</span>
            <p class="text-slate-500 font-medium">Hiện chưa có bài viết nào.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
