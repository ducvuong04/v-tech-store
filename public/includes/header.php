<?php
// ============================================================
// includes/header.php — Header nâng cấp V2
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Models/Cart.php';

$cartCount   = Cart::getCount();
$user        = currentUser();
$flash       = getFlash();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

$announcements = [
    '🚀 Giao hàng nhanh 2H nội thành – Miễn phí đơn từ 500K',
    '💳 Trả góp 0% lãi suất – Duyệt hồ sơ trong 15 phút',
    '🎁 Ưu đãi mở thẻ tín dụng – Giảm ngay 1.000.000đ',
    '🔒 Bảo hành chính hãng 24 tháng – 1 đổi 1 trong 30 ngày',
];

$provinces = ['Hà Nội','TP. Hồ Chí Minh','Đà Nẵng','Cần Thơ','Hải Phòng',
              'Bình Dương','Đồng Nai','Khánh Hòa','Thừa Thiên Huế','An Giang'];

$brands = [
    ['name'=>'Apple',   'slug'=>'Apple'],
    ['name'=>'Samsung', 'slug'=>'Samsung'],
    ['name'=>'Xiaomi',  'slug'=>'Xiaomi'],
    ['name'=>'OPPO',    'slug'=>'Oppo'],
    ['name'=>'vivo',    'slug'=>'vivo'],
    ['name'=>'realme',  'slug'=>'realme'],
];
?>
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= e($pageTitle ?? SITE_NAME) ?></title>
    <meta name="description" content="<?= e($pageDesc ?? 'V-Tech - Công nghệ dẫn đầu, trong tầm tay bạn') ?>"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.SITE_URL = '<?= SITE_URL ?>';
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary":"#031f41","primary-container":"#1d3557","secondary":"#2b6485",
                        "secondary-container":"#a3d8fe","surface":"#f3fcf0","on-surface":"#161d16",
                        "on-surface-variant":"#44474e","surface-container-low":"#edf6ea",
                        "surface-container-lowest":"#ffffff","surface-container-high":"#e2ebdf",
                        "surface-container-highest":"#dce5d9","outline":"#74777f",
                        "outline-variant":"#c4c6cf","error":"#ba1a1a",
                        "on-tertiary-container":"#ff6f71","tertiary-fixed":"#ffdad8",
                        "on-primary":"#ffffff","on-primary-container":"#879ec6",
                        "primary-fixed":"#d5e3ff","primary-fixed-dim":"#b0c7f1",
                    },
                    fontFamily: { headline: ["Be Vietnam Pro"], body: ["Inter"] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
        body { font-family: 'Inter', sans-serif; background-color: #f3fcf0; color: #161d16; }
        h1,h2,h3,h4 { font-family: 'Be Vietnam Pro', sans-serif; }

        /* ===== ANNOUNCEMENT BAR ===== */
        .announcement-track {
            display: flex;
            animation: announceTicker 18s linear infinite;
            white-space: nowrap;
        }
        @keyframes announceTicker {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .announcement-track:hover { animation-play-state: paused; }

        /* ===== SMART SEARCH ===== */
        #search-dropdown {
            top: calc(100% + 6px);
            left: 0; right: 0;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
            border: 1px solid #f1f5f9;
            z-index: 9999;
            max-height: 420px;
            overflow-y: auto;
        }
        .search-item:hover { background: #f8fafc; }
        .search-item { transition: background .12s; }

        /* ===== MEGA MENU ===== */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 600px;
            background: #fff;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 24px 60px rgba(0,0,0,.14);
            border-top: 3px solid #e11d48;
            z-index: 9000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: opacity .2s, transform .2s, visibility .2s;
        }
        .mega-trigger:hover .mega-menu,
        .mega-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* ===== LOCATION DROPDOWN ===== */
        #location-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            min-width: 220px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 16px 48px rgba(0,0,0,.14);
            border: 1px solid #f1f5f9;
            z-index: 9999;
            display: none;
        }
        #location-wrapper.open #location-dropdown { display: block; }
    </style>
</head>
<body class="bg-surface text-on-surface">

<?php if ($flash): ?>
<div id="flash-msg"
     class="fixed top-20 right-6 z-[100] px-6 py-4 rounded-xl shadow-xl text-white font-bold text-sm transition-all
            <?= $flash['type'] === 'success' ? 'bg-green-600' : 'bg-red-600' ?>">
    <?= e($flash['message']) ?>
</div>
<script>setTimeout(() => { const el = document.getElementById('flash-msg'); if(el) el.style.opacity='0'; }, 3000);</script>
<?php endif; ?>

<!-- ===== TOP ANNOUNCEMENT BAR ===== -->
<div class="bg-slate-900 text-slate-200 text-xs py-2 overflow-hidden relative">
    <div class="announcement-track">
        <?php foreach (array_merge($announcements, $announcements) as $ann): ?>
        <span class="inline-block px-10"><?= e($ann) ?></span>
        <?php endforeach; ?>
    </div>
</div>

<!-- ===== MAIN HEADER ===== -->
<header class="bg-slate-900 shadow-xl sticky top-0 z-50">
    <!-- Top row: Logo + Search + Location + Cart + User -->
    <div class="max-w-7xl mx-auto px-4 lg:px-6 py-3 flex items-center gap-4">

        <!-- Logo -->
        <a href="<?= SITE_URL ?>/" class="flex items-center gap-2 flex-shrink-0">
            <div class="bg-red-600 p-1.5 rounded-lg">
                <span class="material-symbols-outlined text-white text-xl" style="font-variation-settings:'FILL' 1;">bolt</span>
            </div>
            <span class="text-2xl font-black tracking-tighter text-slate-50 font-headline">V-Tech</span>
        </a>

        <!-- Location Selector -->
        <div class="hidden lg:block relative flex-shrink-0" id="location-wrapper">
            <button onclick="toggleLocationDropdown()" class="flex items-center gap-1.5 text-slate-300 hover:text-white transition-colors text-sm">
                <span class="material-symbols-outlined text-red-400 text-lg" style="font-variation-settings:'FILL' 1;">location_on</span>
                <span id="selected-province" class="font-medium max-w-[90px] truncate">Hà Nội</span>
                <span class="material-symbols-outlined text-xs">expand_more</span>
            </button>
            <div id="location-dropdown">
                <div class="p-3 border-b border-slate-100">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Chọn Tỉnh/Thành phố</p>
                </div>
                <ul class="py-1 max-h-60 overflow-y-auto">
                    <?php foreach ($provinces as $prov): ?>
                    <li>
                        <button onclick="selectProvince('<?= e($prov) ?>')"
                                class="w-full text-left px-4 py-2.5 text-sm text-slate-700 hover:bg-red-50 hover:text-red-600 transition-colors font-medium">
                            <?= e($prov) ?>
                        </button>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Smart Search Bar -->
        <div class="flex-1 relative" id="search-wrapper">
            <div class="flex items-center bg-white rounded-xl overflow-hidden shadow-sm border-2 border-transparent focus-within:border-red-400 transition-colors">
                <span class="material-symbols-outlined text-slate-400 ml-3 text-xl flex-shrink-0">search</span>
                <input id="smart-search-input" name="q" type="text"
                       value="<?= e(get('q')) ?>"
                       autocomplete="off"
                       class="flex-1 px-3 py-2.5 text-sm text-slate-800 placeholder-slate-400 border-none outline-none bg-transparent"
                       placeholder="Tìm kiếm điện thoại, phụ kiện..."/>
                <button id="search-submit-btn" type="button"
                        onclick="doSearch()"
                        class="bg-red-600 hover:bg-red-500 text-white px-5 py-2.5 font-bold text-sm transition-colors flex-shrink-0">
                    Tìm
                </button>
            </div>
            <!-- Search Dropdown -->
            <div id="search-dropdown" class="absolute hidden">
                <div id="search-results-list" class="p-2"></div>
                <div id="search-footer" class="hidden border-t border-slate-100 px-4 py-2.5">
                    <button onclick="doSearch()" class="text-sm font-bold text-red-600 hover:text-red-700 w-full text-center">
                        Xem tất cả kết quả →
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Hotline + Cart + User -->
        <div class="flex items-center gap-3 flex-shrink-0">
            <!-- Hotline (desktop only) -->
            <a href="tel:19001234" class="hidden xl:flex flex-col items-center text-slate-300 hover:text-white transition-colors">
                <span class="material-symbols-outlined text-red-400 text-xl" style="font-variation-settings:'FILL' 1;">headset_mic</span>
                <span class="text-[10px] font-bold leading-none mt-0.5">1900 1234</span>
            </a>

            <!-- Cart -->
            <a href="<?= SITE_URL ?>/cart.php" class="relative group p-2" id="cart-icon-link">
                <span class="material-symbols-outlined text-slate-100 text-2xl group-hover:scale-110 transition-transform" style="font-variation-settings:'FILL' 1;">shopping_cart</span>
                <?php if ($cartCount > 0): ?>
                <span id="cart-badge" class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full animate-bounce" style="animation-duration:0.5s;animation-iteration-count:2">
                    <?= $cartCount ?>
                </span>
                <?php else: ?>
                <span id="cart-badge" class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold w-5 h-5 items-center justify-center rounded-full hidden"></span>
                <?php endif; ?>
            </a>

            <!-- User -->
            <?php if ($user): ?>
            <div class="relative group">
                <button class="flex items-center gap-2 text-slate-100 hover:text-white transition-colors">
                    <div class="w-9 h-9 rounded-full bg-red-600 flex items-center justify-center font-bold text-sm border-2 border-slate-600 overflow-hidden">
                        <?php if (!empty($user['avatar'])): ?>
                            <img src="<?= SITE_URL . '/' . e($user['avatar']) ?>" class="w-full h-full object-cover" alt="Avatar" />
                        <?php else: ?>
                            <?= strtoupper(substr($user['first_name'] ?? $user['name'] ?? 'U', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <span class="hidden md:block text-sm font-medium"><?= e($user['first_name'] ?? explode(' ', $user['name'])[0]) ?></span>
                </button>
                <div class="absolute right-0 top-full mt-2 w-52 bg-slate-800 rounded-xl shadow-2xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-slate-700">
                    <a href="<?= SITE_URL ?>/profile.php" class="flex items-center gap-3 px-4 py-3 text-slate-200 hover:bg-slate-700 text-sm">
                        <span class="material-symbols-outlined text-sm">person</span> Tài khoản
                    </a>
                    <a href="<?= SITE_URL ?>/profile.php#orders" class="flex items-center gap-3 px-4 py-3 text-slate-200 hover:bg-slate-700 text-sm">
                        <span class="material-symbols-outlined text-sm">receipt_long</span> Đơn hàng
                    </a>
                    <?php if (isAdmin() || isStaff()): ?>
                    <a href="<?= SITE_URL ?>/admin/index.php" class="flex items-center gap-3 px-4 py-3 text-amber-400 hover:bg-slate-700 text-sm">
                        <span class="material-symbols-outlined text-sm">admin_panel_settings</span> Quản trị
                    </a>
                    <?php endif; ?>
                    <div class="border-t border-slate-700"></div>
                    <a href="<?= SITE_URL ?>/logout.php" class="flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-slate-700 text-sm">
                        <span class="material-symbols-outlined text-sm">logout</span> Đăng xuất
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="flex items-center gap-2">
                <a href="<?= SITE_URL ?>/login.php" class="text-slate-300 hover:text-white text-sm font-medium transition-colors hidden md:block">Đăng nhập</a>
                <a href="<?= SITE_URL ?>/register.php" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white px-4 py-2 rounded-full text-sm font-bold transition-all">
                    Đăng ký
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nav row: Categories + Nav Links -->
    <div class="border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 flex items-center gap-0">

            <!-- Mega Menu Trigger: Danh mục -->
            <div class="mega-trigger relative flex-shrink-0">
                <button class="flex items-center gap-2 px-4 py-3 text-slate-200 hover:text-white hover:bg-slate-800 transition-colors text-sm font-bold">
                    <span class="material-symbols-outlined text-red-400">menu</span>
                    Danh mục
                    <span class="material-symbols-outlined text-xs text-slate-400">expand_more</span>
                </button>
                <!-- Mega Menu Panel -->
                <div class="mega-menu">
                    <div class="p-5 grid grid-cols-2 gap-6">
                        <!-- Theo loại sản phẩm -->
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-3">Loại sản phẩm</p>
                            <ul class="space-y-1">
                                <?php foreach ([
                                    ['href'=>'shop.php','icon'=>'smartphone','label'=>'Điện thoại'],
                                    ['href'=>'shop.php?category=flagship-cao-cap','icon'=>'stars','label'=>'Flagship cao cấp'],
                                    ['href'=>'shop.php?category=tam-trung','icon'=>'devices','label'=>'Tầm trung'],
                                    ['href'=>'shop.php?category=gia-re','icon'=>'savings','label'=>'Giá rẻ dưới 5 triệu'],
                                    ['href'=>'shop.php?category=foldable','icon'=>'tablet_android','label'=>'Màn hình gập'],
                                    ['href'=>'shop.php?category=gaming','icon'=>'sports_esports','label'=>'Gaming Phone'],
                                ] as $item): ?>
                                <li>
                                    <a href="<?= SITE_URL ?>/<?= $item['href'] ?>"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 hover:bg-red-50 hover:text-red-600 transition-colors text-sm whitespace-nowrap">
                                        <span class="material-symbols-outlined text-red-400 text-[18px]"><?= $item['icon'] ?></span>
                                        <?= $item['label'] ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <!-- Theo thương hiệu -->
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-wider text-slate-400 mb-3">Theo Thương Hiệu</p>
                            <ul class="space-y-1">
                                <?php foreach ($brands as $b): ?>
                                <li>
                                    <a href="<?= SITE_URL ?>/shop.php?brand=<?= urlencode($b['slug']) ?>"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-700 hover:bg-red-50 hover:text-red-600 transition-colors text-sm font-medium">
                                        <?= e($b['name']) ?>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nav Links -->
            <?php
            $navLinks = [
                ['href'=>'',                    'label'=>'Trang chủ',  'id'=>'index'],
                ['href'=>'shop.php',            'label'=>'Sản phẩm',   'id'=>'shop'],
                ['href'=>'compare.php',         'label'=>'So sánh',    'id'=>'compare'],
                ['href'=>'#flash-sale',         'label'=>'Flash Sale 🔥','id'=>'flash'],
                ['href'=>'news.php',            'label'=>'Tin tức',    'id'=>'news'],
                ['href'=>'warranty_check.php',  'label'=>'Bảo hành',   'id'=>'warranty_check'],
                ['href'=>'contact.php',         'label'=>'Liên hệ',    'id'=>'contact'],
            ];
            foreach ($navLinks as $link):
                $isActive = $currentPage === $link['id'];
            ?>
            <a class="<?= $isActive ? 'text-red-400 font-bold border-b-2 border-red-400' : 'text-slate-300 hover:text-white hover:bg-slate-800' ?> px-4 py-3 text-xs uppercase tracking-wider font-bold transition-colors"
               href="<?= SITE_URL ?>/<?= $link['href'] ?>">
                <?= $link['label'] ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<!-- Spacer for sticky header (announcement ~28px + header ~112px) -->
<div class="h-[28px]"></div>

<!-- ===== SMART SEARCH SCRIPT ===== -->
<script>
// Location
(function(){
    const saved = localStorage.getItem('vtech_province') || 'Hà Nội';
    const el = document.getElementById('selected-province');
    if (el) el.textContent = saved;
})();

function toggleLocationDropdown() {
    document.getElementById('location-wrapper').classList.toggle('open');
}
function selectProvince(name) {
    document.getElementById('selected-province').textContent = name;
    localStorage.setItem('vtech_province', name);
    document.getElementById('location-wrapper').classList.remove('open');
}
document.addEventListener('click', e => {
    const lw = document.getElementById('location-wrapper');
    if (lw && !lw.contains(e.target)) lw.classList.remove('open');
});

// Smart Search
let searchTimer = null;
const searchInput  = document.getElementById('smart-search-input');
const searchDrop   = document.getElementById('search-dropdown');
const searchList   = document.getElementById('search-results-list');
const searchFooter = document.getElementById('search-footer');

function doSearch() {
    const q = searchInput ? searchInput.value.trim() : '';
    if (q) window.location.href = '<?= SITE_URL ?>/shop.php?q=' + encodeURIComponent(q);
}

function renderStars(rating) {
    let s = '';
    for (let i = 1; i <= 5; i++) {
        s += `<span class="material-symbols-outlined text-amber-400 text-[14px]" style="font-variation-settings:'FILL' ${i<=Math.round(rating)?'1':'0'}">star</span>`;
    }
    return s;
}

if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { searchDrop.classList.add('hidden'); return; }
        searchTimer = setTimeout(() => fetchSearch(q), 280);
    });
    searchInput.addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });
    document.addEventListener('click', e => {
        if (!document.getElementById('search-wrapper').contains(e.target)) {
            searchDrop.classList.add('hidden');
        }
    });
}

async function fetchSearch(q) {
    try {
        const res = await fetch(`<?= SITE_URL ?>/api/search.php?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (!data.results.length) {
            searchList.innerHTML = '<p class="text-sm text-slate-400 text-center py-6">Không tìm thấy sản phẩm nào</p>';
            searchFooter.classList.add('hidden');
        } else {
            searchList.innerHTML = data.results.map(p => `
                <a href="${p.url}" class="search-item flex items-center gap-3 p-2.5 rounded-xl">
                    <img src="${p.thumbnail}" alt="${p.name}" class="w-14 h-14 object-contain rounded-lg bg-slate-50 p-1 flex-shrink-0" loading="lazy"/>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-800 line-clamp-1">${p.name}</p>
                        <div class="flex items-center gap-1">${renderStars(p.rating)}<span class="text-xs text-slate-400 ml-1">${p.rating.toFixed(1)}</span></div>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-red-600 font-black text-sm">${p.price_fmt}</span>
                            ${p.orig_fmt ? `<span class="text-slate-400 text-xs line-through">${p.orig_fmt}</span>` : ''}
                            ${p.discount > 0 ? `<span class="bg-red-100 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-full">-${p.discount}%</span>` : ''}
                        </div>
                    </div>
                </a>`).join('');
            searchFooter.classList.remove('hidden');
        }
        searchDrop.classList.remove('hidden');
    } catch(err) { console.error('Search error:', err); }
}

// Cart badge update (keep compatibility)
function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (badge) {
        badge.textContent = count;
        badge.classList.toggle('hidden', count === 0);
        badge.classList.toggle('flex', count > 0);
        if (count > 0) {
            badge.style.animation = 'none';
            badge.offsetHeight; // reflow
            badge.style.animation = 'bounce 0.4s ease 2';
        }
    }
}
</script>
