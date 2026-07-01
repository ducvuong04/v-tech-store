<?php
// ============================================================
// compare.php - So sánh sản phẩm
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Product.php';

$idsParam = get('ids');
$products = [];
if ($idsParam) {
    $ids = array_filter(array_map('intval', explode(',', $idsParam)));
    // Limit to 3 max
    $ids = array_slice($ids, 0, 3);
    foreach ($ids as $id) {
        $p = Product::getById($id);
        if ($p) {
            $p['specs'] = decodeJson($p['specs']);
            $products[] = $p;
        }
    }
}

// Get feature products for suggestions
$suggestions = Product::getFeatured(4);

$pageTitle = 'So sánh sản phẩm | V-Tech';
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-end mb-8">
        <h1 class="text-3xl font-black font-headline text-primary">So sánh sản phẩm</h1>
        <?php if (!empty($products)): ?>
        <a href="compare.php" class="text-error font-bold hover:underline text-sm flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">clear_all</span> Xóa tất cả
        </a>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="bg-surface-container-low rounded-3xl p-16 text-center border border-outline-variant/30 flex flex-col items-center justify-center">
            <span class="material-symbols-outlined text-7xl text-outline-variant mb-4">compare</span>
            <h2 class="text-xl font-bold text-primary mb-2">Chưa có sản phẩm nào để so sánh</h2>
            <p class="text-on-surface-variant max-w-sm mb-8">Vui lòng chọn các sản phẩm bạn muốn so sánh từ danh mục.</p>
            <a href="shop.php" class="bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-primary-container transition-all">Khám phá sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto pb-8">
            <table class="w-full border-collapse min-w-[800px] text-sm">
                <!-- Vùng ảnh và nút Xoá -->
                <thead>
                    <tr>
                        <th class="w-1/4 p-4 align-bottom text-left border-b-2 border-surface-container-high">
                            <p class="text-on-surface-variant font-medium">So sánh <?= count($products) ?> sản phẩm</p>
                        </th>
                        <?php foreach ($products as $p): ?>
                        <th class="w-1/4 p-4 align-top text-center border-b-2 border-surface-container-high relative group">
                            <?php
                                // Link bỏ sản phẩm này
                                $currentIds = array_column($products, 'id');
                                $newIds = array_diff($currentIds, [$p['id']]);
                                $removeLink = 'compare.php' . (!empty($newIds) ? '?ids=' . implode(',', $newIds) : '');
                            ?>
                            <a href="<?= $removeLink ?>" class="absolute top-4 right-4 w-8 h-8 bg-surface-container-low hover:bg-error hover:text-white text-on-surface-variant rounded-full flex items-center justify-center transition-colors shadow-sm">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                            </a>
                            <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 mb-4 h-48 flex items-center justify-center">
                                <img src="<?= e($p['thumbnail']) ?>" alt="<?= e($p['name']) ?>" class="max-h-full max-w-full object-contain"/>
                            </div>
                            <h3 class="font-headline font-bold text-base text-primary line-clamp-2 min-h-[48px]"><?= e($p['name']) ?></h3>
                            <p class="text-error font-black text-lg my-2"><?= formatPrice($p['price']) ?></p>
                            <button onclick="addToCart(<?= $p['id'] ?>)" class="w-full py-2 bg-primary text-white rounded-full font-bold hover:bg-primary-container transition-all">
                                Thêm vào giỏ
                            </button>
                        </th>
                        <?php endforeach; ?>
                        <!-- Chỗ trống nếu chưa đủ 3 -->
                        <?php for ($i=count($products); $i<3; $i++): ?>
                        <th class="w-1/4 p-4 align-middle text-center border-b-2 border-surface-container-high">
                            <div class="border-2 border-dashed border-outline-variant/50 rounded-2xl h-48 flex flex-col items-center justify-center text-outline-variant">
                                <span class="material-symbols-outlined text-4xl mb-2">add</span>
                                <span class="font-medium text-xs">Thêm sản phẩm</span>
                            </div>
                        </th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <!-- Các thông số -->
                <tbody>
                    <?php
                        // Lưu tất cả keys của spec để hiện
                        $allSpecs = [];
                        foreach ($products as $p) {
                            if (is_array($p['specs'])) {
                                foreach ($p['specs'] as $k => $v) {
                                    $allSpecs[$k] = 1;
                                }
                            }
                        }
                    ?>
                    <?php foreach ($allSpecs as $specKey => $val): ?>
                    <tr class="group hover:bg-surface-container-lowest transition-colors">
                        <td class="p-4 border-b border-surface-container-high font-bold text-primary font-headline bg-surface-container-low/50">
                            <?= e($specKey) ?>
                        </td>
                        <?php foreach ($products as $p): ?>
                        <td class="p-4 border-b border-surface-container-high text-center text-on-surface">
                            <?= isset($p['specs'][$specKey]) ? e($p['specs'][$specKey]) : '<span class="text-outline-variant">—</span>' ?>
                        </td>
                        <?php endforeach; ?>
                        <?php for ($i=count($products); $i<3; $i++): ?>
                            <td class="p-4 border-b border-surface-container-high text-center"></td>
                        <?php endfor; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Modal/Tự chọn: Suggestion -->
    <section class="mt-16">
        <h2 class="text-2xl font-black font-headline text-primary mb-6">Sản phẩm nổi bật</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <?php foreach ($suggestions as $s): ?>
            <div class="bg-white rounded-2xl p-4 border border-outline-variant/30 flex items-center gap-4 hover:shadow-md transition-shadow">
                <img src="<?= e($s['thumbnail']) ?>" class="w-16 h-16 object-contain"/>
                <div class="flex-1">
                    <p class="font-bold text-sm text-primary line-clamp-1 mb-1"><?= e($s['name']) ?></p>
                    <p class="text-error font-black text-xs"><?= formatPrice($s['price']) ?></p>
                    <?php
                        $ids = array_filter(array_map('intval', explode(',', $idsParam)));
                        if (!in_array($s['id'], $ids) && count($ids) < 3) {
                            $addIds = $ids;
                            $addIds[] = $s['id'];
                            $addLink = 'compare.php?ids=' . implode(',', $addIds);
                            echo '<a href="'.$addLink.'" class="text-[10px] text-secondary font-bold hover:underline mt-1 inline-block">Thêm vào so sánh</a>';
                        } elseif (in_array($s['id'], $ids)) {
                            echo '<span class="text-[10px] text-green-600 font-bold mt-1 inline-block">Đang so sánh</span>';
                        }
                    ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
