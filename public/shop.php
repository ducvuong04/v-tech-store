<?php
// ============================================================
// shop.php — Danh sách sản phẩm với bộ lọc và phân trang
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Models/Product.php';

$pageTitle = 'Cửa Hàng V-Tech | Tất Cả Sản Phẩm';
$pageDesc  = 'Mua điện thoại V-Tech chính hãng, đa dạng phân khúc, giá tốt nhất.';

// Lấy filter params
$filters = [
    'category' => get('category'),
    'brand'    => get('brand'),
    'ram'      => isset($_GET['ram']) ? $_GET['ram'] : [],
    'minPrice' => get('minPrice') ? (float)get('minPrice') : null,
    'maxPrice' => get('maxPrice') ? (float)get('maxPrice') : null,
    'q'        => get('q'),
];
$sort = get('sort', 'newest');
$page = max(1, (int)get('page', 1));

// Lấy sản phẩm
$result   = Product::getAll($filters, $sort, $page);
$products = $result['products'];
$pager    = $result['pager'];

// Lấy categories và brands cho sidebar
$categories = DB::query('SELECT * FROM categories ORDER BY name ASC');
$filterBrands = DB::query('SELECT name as brand FROM brands ORDER BY name ASC');
$ramOptions = ['4GB', '8GB', '12GB', '16GB'];

require_once __DIR__ . '/includes/header.php';

// Helper view url
function buildFilterUrl($newParams) {
    global $filters, $sort;
    $all = array_merge($filters, ['sort' => $sort]);
    $all = array_merge($all, $newParams);
    $all = array_filter($all, function($v) {
        return !empty($v);
    });
    return '?' . http_build_query($all);
}
?>

<main class="max-w-7xl mx-auto px-6 py-12">
    <!-- Breadcrumb -->
    <nav class="text-sm text-on-surface-variant mb-8">
        <a href="<?= SITE_URL ?>/" class="hover:text-primary transition-colors">Trang chủ</a>
        <span class="mx-2">›</span>
        <span class="font-medium text-primary">Sản phẩm</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-10">
        <!-- ===== SIDEBAR FILTERS ===== -->
        <aside>
            <form method="GET" action="shop.php" id="filter-form">
                <?php if (get('q')): ?>
                <input type="hidden" name="q" value="<?= e(get('q')) ?>"/>
                <?php endif; ?>
                <input type="hidden" name="sort" value="<?= e($sort) ?>"/>

                <div class="bg-[#F8FDF7] rounded-3xl p-6 shadow-[0_2px_12px_rgba(0,0,0,0.03)] sticky top-24 space-y-8">
                    <!-- Title & Clear All -->
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">filter_list</span>
                            <h2 class="font-headline font-black text-lg text-primary">Bộ lọc</h2>
                        </div>
                        <a href="shop.php" class="text-[12px] font-bold text-secondary hover:underline tracking-wide">Xóa tất cả</a>
                    </div>

                    <!-- Khoảng Giá -->
                    <div>
                        <h3 class="font-bold text-[11px] text-on-surface-variant uppercase tracking-[0.1em] mb-4">KHOẢNG GIÁ</h3>
                        <style>
                            input[type=range].dual-slider::-webkit-slider-thumb {
                                pointer-events: all; width: 18px; height: 18px; -webkit-appearance: none;
                                background-color: white; border: 2px solid #185A7D; border-radius: 50%; cursor: pointer;
                            }
                            input[type=range].dual-slider::-moz-range-thumb {
                                pointer-events: all; width: 18px; height: 18px;
                                background-color: white; border: 2px solid #185A7D; border-radius: 50%; cursor: pointer;
                            }
                        </style>
                        <div class="space-y-4">
                            <!-- Visual dual range -->
                            <div class="relative w-full h-1 bg-[#DEE5DE] rounded-full my-5">
                                <div id="slider-track" class="absolute h-full bg-[#185A7D] rounded-full" style="left: 0%; right: 0%;"></div>
                                <input type="range" id="min-range" min="0" max="50000000" step="500000" value="<?= e($filters['minPrice'] ?: 0) ?>" class="dual-slider absolute w-full h-1 appearance-none pointer-events-none bg-transparent z-20 m-0 p-0 -mt-[1px] outline-none">
                                <input type="range" id="max-range" min="0" max="50000000" step="500000" value="<?= e($filters['maxPrice'] ?: 50000000) ?>" class="dual-slider absolute w-full h-1 appearance-none pointer-events-none bg-transparent z-20 m-0 p-0 -mt-[1px] outline-none">
                            </div>
                            <div class="flex justify-between text-[11px] font-bold text-primary mt-2">
                                <span id="min-display">...</span>
                                <span id="max-display">...</span>
                            </div>
                            <!-- Hidden actual inputs -->
                            <input type="hidden" name="minPrice" id="minPriceInput" value="<?= e($filters['minPrice'] ?? '') ?>">
                            <input type="hidden" name="maxPrice" id="maxPriceInput" value="<?= e($filters['maxPrice'] ?? '') ?>">
                            
                            <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const minRange = document.getElementById('min-range');
                                const maxRange = document.getElementById('max-range');
                                const minDisplay = document.getElementById('min-display');
                                const maxDisplay = document.getElementById('max-display');
                                const track = document.getElementById('slider-track');
                                const minInput = document.getElementById('minPriceInput');
                                const maxInput = document.getElementById('maxPriceInput');
                                const form = document.getElementById('filter-form');
                                
                                function formatCurrency(val) {
                                    return new Intl.NumberFormat('vi-VN').format(val) + 'đ';
                                }

                                function updateSlider() {
                                    let minVal = parseInt(minRange.value);
                                    let maxVal = parseInt(maxRange.value);
                                    
                                    if (minVal > maxVal) {
                                        let tmp = minVal; minVal = maxVal; maxVal = tmp;
                                    }
                                    
                                    minDisplay.textContent = formatCurrency(minVal);
                                    maxDisplay.textContent = maxVal >= 50000000 ? '50,000,000đ+' : formatCurrency(maxVal);
                                    
                                    const minPercent = (minVal / minRange.max) * 100;
                                    const maxPercent = (maxVal / maxRange.max) * 100;
                                    
                                    track.style.left = minPercent + '%';
                                    track.style.right = (100 - maxPercent) + '%';
                                    
                                    minInput.value = minVal || '';
                                    if (maxVal < 50000000) maxInput.value = maxVal; else maxInput.value = '';
                                }
                                
                                minRange.addEventListener('input', updateSlider);
                                maxRange.addEventListener('input', updateSlider);
                                
                                minRange.addEventListener('change', () => form.submit());
                                maxRange.addEventListener('change', () => form.submit());
                                
                                updateSlider();
                            });
                            </script>
                        </div>
                    </div>

                    <!-- Thương hiệu -->
                    <div>
                        <h3 class="font-bold text-[11px] text-on-surface-variant uppercase tracking-[0.1em] mb-4">THƯƠNG HIỆU</h3>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center w-4 h-4 rounded-full border border-[#C5CDC6] bg-white group-hover:border-[#185A7D] transition-colors">
                                    <input type="radio" name="brand" value="" <?= empty($filters['brand']) ? 'checked' : '' ?> class="absolute opacity-0 w-full h-full cursor-pointer peer" onchange="document.getElementById('filter-form').submit()"/>
                                    <div class="opacity-0 peer-checked:opacity-100 absolute w-2.5 h-2.5 rounded-full bg-[#185A7D] transition-all"></div>
                                </div>
                                <span class="text-sm font-semibold text-primary">Tất cả</span>
                            </label>
                            <?php foreach ($filterBrands as $b): ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <div class="relative flex items-center justify-center w-4 h-4 rounded-full border border-[#C5CDC6] bg-white group-hover:border-[#185A7D] transition-colors">
                                    <input type="radio" name="brand" value="<?= e($b['brand']) ?>"
                                           <?= (string)$filters['brand'] === (string)$b['brand'] ? 'checked' : '' ?>
                                           class="absolute opacity-0 w-full h-full cursor-pointer peer"
                                           onchange="document.getElementById('filter-form').submit()"/>
                                    <div class="opacity-0 peer-checked:opacity-100 absolute w-2.5 h-2.5 rounded-full bg-[#185A7D] transition-all"></div>
                                </div>
                                <span class="text-sm font-semibold text-primary"><?= e($b['brand']) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Phân khúc -->
                    <div>
                        <h3 class="font-bold text-[11px] text-on-surface-variant uppercase tracking-[0.1em] mb-4">PHÂN KHÚC</h3>
                        <div class="flex flex-wrap gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="" class="peer hidden" <?= empty($filters['category']) ? 'checked' : '' ?> onchange="document.getElementById('filter-form').submit()">
                                <div class="px-3.5 py-1.5 rounded-full text-[11px] font-bold transition-all
                                            peer-checked:bg-[#185A7D] peer-checked:text-white
                                            peer-hover:bg-[#E5F5EF] bg-[#F1F5F2] text-on-surface-variant">
                                    Tất cả
                                </div>
                            </label>
                            <?php foreach ($categories as $cat): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="<?= e($cat['slug']) ?>" class="peer hidden" <?= $filters['category'] === $cat['slug'] ? 'checked' : '' ?> onchange="document.getElementById('filter-form').submit()">
                                <div class="px-3.5 py-1.5 rounded-full text-[11px] font-bold transition-all
                                            peer-checked:bg-[#185A7D] peer-checked:text-white
                                            peer-hover:bg-[#E5F5EF] bg-[#F1F5F2] text-on-surface-variant">
                                    <?= e($cat['name']) ?>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Thông số (RAM) -->
                    <div>
                        <h3 class="font-bold text-[11px] text-on-surface-variant uppercase tracking-[0.1em] mb-4">THÔNG SỐ (RAM)</h3>
                        <div class="grid grid-cols-2 gap-2">
                            <?php foreach ($ramOptions as $ram): ?>
                            <label class="cursor-pointer">
                                <input type="checkbox" name="ram[]" value="<?= e($ram) ?>" class="peer hidden" <?= in_array($ram, $filters['ram']) ? 'checked' : '' ?> onchange="document.getElementById('filter-form').submit()">
                                <div class="text-center py-2.5 rounded-xl text-xs font-bold transition-all border border-[#DEE5DE]
                                            peer-checked:bg-[#E5F5EF] peer-checked:text-[#185A7D] peer-checked:border-[#185A7D]
                                            peer-hover:bg-[#F1F5F2] bg-transparent text-on-surface-variant">
                                    <?= e($ram) ?>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-6">
                        <button type="submit" class="w-full bg-[#0F283E] text-white py-3.5 rounded-[14px] text-xs font-black tracking-wide hover:opacity-90 transition-opacity">
                            ÁP DỤNG BỘ LỌC
                        </button>
                        <a href="shop.php" class="w-full text-center bg-[#E8EFEA] text-[#0F283E] py-3.5 rounded-[14px] text-xs font-black tracking-wide hover:bg-[#DEE5DE] transition-colors">
                            THIẾT LẬP LẠI
                        </a>
                    </div>
                </div>
            </form>
        </aside>

        <!-- ===== PRODUCT GRID ===== -->
        <div>
            <!-- Toolbar -->
            <div class="flex justify-between items-center mb-8 bg-[#F8FDF7] py-2 px-5 rounded-2xl">
                <p class="text-[13px] font-medium text-on-surface-variant">
                    <strong class="text-primary"><?= min(count($products), 1) ?>-<?= count($products) ?></strong> trên <strong class="text-primary"><?= $pager['total'] ?></strong> sản phẩm
                    <?php if (get('q')): ?> cho "<strong class="text-primary"><?= e(get('q')) ?></strong>"<?php endif; ?>
                </p>
                <div class="flex items-center gap-6">
                    <!-- Custom Sort Dropdown -->
                    <div class="flex items-center gap-2 text-sm text-on-surface-variant relative group" id="sort-dropdown-wrapper">
                        <span>Sắp xếp:</span>
                        <button type="button" class="flex items-center gap-2 bg-white border border-[#DEE5DE] rounded-xl px-4 py-2 text-xs font-black text-[#185A7D] hover:border-[#185A7D] transition-colors shadow-sm">
                            <span id="sort-label">
                                <?php 
                                $sortLabels = [
                                    'newest' => 'Mới nhất', 
                                    'price_asc' => 'Giá tăng dần', 
                                    'price_desc' => 'Giá giảm dần', 
                                    'rating' => 'Đánh giá cao', 
                                    'sold' => 'Bán chạy'
                                ];
                                echo $sortLabels[$sort] ?? 'Mới nhất'; 
                                ?>
                            </span>
                            <span class="material-symbols-outlined text-[16px]">expand_more</span>
                        </button>
                        
                        <div class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-[0_8px_30px_rgba(0,0,0,0.12)] border border-[#DEE5DE] overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-20">
                            <?php foreach($sortLabels as $val => $label): ?>
                            <label class="flex items-center justify-between px-4 py-3 cursor-pointer hover:bg-[#F8FDF7] transition-colors <?= $sort === $val ? 'bg-[#F8FDF7] text-[#185A7D]' : 'text-on-surface-variant hover:text-[#185A7D]' ?>">
                                <span class="text-xs font-bold uppercase tracking-wider"><?= $label ?></span>
                                <input type="radio" name="sort" form="filter-form" value="<?= $val ?>" class="hidden" onchange="document.getElementById('filter-form').submit()" <?= $sort === $val ? 'checked' : '' ?>>
                                <?php if ($sort === $val): ?>
                                <span class="material-symbols-outlined text-[16px] text-[#185A7D]">check</span>
                                <?php endif; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <?php if (empty($products)): ?>
            <div class="flex flex-col items-center justify-center h-64 text-center gap-4 bg-white rounded-3xl">
                <span class="material-symbols-outlined text-5xl text-on-surface-variant opacity-30">inventory_2</span>
                <p class="text-on-surface-variant font-medium">Không tìm thấy sản phẩm nào</p>
                <a href="shop.php" class="text-secondary font-bold hover:underline text-sm">Xem tất cả sản phẩm</a>
            </div>
            <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php foreach ($products as $p): ?>
                <?php require __DIR__ . '/includes/product_card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pager['totalPages'] > 1): ?>
            <div class="flex justify-center items-center gap-2 mt-16 mb-8">
                <?php if ($pager['hasPrev']): ?>
                <a href="<?= buildFilterUrl(['page'=>$pager['page']-1]) ?>"
                   class="w-[38px] h-[38px] flex items-center justify-center border border-[#DEE5DE] bg-white rounded-lg flex-shrink-0 hover:border-[#185A7D] hover:bg-[#F8FDF7] hover:text-[#185A7D] transition-all text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                </a>
                <?php endif; ?>
                
                <?php for ($i = max(1,$pager['page']-2); $i <= min($pager['totalPages'],$pager['page']+2); $i++): ?>
                <a href="<?= buildFilterUrl(['page'=>$i]) ?>"
                   class="w-[38px] h-[38px] flex items-center justify-center rounded-lg text-sm font-black transition-all flex-shrink-0 border 
                          <?= $i === $pager['page'] ? 'bg-[#0F283E] text-white border-[#0F283E] shadow-sm' : 'border-transparent bg-transparent text-[#0F283E] hover:bg-[#E8EFEA]' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>

                <?php if ($pager['page']+3 <= $pager['totalPages']): ?>
                <span class="w-[38px] h-[38px] flex items-center justify-center text-sm font-black text-[#0F283E]">...</span>
                <a href="<?= buildFilterUrl(['page'=>$pager['totalPages']]) ?>"
                   class="w-[38px] h-[38px] flex items-center justify-center rounded-lg text-sm font-black transition-all flex-shrink-0 border border-transparent bg-transparent text-[#0F283E] hover:bg-[#E8EFEA]">
                    <?= $pager['totalPages'] ?>
                </a>
                <?php endif; ?>
                
                <?php if ($pager['hasNext']): ?>
                <a href="<?= buildFilterUrl(['page'=>$pager['page']+1]) ?>"
                   class="w-[38px] h-[38px] flex items-center justify-center border border-[#DEE5DE] bg-white rounded-lg flex-shrink-0 hover:border-[#185A7D] hover:bg-[#F8FDF7] hover:text-[#185A7D] transition-all text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
