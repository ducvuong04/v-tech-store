<?php
// ============================================================
// includes/product_card.php — Reusable Product Card (dùng $p)
// ============================================================
$_disc  = ($p['original_price'] && $p['original_price'] > $p['price'])
          ? (int)round(($p['original_price']-$p['price'])/$p['original_price']*100) : 0;
$_specs = decodeJson($p['specs'] ?? '{}');
$_chip  = $_specs['Chipset'] ?? ($_specs['Chip'] ?? '');
$_ram   = $_specs['RAM'] ?? '';
$_bat   = $_specs['Pin'] ?? ($_specs['Battery'] ?? '');
$_tags  = [];
if ($_disc >= 15) $_tags[] = ['txt'=>"Giảm {$_disc}%", 'cls'=>'bg-red-600'];
elseif ($_disc > 0) $_tags[] = ['txt'=>"Giảm {$_disc}%", 'cls'=>'bg-orange-500'];
if (!empty($p['is_featured'])) $_tags[] = ['txt'=>'Nổi bật', 'cls'=>'bg-primary'];
$_rating = round((float)($p['rating'] ?? 0), 1);
$_sold   = (int)($p['sold_count'] ?? 0);
?>
<div class="prod-card bg-white rounded-2xl p-4 flex flex-col relative overflow-hidden border border-slate-100 shadow-sm hover:shadow-[0_8px_24px_rgba(0,0,0,0.06)] hover:-translate-y-1 transition-all duration-300 group">
    <!-- Tags -->
    <?php if (!empty($_tags)): ?>
    <div class="absolute top-0 left-0 flex flex-col gap-1 z-10">
        <?php foreach (array_slice($_tags,0,2) as $tag): ?>
        <span class="<?= $tag['cls'] ?> text-white text-[10px] font-black px-2 py-0.5 rounded-br-lg rounded-tl-xl"><?= $tag['txt'] ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <!-- Trả góp tag -->
    <span class="absolute top-0 right-0 bg-blue-600 text-white text-[9px] font-black px-2 py-0.5 rounded-bl-lg rounded-tr-xl">Trả góp 0%</span>

    <!-- Image -->
    <a href="<?= SITE_URL ?>/product.php?id=<?= $p['id'] ?>" class="block overflow-hidden mb-3">
        <img src="<?= e($p['thumbnail']) ?>" alt="<?= e($p['name']) ?>"
             loading="lazy"
             class="w-full h-40 object-contain transition-transform duration-300 group-hover:scale-105"/>
    </a>

    <!-- Name -->
    <a href="<?= SITE_URL ?>/product.php?id=<?= $p['id'] ?>">
        <h3 class="font-bold text-sm text-slate-800 hover:text-red-600 transition-colors line-clamp-2 mb-2"><?= e($p['name']) ?></h3>
    </a>

    <!-- Rating -->
    <div class="flex items-center gap-1 mb-2">
        <?php for($i=1;$i<=5;$i++): ?>
        <span class="material-symbols-outlined text-amber-400 text-[13px]" style="font-variation-settings:'FILL' <?= $i<=round($_rating)?'1':'0' ?>;">star</span>
        <?php endfor; ?>
        <span class="text-[11px] text-slate-400 ml-1"><?= $_rating > 0 ? $_rating : '' ?></span>
        <?php if ($_sold > 0): ?>
        <span class="text-[11px] text-slate-400 ml-auto">Đã bán <?= number_format($_sold) ?></span>
        <?php endif; ?>
    </div>

    <!-- Spec icons -->
    <?php if ($_chip || $_ram || $_bat): ?>
    <div class="flex flex-wrap gap-1 mb-3">
        <?php if ($_chip): ?><span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-medium">⚡ <?= e(mb_substr($_chip,0,12)) ?></span><?php endif; ?>
        <?php if ($_ram): ?><span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-medium">💾 <?= e($_ram) ?></span><?php endif; ?>
        <?php if ($_bat): ?><span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-medium">🔋 <?= e(mb_substr($_bat,0,12)) ?></span><?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Price -->
    <div class="flex items-baseline gap-2 mb-3 mt-auto">
        <span class="text-red-600 font-black text-base"><?= formatPrice($p['price']) ?></span>
        <?php if ($p['original_price'] && $p['original_price'] > $p['price']): ?>
        <span class="text-slate-400 text-xs line-through"><?= formatPrice($p['original_price']) ?></span>
        <?php endif; ?>
    </div>

    <!-- Add to cart -->
    <button onclick="addToCart(<?= $p['id'] ?>)"
            class="w-full py-2.5 border-2 border-primary text-primary rounded-full font-bold text-sm hover:bg-primary hover:text-white transition-all">
        Thêm vào giỏ
    </button>
</div>
