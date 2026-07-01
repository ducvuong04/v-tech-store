<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/News.php';

$slug = get('slug');
$news = $slug ? News::getBySlug($slug) : null;

if (!$news || $news['status'] !== 'published' || strtotime($news['published_at']) > time()) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy bài viết | ' . SITE_NAME;
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="max-w-7xl mx-auto px-4 py-20 text-center"><h1 class="text-3xl font-bold text-slate-800 mb-4">404 - Bài viết không tồn tại</h1><p class="text-slate-500 mb-8">Xin lỗi, bài viết bạn đang tìm kiếm không tồn tại hoặc chưa được xuất bản.</p><a href="'.SITE_URL.'/news.php" class="bg-primary text-white px-6 py-2 rounded-lg font-medium">Trở về trang tin tức</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// Tăng lượt xem
News::incrementViews($news['id']);

$pageTitle = ($news['meta_title'] ?: $news['title']) . ' | ' . SITE_NAME;
$pageDesc = $news['meta_desc'] ?: $news['summary'];
require_once __DIR__ . '/includes/header.php';

// Lấy tin tức liên quan
$relatedNews = News::getByCategory($news['category_id'], 4);
// Lấy sản phẩm nhắc đến
$relatedProducts = News::getRelatedProducts($news['id']);
?>

<div class="bg-slate-50 min-h-screen pb-20">
    <!-- Breadcrumbs -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center gap-2 text-sm text-slate-500 overflow-x-auto whitespace-nowrap">
            <a href="<?= SITE_URL ?>/" class="hover:text-red-600 transition-colors flex items-center gap-1 shrink-0">
                <span class="material-symbols-outlined text-[18px]">home</span> Trang chủ
            </a>
            <span class="material-symbols-outlined text-[18px] shrink-0">chevron_right</span>
            <a href="<?= SITE_URL ?>/news.php" class="hover:text-red-600 transition-colors shrink-0">Tin tức</a>
            <span class="material-symbols-outlined text-[18px] shrink-0">chevron_right</span>
            <span class="text-slate-800 font-medium truncate"><?= e($news['title']) ?></span>
        </div>
    </div>

    <!-- Main Article -->
    <div class="max-w-4xl mx-auto px-4 mt-8">
        <article class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-10 mb-8">
            <div class="mb-6">
                <div class="flex flex-wrap gap-2 mb-4">
                    <?php foreach(explode(',', $news['tags'] ?: $news['category_name']) as $tag): ?>
                    <span class="inline-block bg-red-100 text-red-600 text-xs font-bold px-3 py-1 rounded-full">
                        <?= e(trim($tag)) ?>
                    </span>
                    <?php endforeach; ?>
                </div>
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-slate-800 leading-tight mb-4"><?= e($news['title']) ?></h1>
                
                <div class="flex items-center gap-4 text-sm text-slate-500 border-b border-slate-100 pb-6">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        <?= date('d/m/Y H:i', strtotime($news['published_at'])) ?>
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                        <?= number_format($news['views_count'] + 1) ?> lượt xem
                    </span>
                </div>
            </div>

            <div class="text-lg text-slate-600 font-medium italic mb-8 leading-relaxed border-l-4 border-red-500 pl-4 bg-slate-50 p-4 rounded-r-lg">
                <?= e($news['summary']) ?>
            </div>

            <div class="prose prose-slate max-w-none prose-img:rounded-xl prose-img:shadow-sm">
                <?php if ($news['content']): ?>
                    <?= $news['content'] ?>
                <?php else: ?>
                    <p class="text-slate-500 italic text-center py-10">Nội dung chi tiết đang được cập nhật...</p>
                <?php endif; ?>
            </div>
        </article>

        <!-- Sản phẩm nhắc đến trong bài -->
        <?php if (!empty($relatedProducts)): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8 mb-8 border-t-4 border-t-red-600">
            <h3 class="text-xl font-black text-slate-800 mb-6 font-headline flex items-center gap-2">
                <span class="material-symbols-outlined text-red-600">shopping_bag</span> Sản phẩm nhắc đến trong bài
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <?php foreach ($relatedProducts as $p): ?>
                <?php include __DIR__ . '/includes/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Bài viết liên quan -->
        <?php if (!empty($relatedNews) && count($relatedNews) > 1): ?>
        <h3 class="text-xl font-bold text-slate-800 mb-6 font-headline">Có thể bạn quan tâm</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($relatedNews as $rn): ?>
            <?php if ($rn['id'] == $news['id']) continue; ?>
            <a href="<?= SITE_URL ?>/news_detail.php?slug=<?= e($rn['slug']) ?>" class="group bg-white rounded-xl overflow-hidden border border-slate-100 hover:shadow-lg transition-all duration-300 flex flex-col h-full">
                <div class="relative overflow-hidden h-40 shrink-0">
                    <img src="<?= e(getImageUrl($rn['thumbnail'])) ?>" alt="<?= e($rn['title']) ?>"
                         loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <h4 class="font-bold text-slate-800 text-sm line-clamp-2 mb-2 group-hover:text-red-600 transition-colors"><?= e($rn['title']) ?></h4>
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mt-auto pt-2 border-t border-slate-50">
                        <span><?= date('d/m/Y', strtotime($rn['published_at'])) ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
