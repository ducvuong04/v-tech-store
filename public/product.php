<?php
// ============================================================
// product.php — Chi tiết sản phẩm
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Product.php';

$id = (int)get('id');
if (!$id) redirect(SITE_URL . '/shop.php');

$product = Product::getById($id);
if (!$product) {
    http_response_code(404);
    die('<h1>Sản phẩm không tồn tại</h1>');
}

// === FLASH SALE QUERY ===
$now = date('Y-m-d H:i:s');

// Lấy TẤT CẢ các flash sale item của sản phẩm này (có thể nhiều biến thể)
$flashSaleItems = DB::query(
    "SELECT fi.*, fs.end_time, fs.start_time, fs.name AS campaign_name 
     FROM flash_sale_items fi
     JOIN flash_sales fs ON fi.flash_sale_id = fs.id
     WHERE fi.product_id = ? AND fs.is_active = 1 AND fs.start_time <= ? AND fs.end_time >= ?
     ORDER BY fi.variant_color, fi.variant_storage",
    [$id, $now, $now]
);

// Item "toàn bộ sản phẩm" (variant_color=NULL AND variant_storage=NULL) — dùng làm fallback
$flashSaleItem = null;
foreach ($flashSaleItems as $fsi) {
    if (empty($fsi['variant_color']) && empty($fsi['variant_storage'])) {
        $flashSaleItem = $fsi; // Sale toàn bộ
        break;
    }
}
// Nếu không có "toàn bộ", dùng item đầu tiên để hiển thị banner
if (!$flashSaleItem && !empty($flashSaleItems)) {
    $flashSaleItem = $flashSaleItems[0];
}

// Map flash sale theo biến thể để JS dùng: "color|storage" -> {flash_price, end_time, ...}
$flashSaleMap = [];
foreach ($flashSaleItems as $fsi) {
    $cacheStock = DB::queryOne("SELECT stock_available FROM flash_sale_cache WHERE item_id = ?", [$fsi['id']]);
    $fStock = isset($cacheStock['stock_available']) ? (int)$cacheStock['stock_available'] : (int)($fsi['stock_total'] - $fsi['stock_sold']);
    $flashSaleMap[] = [
        'id'              => (int)$fsi['id'],
        'variant_color'   => $fsi['variant_color'] ?? '',
        'variant_storage' => $fsi['variant_storage'] ?? '',
        'flash_price'     => (int)$fsi['flash_price'],
        'stock'           => $fStock,
        'end_time'        => $fsi['end_time'],
        'campaign_name'   => $fsi['campaign_name'],
    ];
}

$upcomingFlashItem = null;
if (empty($flashSaleItems)) {
    $upcomingFlashItem = DB::queryOne(
        "SELECT fi.*, fs.start_time, fs.name AS campaign_name 
         FROM flash_sale_items fi
         JOIN flash_sales fs ON fi.flash_sale_id = fs.id
         WHERE fi.product_id = ? AND fs.is_active = 1 AND fs.start_time > ?
         ORDER BY fs.start_time ASC LIMIT 1",
        [$id, $now]
    );
}

$isFlashSaleActive   = !empty($flashSaleItems);
$isFlashSaleUpcoming = ($upcomingFlashItem !== null);

if ($isFlashSaleActive && $flashSaleItem) {
    $product['original_price'] = $product['price'];
    // Giá hiển thị ban đầu: nếu có item "toàn bộ" → dùng flash_price đó
    // Nếu chỉ có biến thể cụ thể → vẫn giữ giá gốc, JS sẽ cập nhật khi chọn biến thể
    $hasGlobalFlash = empty($flashSaleItem['variant_color']) && empty($flashSaleItem['variant_storage']);
    if ($hasGlobalFlash) {
        $product['price'] = $flashSaleItem['flash_price'];
    }
    
    $cacheStock = DB::queryOne("SELECT stock_available FROM flash_sale_cache WHERE item_id = ?", [$flashSaleItem['id']]);
    $flashStock = isset($cacheStock['stock_available']) ? (int)$cacheStock['stock_available'] : (int)($flashSaleItem['stock_total'] - $flashSaleItem['stock_sold']);
    if ($hasGlobalFlash) {
        $product['stock'] = min((int)$product['stock'], $flashStock);
    }
}

$images   = decodeJson($product['images']);
$specs    = decodeJson($product['specs']);
$specsGrouped = isset($product['specs_grouped']) ? decodeJson($product['specs_grouped'], []) : [];
$colors   = decodeJson($product['colors']);
$storage  = decodeJson($product['storage_options']);

// Lấy danh sách variants để kiểm tra kho
$variants = DB::query("SELECT color_name, storage_name, stock FROM product_variants WHERE product_id = ?", [$id]);
$variantsJson = json_encode($variants ?: []);
$reviews  = Product::getReviews($id);
$related  = Product::getRelated($id, $product['category_id'] ?? 0, 4);

// Questions (answered only for public display)
$questions = DB::query(
    "SELECT id, author_name, question, answer, answered_by, status, created_at, answered_at
     FROM product_questions
     WHERE product_id = ? AND status != 'rejected'
     ORDER BY created_at DESC LIMIT 20",
    [$id]
);
$questionCount = count($questions);

$pageTitle = e($product['name']) . ' | V-Tech';
$pageDesc  = mb_substr(strip_tags($product['description']), 0, 160);

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ===== Q&A SECTION ===== */
.qa-card {
    border-left: 3px solid #e11d48;
    background: #fff8f8;
    border-radius: 0 12px 12px 0;
    padding: 16px 20px;
    margin-bottom: 14px;
}
.qa-card .qa-question {
    font-weight: 700;
    color: #1e293b;
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
}
.qa-card .qa-answer {
    color: #475569;
    font-size: 0.9rem;
    padding-left: 26px;
    border-top: 1px dashed #fecdd3;
    padding-top: 10px;
    margin-top: 8px;
}
.qa-pending-badge {
    display: inline-flex;
    align-items: center;
    gap:4px;
    background: #fef3c7;
    color: #92400e;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
}

/* ===== SPECS MODAL ===== */
#specs-modal-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 9000;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none; transition: opacity .2s;
}
#specs-modal-overlay.open {
    opacity: 1; pointer-events: auto;
}
#specs-modal {
    background: #fff; border-radius: 16px; max-width: 820px; width: 95vw;
    max-height: 88vh; display: flex; flex-direction: column;
    box-shadow: 0 24px 60px rgba(0,0,0,.2);
    transform: translateY(20px); transition: transform .25s;
}
#specs-modal-overlay.open #specs-modal {
    transform: translateY(0);
}
.specs-modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px; border-bottom: 1px solid #f1f5f9;
    font-size: 1.1rem; font-weight: 900; color: #1e293b;
}
.specs-modal-tabs {
    display: flex; overflow-x: auto; padding: 0 16px;
    border-bottom: 1px solid #f1f5f9; gap: 4px; flex-shrink: 0;
    scrollbar-width: none;
    scroll-behavior: smooth;
}
.specs-modal-tabs::-webkit-scrollbar { display: none; }
/* Scroll indicator wrapper */
.specs-tabs-wrapper {
    position: relative;
    flex-shrink: 0;
    overflow: hidden;
}
/* Left / Right fade indicators */
.specs-tabs-wrapper::before,
.specs-tabs-wrapper::after {
    content: '';
    position: absolute;
    top: 0; bottom: 0;
    width: 40px;
    pointer-events: none;
    z-index: 2;
    transition: opacity .2s;
}
.specs-tabs-wrapper::before {
    left: 0;
    background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    opacity: 0;
}
.specs-tabs-wrapper::after {
    right: 0;
    background: linear-gradient(to left, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    opacity: 0;
}
.specs-tabs-wrapper.can-scroll-left::before  { opacity: 1; }
.specs-tabs-wrapper.can-scroll-right::after  { opacity: 1; }
/* Scroll arrow buttons */
.specs-tabs-arrow {
    display: none;
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 28px; height: 28px; border-radius: 50%;
    background: #fff; border: 1.5px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,.1);
    cursor: pointer; z-index: 3;
    align-items: center; justify-content: center;
    transition: background .15s, box-shadow .15s;
    color: #475569;
    font-size: 16px;
    line-height: 1;
    padding: 0;
}
.specs-tabs-arrow:hover { background: #f8fafc; box-shadow: 0 3px 12px rgba(0,0,0,.15); color: #e11d48; }
.specs-tabs-wrapper.can-scroll-left  .specs-tabs-arrow-left  { display: flex; }
.specs-tabs-wrapper.can-scroll-right .specs-tabs-arrow-right { display: flex; }
.specs-tabs-arrow-left  { left:  4px; }
.specs-tabs-arrow-right { right: 4px; }
.specs-tab-btn {
    padding: 12px 16px; font-size: 0.82rem; font-weight: 700;
    color: #64748b; border-bottom: 2px solid transparent;
    white-space: nowrap; cursor: pointer; transition: all .15s;
    flex-shrink: 0; background: none; border-top: none; border-left: none; border-right: none;
}
.specs-tab-btn:hover { color: #e11d48; }
.specs-tab-btn.active { color: #e11d48; border-bottom-color: #e11d48; }
.specs-modal-body {
    overflow-y: auto; padding: 20px 24px; flex: 1;
}
.specs-group { margin-bottom: 28px; }
.specs-group-title {
    font-size: 1rem; font-weight: 900; color: #1e293b;
    margin-bottom: 12px; padding-bottom: 6px;
}
.specs-table { width: 100%; border-collapse: collapse; }
.specs-table tr { border-bottom: 1px solid #f1f5f9; }
.specs-table tr:last-child { border-bottom: none; }
.specs-table td { padding: 10px 12px; font-size: 0.875rem; vertical-align: top; }
.specs-table td:first-child {
    color: #2563eb; font-weight: 600; width: 42%; background: #f8fafc; border-radius: 8px 0 0 8px;
}
.specs-table td:last-child { color: #374151; }

/* ===== COMPARE BUTTON ===== */
.compare-bar {
    position: fixed; bottom: 0; left: 0; right: 0; z-index: 800;
    background: #1e293b; border-top: 2px solid #e11d48;
    padding: 12px 24px; display: none; align-items: center; justify-content: space-between;
    animation: slideUp .25s ease;
}
.compare-bar.visible { display: flex; }
@keyframes slideUp {
    from { transform: translateY(100%); } to { transform: translateY(0); }
}
.compare-slot {
    width: 80px; height: 80px; border: 2px dashed #475569; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    background: #334155; position: relative; overflow: hidden;
    flex-shrink: 0;
}
.compare-slot img { width: 100%; height: 100%; object-fit: contain; padding: 4px; }
.compare-slot .remove-btn {
    position: absolute; top: 2px; right: 2px;
    background: #e11d48; color: #fff; border-radius: 999px; width: 18px; height: 18px;
    font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-weight: 900; border: none;
}
.compare-slot-empty-icon { color: #475569; font-size: 28px; }

/* ===== ACTION SHORTCUTS (like CellphoneS) ===== */
.product-actions-bar {
    display: flex; gap: 20px; align-items: center;
    padding: 10px 0; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap;
}
.action-shortcut {
    display: flex; align-items: center; gap: 6px;
    font-size: 0.8rem; font-weight: 700; color: #475569;
    cursor: pointer; transition: color .15s; border: none; background: none; padding: 0;
}
.action-shortcut:hover { color: #e11d48; }
.action-shortcut .material-symbols-outlined { font-size: 18px; }

/* ===== ZOOM BUTTON & LIGHTBOX ===== */
.zoom-btn {
    position: absolute;
    bottom: 14px;
    left: 14px;
    width: 40px;
    height: 40px;
    background: #e11d48;
    color: #fff;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(225,29,72,.45);
    transition: transform .2s, box-shadow .2s;
    z-index: 10;
}
.zoom-btn:hover { transform: scale(1.1); box-shadow: 0 6px 20px rgba(225,29,72,.55); }
.zoom-btn .material-symbols-outlined { font-size: 20px; }
/* Tooltip */
.zoom-btn::before {
    content: 'Phóng to';
    position: absolute;
    bottom: calc(100% + 8px);
    left: 50%;
    transform: translateX(-50%);
    background: #1e293b;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    padding: 4px 10px;
    border-radius: 6px;
    opacity: 0;
    pointer-events: none;
    transition: opacity .18s;
    font-family: inherit;
}
.zoom-btn::after {
    content: '';
    position: absolute;
    bottom: calc(100% + 2px);
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-top-color: #1e293b;
    opacity: 0;
    pointer-events: none;
    transition: opacity .18s;
}
.zoom-btn:hover::before,
.zoom-btn:hover::after { opacity: 1; }

/* ===== THUMBNAIL STRIP ===== */
.thumbnail-strip-wrapper {
    position: relative;
    overflow: hidden;
}
/* Fade gradients on left & right edges */
.thumbnail-strip-wrapper::before,
.thumbnail-strip-wrapper::after {
    content: '';
    position: absolute;
    top: 0; bottom: 0; width: 36px;
    pointer-events: none; z-index: 2;
    transition: opacity .2s;
    opacity: 0;
}
.thumbnail-strip-wrapper::before {
    left: 0;
    background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
}
.thumbnail-strip-wrapper::after {
    right: 0;
    background: linear-gradient(to left,  rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
}
.thumbnail-strip-wrapper.can-scroll-left::before  { opacity: 1; }
.thumbnail-strip-wrapper.can-scroll-right::after  { opacity: 1; }
/* Inner scrollable row – hidden scrollbar */
.thumbnail-strip {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    scroll-behavior: smooth;
    scrollbar-width: none;
    padding: 4px 2px 4px;
}
.thumbnail-strip::-webkit-scrollbar { display: none; }

/* Lightbox */
#lightbox-overlay {
    position: fixed; inset: 0; z-index: 99999;
    background: rgba(0,0,0,.92);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity .25s;
    padding: 20px;
}
#lightbox-overlay.open { opacity: 1; pointer-events: auto; }
#lightbox-img {
    width: 90vw;
    height: 85vh;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 30px 80px rgba(0,0,0,.6);
    transform: scale(.92); transition: transform .28s cubic-bezier(.34,1.56,.64,1);
    user-select: none;
    background: transparent;
}
#lightbox-overlay.open #lightbox-img { transform: scale(1); }
#lightbox-close {
    position: fixed; top: 18px; right: 22px;
    background: rgba(255,255,255,.12); backdrop-filter: blur(6px);
    color: #fff; border: none; cursor: pointer;
    width: 44px; height: 44px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; font-weight: 900; transition: background .15s;
    z-index: 100000;
}
#lightbox-close:hover { background: rgba(255,255,255,.22); }
#lightbox-nav-prev, #lightbox-nav-next {
    position: fixed; top: 50%; transform: translateY(-50%);
    background: rgba(255,255,255,.12); backdrop-filter: blur(6px);
    color: #fff; border: none; cursor: pointer;
    width: 48px; height: 48px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    transition: background .15s; z-index: 100000;
}
#lightbox-nav-prev { left: 16px; }
#lightbox-nav-next { right: 16px; }
#lightbox-nav-prev:hover, #lightbox-nav-next:hover { background: rgba(255,255,255,.28); }
#lightbox-counter {
    position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
    background: rgba(0,0,0,.5); color: #fff;
    font-size: 13px; font-weight: 700;
    padding: 5px 16px; border-radius: 999px;
    z-index: 100000;
}
</style>

<main class="max-w-7xl mx-auto px-6 py-12">
    <!-- Breadcrumb -->
    <nav class="text-sm text-on-surface-variant mb-8">
        <a href="<?= SITE_URL ?>/" class="hover:text-primary">Trang chủ</a>
        <span class="mx-2">›</span>
        <a href="<?= SITE_URL ?>/shop.php" class="hover:text-primary">Sản phẩm</a>
        <span class="mx-2">›</span>
        <span class="font-medium text-primary"><?= e($product['name']) ?></span>
    </nav>

    <!-- Product Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-24">
        <!-- Gallery -->
        <div>
            <div class="bg-white rounded-2xl overflow-hidden p-8 mb-4 relative border border-slate-100 shadow-sm" id="main-image-wrapper">
                <img id="main-image" src="<?= e($product['thumbnail']) ?>" alt="<?= e($product['name']) ?>"
                     class="w-full h-[400px] object-contain transition-all duration-300 cursor-zoom-in"
                     onclick="openLightbox(0)"/>
                <!-- Zoom button -->
                <button class="zoom-btn" onclick="openLightbox(0)" title="Phóng to ảnh" aria-label="Phóng to">
                    <span class="material-symbols-outlined">zoom_out_map</span>
                </button>
            </div>
            <?php if (!empty($images)): ?>
            <div class="thumbnail-strip-wrapper" id="thumbnail-strip-wrapper">
                <div class="thumbnail-strip" id="thumbnail-strip">
                    <img src="<?= e($product['thumbnail']) ?>" id="thumb-0"
                         class="thumbnail-btn w-20 h-20 object-contain bg-white rounded-xl p-2 cursor-pointer border-2 border-primary shadow-sm flex-shrink-0"
                         onclick="switchImage(this, '<?= e($product['thumbnail']) ?>')"/>
                    <?php foreach ($images as $idx => $img): ?>
                    <img src="<?= e($img) ?>" id="thumb-<?= $idx + 1 ?>"
                         class="thumbnail-btn w-20 h-20 object-contain bg-white rounded-xl p-2 cursor-pointer border-2 border-transparent hover:border-primary transition-colors shadow-sm flex-shrink-0"
                         onclick="switchImage(this, '<?= e($img) ?>')"/>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="space-y-5">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-secondary"><?= e($product['category_name'] ?? $product['brand']) ?></span>
                <h1 class="text-3xl md:text-4xl font-black font-headline text-primary mt-1"><?= e($product['name']) ?></h1>
                <!-- Rating -->
                <div class="flex items-center gap-3 mt-3">
                    <div class="flex text-amber-400">
                        <?php for ($i=1;$i<=5;$i++): ?>
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings:'FILL' <?= $i <= round($product['rating']) ? '1' : '0' ?>;">star</span>
                        <?php endfor; ?>
                    </div>
                    <span class="font-bold text-primary"><?= number_format($product['rating'],1) ?></span>
                    <span class="text-on-surface-variant text-sm">(<?= count($reviews) ?> đánh giá)</span>
                    <span class="text-on-surface-variant text-sm">|</span>
                    <span class="text-on-surface-variant text-sm">Đã bán <?= $product['sold_count'] ?></span>
                </div>
            </div>

            <!-- === ACTION SHORTCUTS (Yêu thích | Hỏi đáp | Thông số | So sánh) === -->
            <div class="product-actions-bar">
                <button class="action-shortcut" onclick="toggleWishlist()" id="wishlist-btn">
                    <span class="material-symbols-outlined" id="wishlist-icon">favorite</span>
                    <span>Yêu thích</span>
                </button>
                <button class="action-shortcut" onclick="switchTab('qa')">
                    <span class="material-symbols-outlined">chat_bubble</span>
                    <span>Hỏi đáp<?= $questionCount > 0 ? " ($questionCount)" : '' ?></span>
                </button>
                <button class="action-shortcut" onclick="openSpecsModal()">
                    <span class="material-symbols-outlined">memory</span>
                    <span>Thông số</span>
                </button>
                <button class="action-shortcut" onclick="addToCompare()" id="compare-btn">
                    <span class="material-symbols-outlined">compare</span>
                    <span>So sánh</span>
                </button>
            </div>

            <?php if ($isFlashSaleActive): 
                $pct = $flashSaleItem['stock_total'] > 0 ? min(100, round($flashSaleItem['stock_sold']/$flashSaleItem['stock_total']*100)) : 0;
            ?>
            <!-- Flash Sale Active Banner -->
            <div class="bg-gradient-to-r from-red-600 to-rose-600 rounded-2xl p-4 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="bg-white text-red-600 text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wider animate-pulse">⚡ FLASH SALE ĐANG DIỄN RA</span>
                    </div>
                    <p class="text-white/90 text-sm font-bold mt-1.5"><?= e($flashSaleItem['campaign_name']) ?></p>
                    
                    <!-- Progress Bar -->
                    <div class="mt-3 w-64">
                        <div class="flex justify-between text-[11px] font-bold mb-1">
                            <span>Đã bán: <?= $flashSaleItem['stock_sold'] ?>/<?= $flashSaleItem['stock_total'] ?></span>
                            <span><?= $pct ?>%</span>
                        </div>
                        <div class="w-full bg-red-950/40 rounded-full h-2 overflow-hidden">
                            <div class="bg-yellow-300 h-full rounded-full" style="width: <?= $pct ?>%"></div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col items-start md:items-end">
                    <span class="text-[10px] uppercase tracking-wider text-white/80 font-bold">Thời gian còn lại</span>
                    <div class="flex gap-1.5 mt-1" data-countdown="<?= date('c', strtotime($flashSaleItem['end_time'])) ?>">
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-hours>00</span>
                        <span class="font-bold">:</span>
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-minutes>00</span>
                        <span class="font-bold">:</span>
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-seconds>00</span>
                    </div>
                </div>
            </div>
            <?php elseif ($isFlashSaleUpcoming): ?>
            <!-- Flash Sale Upcoming Banner -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-4 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="bg-white text-blue-600 text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wider">⚡ SẮP DIỄN RA</span>
                    </div>
                    <p class="text-white/90 text-sm font-bold mt-1.5"><?= e($upcomingFlashItem['campaign_name']) ?></p>
                    <p class="text-yellow-300 text-xs font-bold mt-1">Giá Flash Sale dự kiến: <span class="text-sm font-black"><?= formatPrice($upcomingFlashItem['flash_price']) ?></span></p>
                </div>
                <div class="flex flex-col items-start md:items-end">
                    <span class="text-[10px] uppercase tracking-wider text-white/80 font-bold">Bắt đầu sau</span>
                    <div class="flex gap-1.5 mt-1" data-countdown="<?= date('c', strtotime($upcomingFlashItem['start_time'])) ?>">
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-hours>00</span>
                        <span class="font-bold">:</span>
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-minutes>00</span>
                        <span class="font-bold">:</span>
                        <span class="bg-white/20 text-white font-black px-2.5 py-1.5 rounded-lg text-sm" data-countdown-seconds>00</span>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Price & Promotion Box -->
            <div class="py-4 border-y border-surface-container-highest">
                <div class="flex items-baseline gap-4 mb-4">
                    <span id="main-price-display" class="text-4xl font-black text-error"><?= formatPrice($product['price']) ?></span>
                    <span id="main-original-price" class="text-on-surface-variant text-lg line-through<?= (!$product['original_price'] || $product['original_price'] <= $product['price']) ? ' hidden' : '' ?>"><?= $product['original_price'] ? formatPrice($product['original_price']) : '' ?></span>
                    <span id="main-discount-badge" class="bg-error text-white text-xs font-black px-3 py-1 rounded-full<?= (!$product['original_price'] || $product['original_price'] <= $product['price']) ? ' hidden' : '' ?>">
                        -<?= ($product['original_price'] && $product['original_price'] > $product['price']) ? discountPercent($product['original_price'], $product['price']) : 0 ?>%
                    </span>
                </div>

                <!-- Promotion Box -->
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <h4 class="font-bold text-red-700 flex items-center gap-2 mb-3 text-sm">
                        <span class="material-symbols-outlined text-lg">featured_seasonal_and_gifts</span>
                        Khuyến mãi cực hot
                    </h4>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                            Thu cũ đổi mới trợ giá đến 2 triệu đồng
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                            Giảm thêm 5% tối đa 500.000đ khi thanh toán qua VNPAY-QR
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                            Ưu đãi học sinh sinh viên: Giảm thêm 300.000đ (Yêu cầu thẻ HSSV)
                        </li>
                    </ul>
                </div>
            </div>


            <!-- Color -->
            <?php if (!empty($colors)): ?>
            <div>
                <label class="text-sm font-black text-on-surface-variant block mb-3">Màu sắc</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <?php
                    $firstAvailableFound = false;
                    foreach ($colors as $i => $color):
                        $isInStock = !isset($color['in_stock']) || $color['in_stock'] === true;
                        $isChecked = (!$firstAvailableFound && $isInStock) ? 'checked' : '';
                        if ($isChecked) $firstAvailableFound = true;
                        $colorImg = !empty($color['img_url']) ? $color['img_url'] : $product['thumbnail'];
                    ?>
                    <label class="relative <?= $isInStock ? 'cursor-pointer' : 'cursor-not-allowed opacity-50' ?> group">
                        <input type="radio" name="product_color" value="<?= e($color['name']) ?>"
                               class="peer absolute opacity-0 w-0 h-0"
                               <?= $isChecked ?>
                               <?= $isInStock ? '' : 'disabled' ?>
                               data-modifier="<?= (float)($color['price_modifier']??0) ?>"
                               data-price="<?= (isset($color['price']) && $color['price'] !== null) ? (float)$color['price'] : 0 ?>"
                               data-original-price="<?= (isset($color['original_price']) && $color['original_price'] !== null) ? (float)$color['original_price'] : 0 ?>"
                               data-img="<?= e($colorImg) ?>"
                               onchange="updateVariantPrice()"/>
                        <div class="border-2 border-outline-variant rounded-xl p-3 flex flex-col md:flex-row items-center gap-3 transition-colors bg-white <?= $isInStock ? 'hover:border-primary peer-checked:border-error peer-checked:bg-error/5' : 'bg-slate-50' ?>">
                            <img src="<?= e($colorImg) ?>" class="w-10 h-10 object-contain rounded"/>
                            <div class="flex-1 text-center md:text-left">
                                <p class="text-sm font-bold text-on-surface leading-tight"><?= e($color['name']) ?></p>
                                <p class="text-on-surface-variant text-xs mt-0.5 variant-price-display"><?= $isInStock ? '' : 'Hết hàng' ?></p>
                            </div>
                        </div>
                        <?php if ($isInStock): ?>
                        <div class="absolute top-0 right-0 bg-error text-white w-5 h-5 rounded-bl-lg rounded-tr-lg flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-[14px] font-bold">check</span>
                        </div>
                        <?php endif; ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Storage -->
            <?php if (!empty($storage)): ?>
            <div>
                <label class="text-sm font-black text-on-surface-variant block mb-3 mt-2">Phiên bản</label>
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
                    <?php
                    $firstStorageFound = false;
                    foreach ($storage as $i => $s):
                        $isInStock = !isset($s['in_stock']) || $s['in_stock'] === true;
                        $isChecked = (!$firstStorageFound && $isInStock) ? 'checked' : '';
                        if ($isChecked) $firstStorageFound = true;
                    ?>
                    <label class="relative <?= $isInStock ? 'cursor-pointer' : 'cursor-not-allowed opacity-50' ?> group">
                        <input type="radio" name="product_storage" value="<?= e($s['name']) ?>"
                               class="peer absolute opacity-0 w-0 h-0"
                               <?= $isChecked ?>
                               <?= $isInStock ? '' : 'disabled' ?>
                               data-modifier="<?= (float)($s['price_modifier']??0) ?>"
                               data-price="<?= (isset($s['price']) && $s['price'] !== null) ? (float)$s['price'] : 0 ?>"
                               data-original-price="<?= (isset($s['original_price']) && $s['original_price'] !== null) ? (float)$s['original_price'] : 0 ?>"
                               onchange="updateVariantPrice()"/>
                        <div class="border-2 border-outline-variant rounded-xl py-4 flex flex-col items-center justify-center transition-colors bg-white <?= $isInStock ? 'hover:border-primary peer-checked:border-error peer-checked:bg-error/5' : 'bg-slate-50' ?>">
                            <span class="text-sm font-bold text-on-surface"><?= e($s['name']) ?></span>
                            <?php if (!$isInStock): ?>
                            <span class="text-[10px] text-slate-400 font-bold uppercase mt-1">Hết hàng</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($isInStock): ?>
                        <div class="absolute top-0 right-0 bg-error text-white w-5 h-5 rounded-bl-lg rounded-tr-lg flex items-center justify-center opacity-0 peer-checked:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-[14px] font-bold">check</span>
                        </div>
                        <?php endif; ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quantity -->
            <div class="flex items-center gap-4">
                <label class="text-xs font-black uppercase tracking-wider text-on-surface-variant">Số lượng:</label>
                <div class="flex items-center border-2 border-outline-variant rounded-full overflow-hidden">
                    <button onclick="changeQty(-1)" class="px-4 py-2 hover:bg-surface-container-high transition-all font-bold text-xl" <?= $product['stock'] > 0 ? '' : 'disabled' ?>>−</button>
                    <input id="qty-input" type="number" value="<?= $product['stock'] > 0 ? 1 : 0 ?>" min="1" max="<?= max(1, $product['stock']) ?>"
                           class="w-16 text-center border-none bg-transparent font-bold text-lg focus:ring-0" <?= $product['stock'] > 0 ? '' : 'disabled' ?>/>
                    <button onclick="changeQty(1)" class="px-4 py-2 hover:bg-surface-container-high transition-all font-bold text-xl" <?= $product['stock'] > 0 ? '' : 'disabled' ?>>+</button>
                </div>
                <span class="text-xs text-on-surface-variant" id="product-stock-display">Còn <?= $product['stock'] ?> sản phẩm</span>
            </div>

            <!-- CTA Buttons -->
            <div class="flex gap-4 pt-2">
                <?php if ($product['stock'] > 0): ?>
                <button id="add-to-cart-btn" onclick="addToCartFull()"
                        class="flex-1 py-4 border-2 border-primary text-primary rounded-full font-bold text-lg hover:bg-primary hover:text-white transition-all">
                    Thêm vào giỏ
                </button>
                <button id="buy-now-btn" onclick="buyNow()"
                        class="flex-1 py-4 bg-gradient-to-r from-error to-red-700 text-white rounded-full font-bold text-lg hover:opacity-90 transition-all shadow-lg shadow-error/20">
                    Mua ngay
                </button>
                <?php else: ?>
                <button id="add-to-cart-btn" disabled
                        class="flex-1 py-4 bg-slate-200 text-slate-400 rounded-full font-bold text-lg cursor-not-allowed">
                    Hết hàng
                </button>
                <button id="buy-now-btn" disabled
                        class="flex-1 py-4 bg-slate-200 text-slate-400 rounded-full font-bold text-lg cursor-not-allowed hidden">
                </button>
                <?php endif; ?>
            </div>

            <!-- Quick Specs (top 3) -->
            <?php if (!empty($specs)): ?>
            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-surface-container-highest">
                <?php $specList = array_slice($specs, 0, 3, true); foreach ($specList as $k => $v): ?>
                <div class="text-center bg-surface-container-low p-3 rounded-xl">
                    <p class="text-xs text-on-surface-variant font-medium"><?= e($k) ?></p>
                    <p class="text-sm font-bold text-primary mt-1"><?= e($v) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-16">
        <div class="flex border-b-2 border-surface-container-highest mb-8 overflow-x-auto">
            <?php
            $tabs = [
                'desc'    => 'Mô tả',
                'specs'   => 'Thông số kỹ thuật',
                'reviews' => 'Đánh giá (' . count($reviews) . ')',
                'qa'      => 'Hỏi đáp (' . $questionCount . ')',
            ];
            foreach ($tabs as $tabId => $tabLabel):
            ?>
            <button onclick="switchTab('<?= $tabId ?>')"
                    id="tab-btn-<?= $tabId ?>"
                    class="tab-btn px-6 py-3 font-bold text-sm border-b-2 -mb-[2px] transition-all whitespace-nowrap
                           <?= $tabId === 'desc' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' ?>">
                <?= $tabLabel ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Description Tab -->
        <div id="tab-desc" class="tab-content">
            <div class="prose max-w-none text-on-surface-variant leading-relaxed">
                <?= nl2br(e($product['description'])) ?>
            </div>
        </div>

        <!-- Specs Tab -->
        <div id="tab-specs" class="tab-content hidden">
            <?php if (!empty($specsGrouped)): ?>
            <!-- Grouped specs (new format) -->
            <div class="mb-4 flex gap-3 flex-wrap">
                <?php $groupIdx = 0; foreach ($specsGrouped as $groupName => $groupSpecs): ?>
                <button class="specs-group-nav-btn px-4 py-2 rounded-full text-sm font-bold border-2 transition-all
                    <?= $groupIdx === 0 ? 'border-error text-error bg-error/5' : 'border-slate-200 text-slate-600 hover:border-error hover:text-error' ?>"
                    onclick="scrollToSpecGroup('spec-group-<?= $groupIdx ?>', this)">
                    <?= e($groupName) ?>
                </button>
                <?php $groupIdx++; endforeach; ?>
            </div>
            <?php $groupIdx = 0; foreach ($specsGrouped as $groupName => $groupSpecs): ?>
            <div id="spec-group-<?= $groupIdx ?>" class="specs-group mb-8">
                <h3 class="font-black text-lg text-primary mb-4 pb-2 border-b-2 border-red-100"><?= e($groupName) ?></h3>
                <div class="rounded-xl overflow-hidden border border-slate-100">
                    <?php foreach ($groupSpecs as $specKey => $specVal): ?>
                    <div class="flex bg-white border-b border-slate-50 last:border-b-0">
                        <div class="px-5 py-3 font-semibold text-sm text-blue-600 w-48 flex-shrink-0 bg-slate-50"><?= e($specKey) ?></div>
                        <div class="px-5 py-3 text-sm text-slate-700 flex-1"><?= e(is_array($specVal) ? implode(', ', $specVal) : $specVal) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php $groupIdx++; endforeach; ?>
            <?php else: ?>
            <!-- Flat specs (old format) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <?php foreach ($specs as $key => $val): ?>
                <div class="flex bg-surface-container-low rounded-xl overflow-hidden">
                    <div class="bg-surface-container-high px-5 py-3 font-bold text-sm text-primary w-48 flex-shrink-0"><?= e($key) ?></div>
                    <div class="px-5 py-3 text-sm text-on-surface"><?= e(is_array($val) ? implode(', ', $val) : $val) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Button to open full modal -->
            <button onclick="openSpecsModal()" class="mt-6 flex items-center gap-2 px-6 py-3 border-2 border-primary text-primary rounded-full font-bold hover:bg-primary hover:text-white transition-all">
                <span class="material-symbols-outlined text-sm">open_in_full</span>
                Xem đầy đủ thông số kỹ thuật
            </button>
        </div>

        <!-- Reviews Tab -->
        <div id="tab-reviews" class="tab-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Write Review Form -->
                <div class="lg:col-span-1">
                    <div class="bg-surface-container-low p-6 rounded-2xl sticky top-24">
                        <h3 class="font-black text-lg text-primary mb-4">Gửi đánh giá của bạn</h3>
                        <form id="review-form" onsubmit="submitReview(event)">
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-600 mb-2">Đánh giá sao <span class="text-red-500">*</span></label>
                                <div class="flex flex-row-reverse justify-end gap-1 star-rating">
                                    <input type="radio" id="star5" name="rating" value="5" class="hidden peer" required/>
                                    <label for="star5" class="material-symbols-outlined text-2xl text-slate-300 cursor-pointer peer-checked:text-amber-400 hover:text-amber-400 peer-checked:!font-variation-settings:'FILL' 1" style="font-variation-settings:'FILL' 1;">star</label>
                                    <input type="radio" id="star4" name="rating" value="4" class="hidden peer"/>
                                    <label for="star4" class="material-symbols-outlined text-2xl text-slate-300 cursor-pointer peer-checked:text-amber-400 hover:text-amber-400 peer-checked:!font-variation-settings:'FILL' 1" style="font-variation-settings:'FILL' 1;">star</label>
                                    <input type="radio" id="star3" name="rating" value="3" class="hidden peer"/>
                                    <label for="star3" class="material-symbols-outlined text-2xl text-slate-300 cursor-pointer peer-checked:text-amber-400 hover:text-amber-400 peer-checked:!font-variation-settings:'FILL' 1" style="font-variation-settings:'FILL' 1;">star</label>
                                    <input type="radio" id="star2" name="rating" value="2" class="hidden peer"/>
                                    <label for="star2" class="material-symbols-outlined text-2xl text-slate-300 cursor-pointer peer-checked:text-amber-400 hover:text-amber-400 peer-checked:!font-variation-settings:'FILL' 1" style="font-variation-settings:'FILL' 1;">star</label>
                                    <input type="radio" id="star1" name="rating" value="1" class="hidden peer"/>
                                    <label for="star1" class="material-symbols-outlined text-2xl text-slate-300 cursor-pointer peer-checked:text-amber-400 hover:text-amber-400 peer-checked:!font-variation-settings:'FILL' 1" style="font-variation-settings:'FILL' 1;">star</label>
                                </div>
                                <style>
                                    .star-rating label:hover, .star-rating label:hover ~ label { color: #fbbf24 !important; }
                                    .star-rating input:checked ~ label { color: #fbbf24 !important; }
                                </style>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-600 mb-1">Họ tên <span class="text-red-500">*</span></label>
                                <input type="text" id="review-name" name="author_name" required
                                       value="<?= e(($_SESSION['user_name'] ?? '')) ?>"
                                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-primary"/>
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-slate-600 mb-1">Nhận xét <span class="text-red-500">*</span></label>
                                <textarea id="review-comment" name="comment" required rows="3" minlength="10"
                                          placeholder="Chia sẻ cảm nhận của bạn về sản phẩm (ít nhất 10 ký tự)"
                                          class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-primary resize-none"></textarea>
                            </div>
                            <button type="submit" id="review-submit-btn"
                                    class="w-full py-3 bg-primary text-white rounded-xl font-bold text-sm hover:bg-primary-container transition-all flex items-center justify-center gap-2">
                                Gửi đánh giá
                            </button>
                            <div id="review-feedback" class="mt-3 hidden text-sm font-bold"></div>
                        </form>
                    </div>
                </div>

                <!-- Reviews List -->
                <div class="lg:col-span-2">
                    <h3 class="font-black text-lg text-primary mb-6">Đánh giá từ khách hàng</h3>
                    <div id="reviews-list" class="space-y-6">
                        <?php if (empty($reviews)): ?>
                        <p id="empty-reviews-msg" class="text-on-surface-variant text-center py-12 bg-surface-container-low rounded-2xl">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
                        <?php else: ?>
                        <?php foreach ($reviews as $r): ?>
                        <div class="bg-surface-container-low p-6 rounded-2xl">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-10 h-10 bg-primary-fixed rounded-full flex items-center justify-center font-bold text-primary">
                                    <?= strtoupper(substr($r['author_name'] ?? ($r['first_name'] ?? 'K'), 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800"><?= e($r['author_name'] ?? ($r['first_name'] . ' ' . $r['last_name'])) ?></p>
                                    <div class="flex text-amber-400">
                                        <?php for ($i=1;$i<=5;$i++): ?><span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' <?= $i<=$r['rating']?'1':'0' ?>;">star</span><?php endfor; ?>
                                    </div>
                                </div>
                                <span class="ml-auto text-xs text-on-surface-variant"><?= date('d/m/Y', strtotime($r['created_at'])) ?></span>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed"><?= nl2br(e($r['comment'])) ?></p>
                            <?php if (!empty($r['reply'])): ?>
                            <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl relative ml-6 md:ml-12">
                                <div class="absolute -top-2 left-6 w-4 h-4 bg-blue-50 border-t border-l border-blue-100 transform rotate-45"></div>
                                <div class="flex items-center gap-2 mb-2 relative z-10">
                                    <span class="material-symbols-outlined text-blue-600 text-[18px]" style="font-variation-settings:'FILL' 1;">admin_panel_settings</span>
                                    <span class="font-bold text-sm text-blue-800 flex items-center gap-1">Quản trị viên V-Tech <span class="material-symbols-outlined text-[14px] text-blue-500" style="font-variation-settings:'FILL' 1;">verified</span></span>
                                </div>
                                <p class="text-sm text-slate-700 relative z-10"><?= nl2br(e($r['reply'])) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Q&A Tab -->
        <div id="tab-qa" class="tab-content hidden">
            <div class="max-w-3xl">
                <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-100 rounded-2xl p-6 mb-8">
                    <h3 class="font-black text-lg text-slate-800 mb-1 flex items-center gap-2">
                        <span class="material-symbols-outlined text-error">help</span>
                        Đặt câu hỏi về sản phẩm
                    </h3>
                    <p class="text-sm text-slate-500 mb-5">Câu hỏi của bạn sẽ được chuyển ngay đến đội ngũ quản lý và nhân viên tư vấn. Chúng tôi sẽ phản hồi sớm nhất có thể.</p>
                    <form id="qa-form" onsubmit="submitQuestion(event)">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Họ tên <span class="text-red-500">*</span></label>
                                <input type="text" id="qa-name" name="author_name" required
                                       value="<?= e(($_SESSION['user_name'] ?? '')) ?>"
                                       placeholder="Nguyễn Văn A"
                                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none transition"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                                <input type="email" id="qa-email" name="email"
                                       value="<?= e(($_SESSION['user_email'] ?? '')) ?>"
                                       placeholder="email@example.com"
                                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none transition"/>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Câu hỏi <span class="text-red-500">*</span></label>
                            <textarea id="qa-question" name="question" required rows="3"
                                      maxlength="1000"
                                      placeholder="Ví dụ: Sản phẩm này có hỗ trợ sạc nhanh 65W không?"
                                      class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none transition resize-none"></textarea>
                            <p class="text-xs text-slate-400 mt-1">Tối đa 1000 ký tự</p>
                        </div>
                        <button type="submit" id="qa-submit-btn"
                                class="px-8 py-3 bg-error text-white rounded-full font-bold text-sm hover:bg-red-700 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">send</span>
                            Gửi câu hỏi
                        </button>
                        <div id="qa-feedback" class="mt-3 hidden"></div>
                    </form>
                </div>

                <!-- Questions List -->
                <div>
                    <h3 class="font-black text-base text-slate-700 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-sm">forum</span>
                        Câu hỏi từ khách hàng
                        <?php if ($questionCount > 0): ?>
                        <span class="bg-slate-100 text-slate-500 text-xs font-bold px-2 py-0.5 rounded-full"><?= $questionCount ?></span>
                        <?php endif; ?>
                    </h3>
                    <div id="qa-list">
                        <?php if (empty($questions)): ?>
                        <div class="text-center py-10 text-slate-400">
                            <span class="material-symbols-outlined text-4xl block mb-2">chat_bubble_outline</span>
                            <p class="text-sm">Chưa có câu hỏi nào. Hãy đặt câu hỏi đầu tiên!</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($questions as $q): ?>
                        <div class="qa-card">
                            <div class="qa-question">
                                <span class="material-symbols-outlined text-error text-lg flex-shrink-0" style="font-variation-settings:'FILL' 1;">help</span>
                                <p><?= e($q['question']) ?></p>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span class="font-semibold"><?= e($q['author_name'] ?: 'Khách hàng') ?></span>
                                <span>•</span>
                                <span><?= date('d/m/Y', strtotime($q['created_at'])) ?></span>
                                <?php if ($q['status'] === 'pending'): ?>
                                <span class="qa-pending-badge">
                                    <span class="material-symbols-outlined text-[12px]">schedule</span>
                                    Đang chờ trả lời
                                </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($q['status'] === 'answered' && $q['answer']): ?>
                            <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-xl relative ml-6 md:ml-12">
                                <div class="absolute -top-2 left-6 w-4 h-4 bg-blue-50 border-t border-l border-blue-100 transform rotate-45"></div>
                                <div class="flex items-center gap-2 mb-2 relative z-10">
                                    <span class="material-symbols-outlined text-blue-600 text-[18px]" style="font-variation-settings:'FILL' 1;">admin_panel_settings</span>
                                    <span class="font-bold text-sm text-blue-800 flex items-center gap-1">Quản trị viên V-Tech (<?= e($q['answered_by'] ?: 'Hỗ trợ') ?>) <span class="material-symbols-outlined text-[14px] text-blue-500" style="font-variation-settings:'FILL' 1;">verified</span></span>
                                </div>
                                <p class="text-sm text-slate-700 relative z-10"><?= nl2br(e($q['answer'])) ?></p>
                                <?php if ($q['answered_at']): ?>
                                <p class="text-xs text-slate-400 mt-2 text-right relative z-10"><?= date('d/m/Y H:i', strtotime($q['answered_at'])) ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <section>
        <h2 class="text-2xl font-black font-headline text-primary mb-8">Sản phẩm liên quan</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($related as $rp): ?>
            <a href="<?= SITE_URL ?>/product.php?id=<?= $rp['id'] ?>" class="bg-white rounded-2xl p-5 hover:shadow-lg transition-all group">
                <img src="<?= e($rp['thumbnail']) ?>" alt="<?= e($rp['name']) ?>" class="w-full h-36 object-contain group-hover:scale-105 transition-transform mb-4"/>
                <p class="font-bold text-primary text-sm line-clamp-2"><?= e($rp['name']) ?></p>
                <p class="text-error font-black mt-1"><?= formatPrice($rp['price']) ?></p>
                <!-- Mini compare button -->
                <button onclick="event.preventDefault(); addToCompareById(<?= $rp['id'] ?>, '<?= e($rp['name']) ?>', '<?= e($rp['thumbnail']) ?>')"
                        class="mt-2 text-xs text-slate-400 hover:text-error flex items-center gap-1 transition-colors">
                    <span class="material-symbols-outlined text-[14px]">compare</span> So sánh
                </button>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<!-- ============================================
     SPECS MODAL (Tabbed like CellphoneS)
================================================ -->
<div id="specs-modal-overlay" onclick="closeSpecsModal(event)">
    <div id="specs-modal">
        <div class="specs-modal-header">
            <span>Thông số kĩ thuật</span>
            <button onclick="closeSpecsModalDirect()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 transition-colors text-slate-400 hover:text-slate-700 text-lg font-bold">✕</button>
        </div>

        <?php if (!empty($specsGrouped)): ?>
        <!-- Tabbed groups -->
        <div class="specs-tabs-wrapper" id="specs-tabs-wrapper">
            <button class="specs-tabs-arrow specs-tabs-arrow-left" onclick="specsTabsScroll(-1)" tabindex="-1">
                <span class="material-symbols-outlined" style="font-size:16px">chevron_left</span>
            </button>
            <button class="specs-tabs-arrow specs-tabs-arrow-right" onclick="specsTabsScroll(1)" tabindex="-1">
                <span class="material-symbols-outlined" style="font-size:16px">chevron_right</span>
            </button>
            <div class="specs-modal-tabs" id="specs-modal-tab-bar">
                <?php $gIdx = 0; foreach ($specsGrouped as $groupName => $groupSpecs): ?>
                <button class="specs-tab-btn <?= $gIdx === 0 ? 'active' : '' ?>"
                        onclick="switchSpecsTab(this, 'smt-<?= $gIdx ?>')">
                    <?= e($groupName) ?>
                </button>
                <?php $gIdx++; endforeach; ?>
            </div>
        </div>
        <div class="specs-modal-body">
            <?php $gIdx = 0; foreach ($specsGrouped as $groupName => $groupSpecs): ?>
            <div id="smt-<?= $gIdx ?>" class="specs-group <?= $gIdx !== 0 ? 'hidden' : '' ?>">
                <div class="specs-group-title"><?= e($groupName) ?></div>
                <table class="specs-table w-full">
                    <?php foreach ($groupSpecs as $sKey => $sVal): ?>
                    <tr>
                        <td><?= e($sKey) ?></td>
                        <td><?= e(is_array($sVal) ? implode(', ', $sVal) : $sVal) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <?php $gIdx++; endforeach; ?>
        </div>
        <?php elseif (!empty($specs)): ?>
        <!-- Flat specs fallback in modal -->
        <div class="specs-modal-body">
            <table class="specs-table w-full">
                <?php foreach ($specs as $sKey => $sVal): ?>
                <tr>
                    <td><?= e($sKey) ?></td>
                    <td><?= e(is_array($sVal) ? implode(', ', $sVal) : $sVal) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php else: ?>
        <div class="specs-modal-body">
            <p class="text-slate-400 text-center py-10">Chưa có thông số kỹ thuật cho sản phẩm này.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================
     COMPARE BAR (fixed bottom)
================================================ -->
<div id="compare-bar" class="compare-bar">
    <div class="flex items-center gap-3">
        <span class="text-white text-sm font-bold">So sánh sản phẩm:</span>
        <div class="flex gap-3">
            <div class="compare-slot" id="cslot-0">
                <span class="material-symbols-outlined compare-slot-empty-icon">add</span>
            </div>
            <div class="compare-slot" id="cslot-1">
                <span class="material-symbols-outlined compare-slot-empty-icon">add</span>
            </div>
            <div class="compare-slot" id="cslot-2">
                <span class="material-symbols-outlined compare-slot-empty-icon">add</span>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <button onclick="clearCompare()" class="text-slate-400 text-sm hover:text-white transition-colors">Xóa tất cả</button>
        <button onclick="goCompare()" class="px-6 py-2 bg-error text-white rounded-full font-bold text-sm hover:bg-red-700 transition-all">
            So sánh ngay
        </button>
    </div>
</div>

<!-- ============================================
     IMAGE LIGHTBOX
================================================ -->
<div id="lightbox-overlay" onclick="lightboxOverlayClick(event)">
    <button id="lightbox-nav-prev" onclick="lightboxNav(-1)" title="Ảnh trước">
        <span class="material-symbols-outlined">chevron_left</span>
    </button>
    <img id="lightbox-img" src="" alt="Phóng to ảnh sản phẩm"/>
    <button id="lightbox-nav-next" onclick="lightboxNav(1)" title="Ảnh tiếp theo">
        <span class="material-symbols-outlined">chevron_right</span>
    </button>
    <button id="lightbox-close" onclick="closeLightbox()" title="Đóng (Esc)">&#10005;</button>
    <div id="lightbox-counter"></div>
</div>

<script>
    const productId          = <?= $product['id'] ?>;
    const productName        = <?= json_encode($product['name']) ?>;
    const productThumbnail   = <?= json_encode($product['thumbnail']) ?>;
    const basePrice          = <?= (float)$product['price'] ?>;
    const baseOriginalPrice  = <?= (float)($product['original_price'] ?? 0) ?>;
    const siteUrl            = <?= json_encode(SITE_URL) ?>;

    // ===================== PRICE LOGIC =====================
    function formatCurrency(val) {
        return new Intl.NumberFormat('vi-VN').format(val) + 'đ';
    }
    const variants = <?= $variantsJson ?>;
    // Flash sale data: mảng các item flash sale có thể theo biến thể
    const flashSaleMap = <?= json_encode($flashSaleMap ?? []) ?>;

    /**
     * Normalize chuỗi: trim + lowercase để so sánh không phân biệt hoa thường / khoảng trắng
     */
    function normalizeStr(s) {
        return (s || '').trim().toLowerCase();
    }

    /**
     * Tìm flash sale đúng cho biến thể đang chọn.
     * Ưu tiên: chính xác (màu+dung lượng) > chỉ màu > chỉ dung lượng > toàn bộ (cả 2 null)
     * So sánh case-insensitive và trim để tránh lệch giá.
     */
    function findFlashSaleForVariant(colorName, storageName) {
        if (!flashSaleMap || flashSaleMap.length === 0) return null;
        const nColor   = normalizeStr(colorName);
        const nStorage = normalizeStr(storageName);

        // 1. Exact match (color + storage khớp cả hai)
        let match = flashSaleMap.find(f =>
            normalizeStr(f.variant_color)   === nColor &&
            normalizeStr(f.variant_storage) === nStorage
        );
        if (match) return match;

        // 2. Chỉ match màu, storage bỏ trống trong flash sale (áp dụng mọi storage)
        if (nColor) {
            match = flashSaleMap.find(f =>
                normalizeStr(f.variant_color) === nColor && !f.variant_storage
            );
            if (match) return match;
        }

        // 3. Chỉ match dung lượng, màu bỏ trống trong flash sale (áp dụng mọi màu)
        if (nStorage) {
            match = flashSaleMap.find(f =>
                !f.variant_color && normalizeStr(f.variant_storage) === nStorage
            );
            if (match) return match;
        }

        // 4. Sale toàn bộ sản phẩm (cả 2 trường đều rỗng)
        return flashSaleMap.find(f => !f.variant_color && !f.variant_storage) || null;
    }

    function updateVariantPrice() {
        const colorInput   = document.querySelector('input[name="product_color"]:checked');
        const storageInput = document.querySelector('input[name="product_storage"]:checked');
        
        let colorMod = colorInput   ? parseFloat(colorInput.dataset.modifier   || 0) : 0;
        let storMod  = storageInput ? parseFloat(storageInput.dataset.modifier  || 0) : 0;
        let storagePrice    = storageInput ? parseFloat(storageInput.dataset.price         || 0) : 0;
        let storageOriginal = storageInput ? parseFloat(storageInput.dataset.originalPrice || 0) : 0;
        let colorPrice      = colorInput   ? parseFloat(colorInput.dataset.price           || 0) : 0;
        let colorOriginal   = colorInput   ? parseFloat(colorInput.dataset.originalPrice   || 0) : 0;
        
        // Tính giá biến thể gốc (trước khi áp flash)
        let variantBasePrice, variantOriginalPrice;
        if (storagePrice > 0) {
            variantBasePrice    = storagePrice;
            variantOriginalPrice = storageOriginal > 0 ? storageOriginal : storagePrice;
        } else if (colorPrice > 0) {
            variantBasePrice    = colorPrice;
            variantOriginalPrice = colorOriginal > 0 ? colorOriginal : colorPrice;
        } else {
            variantBasePrice    = basePrice + colorMod + storMod;
            variantOriginalPrice = baseOriginalPrice > 0 ? baseOriginalPrice + colorMod + storMod : 0;
        }
        
        // Kiểm tra Flash Sale có áp dụng cho biến thể này không
        const colorName   = colorInput   ? colorInput.value   : '';
        const storageName = storageInput ? storageInput.value : '';
        const flashItem   = findFlashSaleForVariant(colorName, storageName);
        
        let currentTotalPrice, currentOriginalPrice;
        if (flashItem) {
            // Có flash sale áp dụng: giá hiển thị = flash_price, gạch bỏ = giá biến thể gốc
            currentTotalPrice    = flashItem.flash_price;
            currentOriginalPrice = variantBasePrice; // Giá gạch bỏ = giá thực của biến thể
        } else {
            currentTotalPrice    = variantBasePrice;
            currentOriginalPrice = variantOriginalPrice;
        }
        
        if (colorInput && colorInput.dataset.img) {
            document.getElementById('main-image').src = colorInput.dataset.img;
        }
        
        const priceDisplay = document.getElementById('main-price-display');
        if (priceDisplay) priceDisplay.innerHTML = formatCurrency(currentTotalPrice);
        const origDisplay  = document.getElementById('main-original-price');
        const badgeDisplay = document.getElementById('main-discount-badge');
        
        if (origDisplay && badgeDisplay) {
            if (currentOriginalPrice > 0 && currentOriginalPrice > currentTotalPrice) {
                origDisplay.innerHTML = formatCurrency(currentOriginalPrice);
                origDisplay.classList.remove('hidden');
                origDisplay.style.display = '';
                const pct = Math.round((1 - currentTotalPrice / currentOriginalPrice) * 100);
                badgeDisplay.innerHTML = '-' + pct + '%';
                badgeDisplay.classList.remove('hidden');
                badgeDisplay.style.display = '';
            } else {
                origDisplay.classList.add('hidden');
                badgeDisplay.classList.add('hidden');
            }
        }
        
        document.querySelectorAll('input[name="product_color"]').forEach(inp => {
            if (inp.disabled) return;
            let displayElement = inp.parentElement.querySelector('.variant-price-display');
            if (displayElement) {
                let absPrice = parseFloat(inp.dataset.price || 0);
                let displayPrice;
                if (absPrice > 0) {
                    displayPrice = absPrice;
                } else {
                    let activeBasePrice = (storagePrice > 0) ? storagePrice : basePrice;
                    let activeStorMod = (storagePrice > 0) ? 0 : storMod;
                    displayPrice = activeBasePrice + parseFloat(inp.dataset.modifier || 0) + activeStorMod;
                }
                // Kiểm tra flash sale cho màu này
                const colorFlash = findFlashSaleForVariant(inp.value, storageName);
                if (colorFlash) {
                    displayElement.innerHTML = `<span class="text-red-600 font-bold">${formatCurrency(colorFlash.flash_price)}</span>`;
                } else {
                    displayElement.innerText = formatCurrency(displayPrice);
                }
            }
        });

        // Tồn kho theo phân loại (dùng lại colorName/storageName đã khai báo ở trên)
        const hasVariants = variants && variants.length > 0;
        
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        const buyNowBtn = document.getElementById('buy-now-btn');
        const stockDisplay = document.getElementById('product-stock-display');
        
        if (hasVariants && (colorName || storageName)) {
            let matchedVariant = variants.find(v => 
                (normalizeStr(v.color_name) === normalizeStr(colorName) || (!v.color_name && !colorName)) && 
                (normalizeStr(v.storage_name) === normalizeStr(storageName) || (!v.storage_name && !storageName))
            );
            
            if (matchedVariant) {
                if (stockDisplay) stockDisplay.innerText = `Còn ${matchedVariant.stock} sản phẩm (Phân loại)`;
                
                if (matchedVariant.stock <= 0) {
                    if (document.getElementById('qty-input')) document.getElementById('qty-input').max = 0;
                    if (addToCartBtn) {
                        addToCartBtn.disabled = true;
                        addToCartBtn.innerHTML = 'Hết hàng phân loại này';
                        addToCartBtn.classList.replace('border-primary', 'border-slate-300');
                        addToCartBtn.classList.replace('text-primary', 'text-slate-400');
                        addToCartBtn.classList.add('bg-slate-100', 'cursor-not-allowed');
                    }
                    if (buyNowBtn) {
                        buyNowBtn.disabled = true;
                        buyNowBtn.classList.add('hidden');
                    }
                } else {
                    if (document.getElementById('qty-input')) {
                        document.getElementById('qty-input').max = matchedVariant.stock;
                        if (parseInt(document.getElementById('qty-input').value) > matchedVariant.stock) {
                            document.getElementById('qty-input').value = matchedVariant.stock;
                        }
                    }
                    if (addToCartBtn) {
                        addToCartBtn.disabled = false;
                        addToCartBtn.innerHTML = 'Thêm vào giỏ';
                        addToCartBtn.classList.replace('border-slate-300', 'border-primary');
                        addToCartBtn.classList.replace('text-slate-400', 'text-primary');
                        addToCartBtn.classList.remove('bg-slate-100', 'cursor-not-allowed');
                    }
                    if (buyNowBtn) {
                        buyNowBtn.disabled = false;
                        buyNowBtn.classList.remove('hidden');
                    }
                }
            }
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        updateVariantPrice();
    });

    // ===================== IMAGE =====================
    function switchImage(el, src) {
        document.getElementById('main-image').src = src;
        document.querySelectorAll('.thumbnail-btn').forEach(b => {
            b.classList.remove('border-primary');
            b.classList.add('border-transparent');
        });
        el.classList.remove('border-transparent');
        el.classList.add('border-primary');

        // Auto-scroll the clicked thumbnail to the center of the strip
        const strip = document.getElementById('thumbnail-strip');
        if (strip) {
            const elLeft   = el.offsetLeft;
            const elWidth  = el.offsetWidth;
            const barWidth = strip.offsetWidth;
            strip.scrollTo({ left: elLeft - (barWidth / 2) + (elWidth / 2), behavior: 'smooth' });
        }
    }

    // ===================== QTY =====================
    function changeQty(delta) {
        const inp = document.getElementById('qty-input');
        const max = parseInt(inp.max);
        inp.value = Math.max(1, Math.min(max, parseInt(inp.value||1) + delta));
    }

    // ===================== CART =====================
    function addToCartFull() {
        const qty = parseInt(document.getElementById('qty-input').value)||1;
        const colorInput = document.querySelector('input[name="product_color"]:checked');
        const storageInput = document.querySelector('input[name="product_storage"]:checked');
        addToCart(productId, qty, colorInput ? colorInput.value : '', storageInput ? storageInput.value : '');
    }
    function buyNow() {
        const qty = parseInt(document.getElementById('qty-input').value)||1;
        const colorInput = document.querySelector('input[name="product_color"]:checked');
        const storageInput = document.querySelector('input[name="product_storage"]:checked');
        fetch(siteUrl + '/api/cart.php?action=add', {
            method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body: new URLSearchParams({product_id:productId,qty:qty,color:(colorInput?colorInput.value:''),storage:(storageInput?storageInput.value:'')})
        }).then(()=>{ window.location.href= siteUrl + '/cart.php'; });
    }

    // ===================== TABS =====================
    function switchTab(id) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('tab-'+id).classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.replace('border-primary','border-transparent');
            btn.classList.replace('text-primary','text-on-surface-variant');
        });
        const activeBtn = document.getElementById('tab-btn-'+id);
        if (activeBtn) {
            activeBtn.classList.replace('border-transparent','border-primary');
            activeBtn.classList.replace('text-on-surface-variant','text-primary');
        }
    }

    // ===================== SPECS MODAL =====================
    function openSpecsModal() {
        document.getElementById('specs-modal-overlay').classList.add('open');
        document.body.style.overflow = 'hidden';
        // Initialize scroll indicators after modal opens
        setTimeout(updateTabScrollIndicators, 50);
    }
    function closeSpecsModalDirect() {
        document.getElementById('specs-modal-overlay').classList.remove('open');
        document.body.style.overflow = '';
    }
    function closeSpecsModal(e) {
        if (e.target === document.getElementById('specs-modal-overlay')) {
            closeSpecsModalDirect();
        }
    }
    function switchSpecsTab(btn, panelId) {
        // Deactivate all tabs
        btn.closest('.specs-modal-tabs').querySelectorAll('.specs-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        // Hide all panels
        document.querySelectorAll('#specs-modal .specs-group').forEach(p => p.classList.add('hidden'));
        const panel = document.getElementById(panelId);
        if (panel) panel.classList.remove('hidden');
        // ---- KEY FIX: Scroll active tab to center of the tab bar ----
        const tabBar = document.getElementById('specs-modal-tab-bar');
        if (tabBar) {
            const btnLeft   = btn.offsetLeft;
            const btnWidth  = btn.offsetWidth;
            const barWidth  = tabBar.offsetWidth;
            const scrollTo  = btnLeft - (barWidth / 2) + (btnWidth / 2);
            tabBar.scrollTo({ left: scrollTo, behavior: 'smooth' });
        }
        // Update arrow indicators after scroll
        setTimeout(updateTabScrollIndicators, 350);
    }
    // Scroll entire tab bar left/right by one "page"
    function specsTabsScroll(dir) {
        const tabBar = document.getElementById('specs-modal-tab-bar');
        if (tabBar) {
            tabBar.scrollBy({ left: dir * 160, behavior: 'smooth' });
            setTimeout(updateTabScrollIndicators, 350);
        }
    }
    // Show/hide scroll arrows and fade indicators
    function updateTabScrollIndicators() {
        const tabBar = document.getElementById('specs-modal-tab-bar');
        const wrapper = document.getElementById('specs-tabs-wrapper');
        if (!tabBar || !wrapper) return;
        const { scrollLeft, scrollWidth, clientWidth } = tabBar;
        wrapper.classList.toggle('can-scroll-left',  scrollLeft > 2);
        wrapper.classList.toggle('can-scroll-right', scrollLeft + clientWidth < scrollWidth - 2);
    }
    // Keep indicators in sync when user manually scrolls the tab bar
    document.addEventListener('DOMContentLoaded', () => {
        const tabBar = document.getElementById('specs-modal-tab-bar');
        if (tabBar) tabBar.addEventListener('scroll', updateTabScrollIndicators, { passive: true });
    });
    function scrollToSpecGroup(groupId, btn) {
        const el = document.getElementById(groupId);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        document.querySelectorAll('.specs-group-nav-btn').forEach(b => {
            b.classList.remove('border-error', 'text-error', 'bg-error/5');
            b.classList.add('border-slate-200', 'text-slate-600');
        });
        btn.classList.add('border-error', 'text-error', 'bg-error/5');
        btn.classList.remove('border-slate-200', 'text-slate-600');
    }
    // ESC key to close specs modal OR lightbox (merged listener)
    document.addEventListener('keydown', e => {
        const lb = document.getElementById('lightbox-overlay');
        if (lb && lb.classList.contains('open')) return; // let lightbox handle keys
        if (e.key === 'Escape') closeSpecsModalDirect();
    });

    // ===================== Q&A =====================
    async function submitQuestion(e) {
        e.preventDefault();
        const btn = document.getElementById('qa-submit-btn');
        const feedback = document.getElementById('qa-feedback');
        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">refresh</span> Đang gửi...';
        const formData = new URLSearchParams({
            product_id:  productId,
            author_name: document.getElementById('qa-name').value,
            email:       document.getElementById('qa-email').value,
            question:    document.getElementById('qa-question').value,
        });

        try {
            const res = await fetch('<?= SITE_URL ?>/api/question.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            });
            const data = await res.json();
            
            feedback.classList.remove('hidden', 'text-green-600', 'text-red-600');
            feedback.classList.add(data.success ? 'text-green-600' : 'text-red-600');
            feedback.textContent = data.message;
            
            if (data.success) {
                document.getElementById('qa-question').value = '';
                // Thêm câu hỏi vào danh sách (giả lập UI)
                const list = document.getElementById('qa-list');
                const emptyMsg = list.querySelector('.text-center');
                if (emptyMsg) emptyMsg.remove();
                
                const newQ = document.createElement('div');
                newQ.className = 'qa-card';
                newQ.innerHTML = `
                    <div class="qa-question">
                        <span class="material-symbols-outlined text-error text-lg flex-shrink-0" style="font-variation-settings:'FILL' 1;">help</span>
                        <p>${document.getElementById('qa-question').value || data.question || 'Câu hỏi của bạn'}</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-400">
                        <span class="font-semibold">${document.getElementById('qa-name').value}</span>
                        <span>•</span>
                        <span>Vừa xong</span>
                        <span class="qa-pending-badge"><span class="material-symbols-outlined text-[12px]">schedule</span> Đang chờ trả lời</span>
                    </div>
                `;
                list.insertBefore(newQ, list.firstChild);
            }
        } catch (error) {
            feedback.classList.remove('hidden');
            feedback.classList.add('text-red-600');
            feedback.textContent = 'Đã có lỗi xảy ra. Vui lòng thử lại.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span class="material-symbols-outlined text-sm">send</span> Gửi câu hỏi';
            setTimeout(() => feedback.classList.add('hidden'), 5000);
        }
    }

    // ===================== REVIEW =====================
    async function submitReview(e) {
        e.preventDefault();
        const btn = document.getElementById('review-submit-btn');
        const feedback = document.getElementById('review-feedback');
        
        const ratingInput = document.querySelector('input[name="rating"]:checked');
        if (!ratingInput) {
            alert('Vui lòng chọn số sao đánh giá!');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">refresh</span> Đang gửi...';
        
        const formData = new URLSearchParams({
            product_id:  productId,
            rating:      ratingInput.value,
            author_name: document.getElementById('review-name').value,
            comment:     document.getElementById('review-comment').value,
        });

        try {
            const res = await fetch('<?= SITE_URL ?>/api/review.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData.toString()
            });
            const data = await res.json();
            
            feedback.classList.remove('hidden', 'text-green-600', 'text-red-600');
            feedback.classList.add(data.success ? 'text-green-600' : 'text-red-600');
            feedback.textContent = data.message;
            
            if (data.success) {
                document.getElementById('review-comment').value = '';
                document.querySelectorAll('input[name="rating"]').forEach(r => r.checked = false);
                
                // Cập nhật UI
                const list = document.getElementById('reviews-list');
                const emptyMsg = document.getElementById('empty-reviews-msg');
                if (emptyMsg) emptyMsg.remove();
                
                let starsHTML = '';
                for(let i=1; i<=5; i++) {
                    starsHTML += `<span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' ${i<=data.rating?'1':'0'}">star</span>`;
                }

                const newR = document.createElement('div');
                newR.className = 'bg-surface-container-low p-6 rounded-2xl border border-green-200';
                newR.innerHTML = `
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center font-bold text-green-700">
                            ${data.author.charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <p class="font-bold text-slate-800">${data.author}</p>
                            <div class="flex text-amber-400">${starsHTML}</div>
                        </div>
                        <span class="ml-auto text-xs text-green-600 font-bold bg-green-50 px-2 py-1 rounded">Vừa xong</span>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed">${data.comment.replace(/\n/g, '<br>')}</p>
                `;
                list.insertBefore(newR, list.firstChild);
            }
        } catch (error) {
            feedback.classList.remove('hidden');
            feedback.classList.add('text-red-600');
            feedback.textContent = 'Đã có lỗi xảy ra. Vui lòng thử lại.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Gửi đánh giá';
            setTimeout(() => feedback.classList.add('hidden'), 5000);
        }
    }


    function appendNewQuestion(id, authorName, question) {
        const list = document.getElementById('qa-list');
        // Remove empty state if exists
        const emptyState = list.querySelector('.text-center');
        if (emptyState) list.innerHTML = '';
        const now = new Date();
        const dateStr = now.getDate().toString().padStart(2,'0') + '/' + (now.getMonth()+1).toString().padStart(2,'0') + '/' + now.getFullYear();
        const html = `<div class="qa-card">
            <div class="qa-question">
                <span class="material-symbols-outlined text-error text-lg flex-shrink-0" style="font-variation-settings:'FILL' 1;">help</span>
                <p>${question.replace(/</g,'&lt;')}</p>
            </div>
            <div class="flex items-center gap-3 text-xs text-slate-400">
                <span class="font-semibold">${authorName.replace(/</g,'&lt;')}</span>
                <span>•</span>
                <span>${dateStr}</span>
                <span class="qa-pending-badge">
                    <span class="material-symbols-outlined text-[12px]">schedule</span>
                    Đang chờ trả lời
                </span>
            </div>
        </div>`;
        list.insertAdjacentHTML('afterbegin', html);
    }

    // ===================== COMPARE =====================
    let compareItems = JSON.parse(localStorage.getItem('vtCompare') || '[]');
    renderCompareBar();

    function addToCompare() {
        addToCompareById(productId, productName, productThumbnail);
    }
    function addToCompareById(id, name, thumbnail) {
        if (compareItems.find(p => p.id === id)) {
            showToast('Sản phẩm đã có trong danh sách so sánh', 'info');
            return;
        }
        if (compareItems.length >= 3) {
            showToast('Chỉ so sánh tối đa 3 sản phẩm', 'warning');
            return;
        }
        compareItems.push({id, name, thumbnail});
        localStorage.setItem('vtCompare', JSON.stringify(compareItems));
        renderCompareBar();
        showToast(`Đã thêm "${name}" vào so sánh`, 'success');
    }
    function removeCompareItem(id) {
        compareItems = compareItems.filter(p => p.id !== id);
        localStorage.setItem('vtCompare', JSON.stringify(compareItems));
        renderCompareBar();
    }
    function clearCompare() {
        compareItems = [];
        localStorage.setItem('vtCompare', JSON.stringify(compareItems));
        renderCompareBar();
    }
    function renderCompareBar() {
        const bar = document.getElementById('compare-bar');
        if (compareItems.length === 0) {
            bar.classList.remove('visible');
        } else {
            bar.classList.add('visible');
        }
        for (let i = 0; i < 3; i++) {
            const slot = document.getElementById('cslot-' + i);
            if (!slot) continue;
            const item = compareItems[i];
            if (item) {
                slot.innerHTML = `
                    <img src="${item.thumbnail}" alt="${item.name}" title="${item.name}"/>
                    <button class="remove-btn" onclick="removeCompareItem(${item.id})">✕</button>
                `;
            } else {
                slot.innerHTML = `<span class="material-symbols-outlined compare-slot-empty-icon">add</span>`;
            }
        }
    }
    function goCompare() {
        if (compareItems.length < 2) {
            showToast('Vui lòng chọn ít nhất 2 sản phẩm để so sánh', 'warning');
            return;
        }
        const ids = compareItems.map(p => p.id).join(',');
        window.location.href = siteUrl + '/compare.php?ids=' + ids;
    }

    // ===================== WISHLIST =====================
    function toggleWishlist() {
        const icon = document.getElementById('wishlist-icon');
        const isFilled = icon.style.fontVariationSettings?.includes("'FILL' 1");
        if (isFilled) {
            icon.style.fontVariationSettings = "'FILL' 0";
            icon.style.color = '';
            showToast('Đã xóa khỏi yêu thích', 'info');
        } else {
            icon.style.fontVariationSettings = "'FILL' 1";
            icon.style.color = '#e11d48';
            showToast('Đã thêm vào yêu thích ❤️', 'success');
        }
    }

    // ===================== TOAST =====================
    function showToast(message, type = 'info') {
        const colors = {
            success: 'bg-green-600', warning: 'bg-amber-500', info: 'bg-slate-700', error: 'bg-red-600'
        };
        const toast = document.createElement('div');
        toast.className = `fixed top-6 right-6 z-[9999] ${colors[type] || colors.info} text-white px-5 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center gap-2 animate-bounce`;
        toast.innerHTML = message;
        document.body.appendChild(toast);
        setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .4s'; setTimeout(() => toast.remove(), 400); }, 2500);
    }

    // ===================== LIGHTBOX =====================
    // Build image list from thumbnail + gallery
    const lbImages = [<?= json_encode($product['thumbnail']) ?>,...<?= json_encode(array_values($images)) ?>];
    let lbCurrentIdx = 0;

    function openLightbox(startIdx) {
        // Get the currently displayed main image src
        const mainSrc = document.getElementById('main-image').src;

        // Try to find it in the lbImages list (relative path match)
        const matchIdx = lbImages.findIndex(s => {
            if (!s) return false;
            // Compare by ending path segment to handle absolute vs relative URLs
            const norm = s.replace(/^\/+/, '');
            return mainSrc.includes(norm);
        });

        if (matchIdx >= 0) {
            // Found in list — navigate normally
            lbCurrentIdx = matchIdx;
            renderLightbox();
        } else {
            // Not in list (e.g. color-variant image) — inject current src directly
            lbCurrentIdx = -1;
            const img = document.getElementById('lightbox-img');
            const counter = document.getElementById('lightbox-counter');
            const navPrev = document.getElementById('lightbox-nav-prev');
            const navNext = document.getElementById('lightbox-nav-next');
            img.style.opacity = '0';
            img.style.transition = 'opacity .12s, transform .12s';
            img.style.transform = 'scale(.94)';
            setTimeout(() => {
                img.src = mainSrc;
                img.style.opacity = '1';
                img.style.transform = 'scale(1)';
            }, 120);
            counter.style.display = 'none';
            navPrev.style.display = 'none';
            navNext.style.display = 'none';
        }

        document.getElementById('lightbox-overlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox-overlay').classList.remove('open');
        document.body.style.overflow = '';
    }
    function lightboxOverlayClick(e) {
        if (e.target === document.getElementById('lightbox-overlay')) closeLightbox();
    }
    function lightboxNav(dir) {
        // If we were showing an out-of-list image, snap to first or last
        if (lbCurrentIdx < 0) {
            lbCurrentIdx = dir > 0 ? 0 : lbImages.length - 1;
        } else {
            lbCurrentIdx = (lbCurrentIdx + dir + lbImages.length) % lbImages.length;
        }
        renderLightbox();
    }
    function renderLightbox() {
        const img = document.getElementById('lightbox-img');
        const counter = document.getElementById('lightbox-counter');
        const navPrev = document.getElementById('lightbox-nav-prev');
        const navNext = document.getElementById('lightbox-nav-next');
        // Animate swap
        img.style.opacity = '0';
        img.style.transform = 'scale(.94)';
        setTimeout(() => {
            img.src = lbImages[lbCurrentIdx];
            img.style.opacity = '1';
            img.style.transform = 'scale(1)';
        }, 120);
        img.style.transition = 'opacity .12s, transform .12s';
        // Counter
        if (lbImages.length > 1) {
            counter.textContent = (lbCurrentIdx + 1) + ' / ' + lbImages.length;
            counter.style.display = 'block';
            navPrev.style.display = lbImages.length > 1 ? 'flex' : 'none';
            navNext.style.display = lbImages.length > 1 ? 'flex' : 'none';
        } else {
            counter.style.display = 'none';
            navPrev.style.display = 'none';
            navNext.style.display = 'none';
        }
    }
    // Keyboard navigation
    document.addEventListener('keydown', e => {
        const ol = document.getElementById('lightbox-overlay');
        if (!ol.classList.contains('open')) return;
        if (e.key === 'ArrowLeft')  lightboxNav(-1);
        if (e.key === 'ArrowRight') lightboxNav(1);
        if (e.key === 'Escape')     closeLightbox();
    });
    // Also close specs modal on ESC — merged handler above handles lightbox

    // ===================== THUMBNAIL STRIP INDICATORS =====================
    function updateThumbStripIndicators() {
        const strip   = document.getElementById('thumbnail-strip');
        const wrapper = document.getElementById('thumbnail-strip-wrapper');
        if (!strip || !wrapper) return;
        const { scrollLeft, scrollWidth, clientWidth } = strip;
        wrapper.classList.toggle('can-scroll-left',  scrollLeft > 2);
        wrapper.classList.toggle('can-scroll-right', scrollLeft + clientWidth < scrollWidth - 2);
    }
    document.addEventListener('DOMContentLoaded', () => {
        const strip = document.getElementById('thumbnail-strip');
        if (strip) {
            strip.addEventListener('scroll', updateThumbStripIndicators, { passive: true });
            updateThumbStripIndicators();
        }

        // Initialize countdowns
        const els = document.querySelectorAll('[data-countdown]');
        els.forEach(el => {
            const end = new Date(el.dataset.countdown);
            function tick() {
                const diff = Math.max(0, Math.floor((end - new Date()) / 1000));
                el.querySelectorAll('[data-countdown-days]').forEach(e => e.textContent = String(Math.floor(diff/86400)).padStart(2,'0'));
                el.querySelectorAll('[data-countdown-hours]').forEach(e => e.textContent = String(Math.floor(diff%86400/3600)).padStart(2,'0'));
                el.querySelectorAll('[data-countdown-minutes]').forEach(e => e.textContent = String(Math.floor(diff%3600/60)).padStart(2,'0'));
                el.querySelectorAll('[data-countdown-seconds]').forEach(e => e.textContent = String(diff%60).padStart(2,'0'));
            }
            tick();
            setInterval(tick, 1000);
        });
    });

    // ===================== REVIEWS & QA =====================
    async function submitReview(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('review-submit-btn');
        const feedback = document.getElementById('review-feedback');
        
        btn.disabled = true;
        btn.innerHTML = 'Đang gửi...';
        feedback.classList.add('hidden');
        
        try {
            const formData = new FormData(form);
            formData.append('product_id', productId);
            
            const res = await fetch(siteUrl + '/api/review.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            feedback.innerHTML = data.message;
            feedback.classList.remove('hidden', 'text-red-600', 'text-green-600');
            feedback.classList.add(data.success ? 'text-green-600' : 'text-red-600');
            
            if (data.success) {
                form.reset();
                // Optionally reload or append optimistically
            }
        } catch (err) {
            feedback.innerHTML = 'Có lỗi xảy ra, vui lòng thử lại sau.';
            feedback.classList.remove('hidden', 'text-green-600');
            feedback.classList.add('text-red-600');
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Gửi đánh giá';
        }
    }

    async function submitQuestion(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('qa-submit-btn');
        const feedback = document.getElementById('qa-feedback');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined text-sm">hourglass_empty</span> Đang gửi...';
        feedback.classList.add('hidden');
        
        try {
            const formData = new FormData(form);
            formData.append('product_id', productId);
            
            const res = await fetch(siteUrl + '/api/questions.php', { method: 'POST', body: formData });
            const data = await res.json();
            
            feedback.innerHTML = data.message;
            feedback.classList.remove('hidden', 'text-red-600', 'text-green-600');
            feedback.classList.add(data.success ? 'text-green-600' : 'text-red-600');
            
            if (data.success) form.reset();
        } catch (err) {
            feedback.innerHTML = 'Có lỗi xảy ra, vui lòng thử lại sau.';
            feedback.classList.remove('hidden', 'text-green-600');
            feedback.classList.add('text-red-600');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span class="material-symbols-outlined text-sm">send</span> Gửi câu hỏi';
        }
    }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
