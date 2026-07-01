<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Product.php';
require_once __DIR__ . '/../app/Models/News.php';
require_once __DIR__ . '/../app/Models/Slide.php';
require_once __DIR__ . '/../app/Models/Banner.php';
require_once __DIR__ . '/../app/Models/Coupon.php';
require_once __DIR__ . '/../app/Models/Brand.php';

$pageTitle   = 'V-Tech | Công nghệ dẫn đầu – Trong tầm tay bạn';
$pageDesc    = 'V-Tech - Mua điện thoại chính hãng, giá tốt nhất, bảo hành 24 tháng, giao hàng toàn quốc.';
$countdown   = flashSaleCountdown();
$flashProds  = Product::getFlashSaleProducts(6);
$featured    = Product::getFeatured(8);
$under5m     = Product::getByPriceRange(0, 5000000, 6);
$mid         = Product::getByPriceRange(5000000, 10000000, 6);
$flagship    = Product::getByPriceRange(20000000, 999999999, 6);
$latestNews  = News::getLatest(4);
$homeSlides  = Slide::getActiveSlides();
$homeBanners = Banner::getActiveBanners(2);
$hotVouchers = Coupon::getHotVouchers(4, $_SESSION['user_id'] ?? null);
require_once __DIR__ . '/includes/header.php';
?>
<style>
@import url('https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');

/* Swiper Custom */
.swiper-pagination-bullet { background: #cbd5e1; opacity: 1; transition: all 0.2s; width: 8px; height: 8px; }
.swiper-pagination-bullet-active { background: #e11d48; width: 24px; border-radius: 4px; }
.swiper-button-next, .swiper-button-prev { color: white; background: rgba(255,255,255,0.2); width: 36px; height: 36px; border-radius: 50%; backdrop-filter: blur(4px); }
.swiper-button-next:after, .swiper-button-prev:after { font-size: 16px; font-weight: bold; }
.swiper-button-next:hover, .swiper-button-prev:hover { background: rgba(255,255,255,0.4); }

/* Product Card */
.prod-card { transition: transform .25s, box-shadow .25s; }
.prod-card:hover { transform: translateY(-6px); box-shadow: 0 20px 48px rgba(3,31,65,.13); }
.prod-card img { transition: transform .35s; }
.prod-card:hover img { transform: scale(1.06); }

/* Progress bar flash sale */
.fs-bar { height:6px; border-radius:999px; background:#fee2e2; overflow:hidden; }
.fs-bar-fill { height:100%; border-radius:999px; background:linear-gradient(90deg,#e11d48,#f97316); transition:width .6s; }

/* Brand logo */
.brand-logo { transition: transform .2s; border-radius: 12px; }
.brand-logo:hover { transform: scale(1.08); }

/* Category tabs */
.cat-tab { cursor:pointer; padding:8px 20px; border-radius:999px; font-size:.85rem; font-weight:700;
           border:2px solid #e2e8f0; color:#64748b; transition:all .18s; white-space:nowrap; }
.cat-tab.active { border-color:#e11d48; color:#e11d48; background:#fff1f2; }

/* News card hover */
.news-card { transition: transform .25s, box-shadow .25s; }
.news-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.1); }

/* Dot nav */
.dot { width:8px; height:8px; border-radius:50%; background:#cbd5e1; transition:all .2s; cursor:pointer; }
.dot.active { background:#e11d48; width:24px; border-radius:4px; }
</style>

<!-- ===== HERO SLIDER + SUB BANNERS ===== -->
<section class="bg-slate-900 py-6 px-4">
  <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-4">
    <!-- Main Slider (Swiper) -->
    <div class="flex-1 relative rounded-2xl overflow-hidden min-h-[320px] lg:min-h-[380px]">
      <div class="swiper heroSwiper h-full">
        <div class="swiper-wrapper">
          <?php if (!empty($homeSlides)): foreach ($homeSlides as $s): ?>
          <div class="swiper-slide h-full">
            <div class="absolute inset-0 flex flex-col md:flex-row items-center px-8 lg:px-12 transition-all" style="background: linear-gradient(90deg, <?= e($s['bg_color']) ?>, #000000);">
              <div class="flex-1 z-10 w-full pt-8 md:pt-0">
                <?php if ($s['sub_tag']): ?>
                <span class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-4"><?= e($s['sub_tag']) ?></span>
                <?php endif; ?>
                <h2 class="text-3xl lg:text-5xl font-black text-white font-headline leading-tight mb-2"><?= e($s['title']) ?></h2>
                <p class="text-slate-300 mb-4 text-sm lg:text-base"><?= e($s['description']) ?></p>
                <p class="text-2xl font-black text-red-400 mb-5"><?= e($s['price']) ?></p>
                <?php if ($s['cta_link']): ?>
                <a href="<?= e($s['cta_link']) ?>" class="inline-block bg-red-600 hover:bg-red-500 text-white px-8 py-3 rounded-full font-bold transition-all shadow-lg">Khám phá</a>
                <?php endif; ?>
              </div>
              <div class="w-48 md:w-64 xl:w-80 mt-4 md:mt-0 pb-8 md:pb-0">
                <img src="<?= e($s['product_image']) ?>" alt="<?= e($s['title']) ?>" class="w-full h-48 md:h-64 xl:h-80 object-contain drop-shadow-2xl" loading="lazy"/>
              </div>
            </div>
          </div>
          <?php endforeach; else: ?>
          <!-- Dummy Fallback -->
          <div class="swiper-slide h-full bg-slate-800 flex items-center justify-center">
            <p class="text-white">Chưa có slide nào.</p>
          </div>
          <?php endif; ?>
        </div>
        <!-- Pagination & Navigation -->
        <div class="swiper-pagination mb-2"></div>
        <div class="swiper-button-prev ml-2"></div>
        <div class="swiper-button-next mr-2"></div>
      </div>
    </div>
    
    <!-- Sub Banners -->
    <div class="flex flex-row lg:flex-col gap-4 w-full lg:w-64 mt-2 lg:mt-0 h-auto lg:h-[380px]">
      <?php if (!empty($homeBanners)): foreach ($homeBanners as $b): ?>
      <a href="<?= e($b['link']) ?>" class="flex-1 rounded-2xl overflow-hidden hover:opacity-90 transition group relative block min-h-[120px] lg:min-h-[180px]">
        <img src="<?= e($b['image_url']) ?>" alt="<?= e($b['title']) ?>" class="w-full h-full object-cover absolute inset-0">
      </a>
      <?php endforeach; else: ?>
      <div class="flex-1 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-500 text-xs">Banner 1</div>
      <div class="flex-1 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-500 text-xs">Banner 2</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===== HOT VOUCHERS ===== -->
<?php if (!empty($hotVouchers)): ?>
<section class="py-8 px-4 bg-slate-50">
  <div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-black text-primary font-headline">🎟️ Mã Giảm Giá Hot</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($hotVouchers as $v): ?>
      <div class="bg-white rounded-2xl p-5 border border-dashed border-red-300 relative overflow-hidden flex flex-col hover:shadow-xl transition-all group">
        <!-- Răng cưa giả lập -->
        <div class="absolute top-1/2 -left-3 w-6 h-6 bg-slate-50 rounded-full -translate-y-1/2 border border-dashed border-red-300 border-l-transparent border-t-transparent border-b-transparent"></div>
        <div class="absolute top-1/2 -right-3 w-6 h-6 bg-slate-50 rounded-full -translate-y-1/2 border border-dashed border-red-300 border-r-transparent border-t-transparent border-b-transparent"></div>
        
        <div class="flex items-center gap-3 mb-3">
          <div class="bg-red-50 text-red-600 p-2 rounded-xl">
            <span class="material-symbols-outlined font-bold" style="font-variation-settings:'FILL' 1;">sell</span>
          </div>
          <div>
            <h3 class="font-black text-slate-800 text-lg leading-tight uppercase"><?= e($v['code']) ?></h3>
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">
              Giảm <?= $v['discount_type'] === 'percent' ? $v['discount_value'].'%' : formatPrice($v['discount_value']) ?>
            </p>
          </div>
        </div>
        
        <p class="text-xs text-slate-500 mb-4 flex-1">
          Đơn tối thiểu <?= formatPrice($v['min_order']) ?>
          <?php if ($v['max_discount'] > 0): ?><br>Giảm tối đa <?= formatPrice($v['max_discount']) ?><?php endif; ?>
        </p>

        <?php if ($v['is_collected']): ?>
          <button disabled class="w-full py-2.5 bg-slate-100 text-slate-400 rounded-xl font-bold text-sm cursor-not-allowed border border-slate-200">Đã lưu trong ví</button>
        <?php else: ?>
          <button onclick="collectVoucher(<?= $v['id'] ?>, this)" class="w-full py-2.5 bg-red-100 text-red-600 rounded-xl font-bold text-sm hover:bg-red-600 hover:text-white transition-colors">Lưu voucher</button>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== WHY V-TECH ===== -->
<section class="py-8 px-4 bg-white border-b border-slate-100">
  <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php foreach ([
      ['icon'=>'local_shipping','color'=>'text-blue-600','bg'=>'bg-blue-50','t'=>'Giao hàng 2H','d'=>'Nội thành miễn phí'],
      ['icon'=>'verified_user','color'=>'text-green-600','bg'=>'bg-green-50','t'=>'Bảo hành 24T','d'=>'1 đổi 1 trong 30 ngày'],
      ['icon'=>'credit_card','color'=>'text-purple-600','bg'=>'bg-purple-50','t'=>'Trả góp 0%','d'=>'Duyệt nhanh 15 phút'],
      ['icon'=>'headset_mic','color'=>'text-red-600','bg'=>'bg-red-50','t'=>'Hỗ trợ 24/7','d'=>'Hotline: 1900 1234'],
    ] as $f): ?>
    <div class="flex items-center gap-3 p-3">
      <div class="<?= $f['bg'] ?> p-2.5 rounded-xl flex-shrink-0">
        <span class="material-symbols-outlined <?= $f['color'] ?>" style="font-variation-settings:'FILL' 1;"><?= $f['icon'] ?></span>
      </div>
      <div>
        <p class="font-bold text-slate-800 text-sm"><?= $f['t'] ?></p>
        <p class="text-slate-500 text-xs"><?= $f['d'] ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===== FLASH SALE ===== -->
<?php if ($countdown['total'] > 0): ?>
<section id="flash-sale" class="py-10 px-4 bg-gradient-to-r from-red-600 to-rose-700">
  <div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
      <div class="flex items-center gap-4">
        <div>
          <h2 class="text-3xl font-black text-white font-headline italic">
            <?= $countdown['status'] === 'upcoming' ? '⚡ SẮP DIỄN RA' : '⚡ FLASH SALE' ?>
          </h2>
          <p class="text-white/80 text-xs font-bold"><?= e($countdown['campaign_name']) ?></p>
        </div>
        <!-- Countdown -->
        <div class="flex gap-2" data-countdown="<?= date('c', strtotime($countdown['target_time'])) ?>">
          <?php foreach ([['v'=>$countdown['hours'],'l'=>'Giờ'],['v'=>$countdown['minutes'],'l'=>'Phút'],['v'=>$countdown['seconds'],'l'=>'Giây']] as $u): ?>
          <div class="bg-white text-red-600 w-14 h-14 rounded-xl flex flex-col items-center justify-center">
            <span class="text-xl font-black leading-none" data-countdown-<?= $u['l']==='Giờ'?'hours':($u['l']==='Phút'?'minutes':'seconds') ?>><?= str_pad($u['v'],2,'0',STR_PAD_LEFT) ?></span>
            <span class="text-[10px] font-bold"><?= $u['l'] ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="<?= SITE_URL ?>/shop.php" class="text-white border-2 border-white px-6 py-2.5 rounded-full font-bold hover:bg-white hover:text-red-600 transition-all text-sm">Xem tất cả →</a>
    </div>
    <!-- Products -->
    <?php if (!empty($flashProds)): ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
      <?php foreach ($flashProds as $fp):
        $pct = $fp['max_qty'] > 0 ? min(100, round($fp['sold_qty']/$fp['max_qty']*100)) : 0;
        $remain = max(0, $fp['max_qty'] - $fp['sold_qty']);
        $hot = $pct >= 80;
        $disc = $fp['original_price'] > 0 ? round(($fp['original_price']-$fp['price'])/$fp['original_price']*100) : 0;
      ?>
      <a href="<?= SITE_URL ?>/product.php?id=<?= $fp['id'] ?>" class="bg-white rounded-2xl p-3 flex flex-col hover:shadow-xl transition-all group">
        <div class="relative mb-2">
          <?php if ($hot): ?><span class="absolute top-0 left-0 bg-orange-500 text-white text-[9px] font-black px-2 py-0.5 rounded-br-lg rounded-tl-xl z-10">🔥 SẮP HẾT</span><?php endif; ?>
          <?php if ($disc > 0): ?><span class="absolute top-0 right-0 bg-red-600 text-white text-[9px] font-black px-2 py-0.5 rounded-bl-lg rounded-tr-xl z-10">-<?= $disc ?>%</span><?php endif; ?>
          <img src="<?= e($fp['thumbnail']) ?>" alt="<?= e($fp['name']) ?>" loading="lazy" class="w-full h-28 object-contain group-hover:scale-105 transition-transform"/>
        </div>
        <p class="text-xs font-bold text-slate-700 line-clamp-2 mb-1 flex-1"><?= e($fp['name']) ?></p>
        <p class="text-red-600 font-black text-sm"><?= formatPrice($fp['price']) ?></p>
        <p class="text-slate-400 text-[10px] line-through"><?= formatPrice($fp['original_price']) ?></p>
        <div class="mt-2">
          <div class="fs-bar"><div class="fs-bar-fill" style="width:<?= $pct ?>%"></div></div>
          <p class="text-[10px] text-slate-500 mt-1">Đã bán <?= $fp['sold_qty'] ?>/<?= $fp['max_qty'] ?></p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-8 text-white/70 text-sm">Đang cập nhật sản phẩm flash sale...</div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- ===== BRAND SHOWCASE ===== -->
<section class="py-10 px-4 bg-white">
  <div class="max-w-7xl mx-auto">
    <h2 class="text-2xl font-black text-primary text-center mb-6 font-headline">Thương Hiệu Nổi Bật</h2>
    <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
      <?php $featuredBrands = Brand::getFeatured(6); ?>
      <?php foreach ($featuredBrands as $b): ?>
      <a href="<?= SITE_URL ?>/shop.php?brand=<?= urlencode($b['name']) ?>"
         class="flex flex-col items-center justify-center py-5 px-3 rounded-2xl border-2 border-slate-100 hover:border-red-300 hover:shadow-lg transition-all group">
        <?php if ($b['logo_url']): ?>
          <img src="<?= e(getImageUrl($b['logo_url'])) ?>" alt="<?= e($b['name']) ?>" class="h-12 object-contain mb-2 group-hover:scale-110 transition-transform brand-logo rounded-xl">
        <?php else: ?>
          <div class="w-12 h-12 rounded-full flex items-center justify-center mb-2 font-black text-xs group-hover:scale-110 transition-transform bg-slate-100 text-slate-500">
            <?= substr($b['name'],0,2) ?>
          </div>
        <?php endif; ?>
        <span class="text-sm font-bold text-slate-700 group-hover:text-red-600 transition-colors"><?= e($b['name']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== CATEGORY BLOCKS – Điện thoại nổi bật ===== -->
<section class="py-12 px-4 bg-surface-container-low">
  <div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
      <h2 class="text-2xl font-black text-primary font-headline">📱 Điện Thoại Nổi Bật</h2>
      <!-- Tabs -->
      <div class="flex gap-2 overflow-x-auto pb-1">
        <button class="cat-tab active" onclick="switchCatTab(this,'tab-featured')">Nổi bật</button>
        <button class="cat-tab" onclick="switchCatTab(this,'tab-under5')">Dưới 5 triệu</button>
        <button class="cat-tab" onclick="switchCatTab(this,'tab-mid')">5–10 triệu</button>
        <button class="cat-tab" onclick="switchCatTab(this,'tab-flagship')">Flagship</button>
      </div>
    </div>

    <!-- Tab: Featured -->
    <div id="tab-featured" class="cat-tab-content">
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach (array_slice($featured,0,8) as $p): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php if (empty($featured)): ?><p class="text-center text-slate-400 py-12 col-span-4">Chưa có sản phẩm nổi bật nào.</p><?php endif; ?>
    </div>
    <!-- Tab: Under 5M -->
    <div id="tab-under5" class="cat-tab-content hidden">
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach (array_slice($under5m,0,8) as $p): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php if (empty($under5m)): ?><p class="text-center text-slate-400 py-12 col-span-4">Không có sản phẩm phù hợp.</p><?php endif; ?>
    </div>
    <!-- Tab: Mid Range -->
    <div id="tab-mid" class="cat-tab-content hidden">
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach (array_slice($mid,0,8) as $p): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php if (empty($mid)): ?><p class="text-center text-slate-400 py-12">Không có sản phẩm phù hợp.</p><?php endif; ?>
    </div>
    <!-- Tab: Flagship -->
    <div id="tab-flagship" class="cat-tab-content hidden">
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach (array_slice($flagship,0,8) as $p): ?>
        <?php include __DIR__ . '/includes/product_card.php'; ?>
        <?php endforeach; ?>
      </div>
      <?php if (empty($flagship)): ?><p class="text-center text-slate-400 py-12">Không có sản phẩm phù hợp.</p><?php endif; ?>
    </div>

    <div class="text-center mt-8">
      <a href="<?= SITE_URL ?>/shop.php" class="inline-flex items-center gap-2 border-2 border-primary text-primary px-8 py-3 rounded-full font-bold hover:bg-primary hover:text-white transition-all">
        Xem tất cả sản phẩm <span class="material-symbols-outlined text-sm">arrow_forward</span>
      </a>
    </div>
  </div>
</section>

<!-- ===== TECH NEWS ===== -->
<?php if (!empty($latestNews)): ?>
<section id="news" class="py-12 px-4 bg-white">
  <div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-black text-primary font-headline">📰 Tin Tức Công Nghệ</h2>
      <a href="<?= SITE_URL ?>/news.php" class="text-red-600 font-bold text-sm hover:underline">Xem thêm →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php foreach ($latestNews as $news): ?>
      <a href="<?= SITE_URL ?>/news_detail.php?slug=<?= e($news['slug']) ?>" class="news-card bg-white rounded-2xl overflow-hidden border border-slate-100 flex flex-col group hover:shadow-xl transition-all duration-300">
        <div class="relative overflow-hidden h-44">
          <img src="<?= e(getImageUrl($news['thumbnail'])) ?>" alt="<?= e($news['title']) ?>"
               loading="lazy" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"/>
          <span class="absolute top-3 left-3 flex flex-wrap gap-1">
            <?php foreach(explode(',', $news['tags'] ?: $news['category_name']) as $tag): ?>
            <span class="bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full"><?= e(trim($tag)) ?></span>
            <?php endforeach; ?>
          </span>
        </div>
        <div class="p-4 flex-1 flex flex-col">
          <h3 class="font-bold text-slate-800 text-sm line-clamp-2 mb-2 flex-1 group-hover:text-red-600 transition-colors"><?= e($news['title']) ?></h3>
          <p class="text-slate-500 text-xs line-clamp-2 mb-3"><?= e($news['summary']) ?></p>
          <div class="flex items-center justify-between text-xs text-slate-400">
            <span><?= date('d/m/Y', strtotime($news['published_at'])) ?></span>
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">visibility</span><?= number_format($news['views_count']) ?>
            </span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== CTA BANNER ===== -->
<section class="py-16 px-4 bg-gradient-to-r from-slate-900 via-primary-container to-slate-900">
  <div class="max-w-3xl mx-auto text-center">
    <h2 class="text-4xl font-black text-white font-headline mb-3">Chưa tìm thấy điện thoại ưng ý?</h2>
    <p class="text-slate-300 mb-7">Hơn <?= rand(500,600) ?> mẫu điện thoại đang chờ bạn khám phá. Lọc theo giá, hãng, tính năng trong vài giây.</p>
    <div class="flex flex-wrap gap-4 justify-center">
      <a href="<?= SITE_URL ?>/shop.php" class="bg-red-600 hover:bg-red-500 text-white px-8 py-4 rounded-full font-bold text-lg transition-all shadow-lg">Khám phá ngay</a>
      <a href="<?= SITE_URL ?>/compare.php" class="border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-primary transition-all">So sánh điện thoại</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
// ===== Swiper Hero Slider =====
const heroSwiper = new Swiper('.heroSwiper', {
  loop: true,
  autoplay: { delay: 4000, disableOnInteraction: false },
  pagination: { el: '.swiper-pagination', clickable: true },
  navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
  effect: 'fade',
  fadeEffect: { crossFade: true }
});

// ===== Category Tabs =====
function switchCatTab(btn, tabId) {
  document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.cat-tab-content').forEach(c => c.classList.add('hidden'));
  btn.classList.add('active');
  const el = document.getElementById(tabId);
  if (el) el.classList.remove('hidden');
}

// ===== Countdown =====
document.addEventListener('DOMContentLoaded', () => {
  const els = document.querySelectorAll('[data-countdown]');
  if (!els.length) return;
  const end = new Date(els[0].dataset.countdown);
  function tick() {
    const diff = Math.max(0, Math.floor((end - new Date()) / 1000));
    document.querySelectorAll('[data-countdown-days]').forEach(e => e.textContent = String(Math.floor(diff/86400)).padStart(2,'0'));
    document.querySelectorAll('[data-countdown-hours]').forEach(e => e.textContent = String(Math.floor(diff%86400/3600)).padStart(2,'0'));
    document.querySelectorAll('[data-countdown-minutes]').forEach(e => e.textContent = String(Math.floor(diff%3600/60)).padStart(2,'0'));
    document.querySelectorAll('[data-countdown-seconds]').forEach(e => e.textContent = String(diff%60).padStart(2,'0'));
  }
  tick(); setInterval(tick, 1000);
});

// ===== Collect Voucher =====
function collectVoucher(couponId, btn) {
  if (!<?= isLoggedIn() ? 'true' : 'false' ?>) {
    alert('Vui lòng đăng nhập để lưu mã giảm giá.');
    window.location.href = '<?= SITE_URL ?>/login.php';
    return;
  }
  
  const formData = new FormData();
  formData.append('coupon_id', couponId);
  
  fetch('<?= SITE_URL ?>/api/collect_voucher.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      btn.textContent = 'Đã lưu trong ví';
      btn.disabled = true;
      btn.classList.remove('bg-red-100', 'text-red-600', 'hover:bg-red-600', 'hover:text-white');
      btn.classList.add('bg-slate-100', 'text-slate-400', 'cursor-not-allowed', 'border', 'border-slate-200');
    } else {
      alert(data.message);
    }
  })
  .catch(err => alert('Lỗi kết nối.'));
}
</script>

