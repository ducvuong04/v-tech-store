<?php
$pageTitle = "Quản lý Slide & Banner";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/Slide.php';
require_once __DIR__ . '/../../app/Models/Banner.php';

if (isset($_GET['delete_slide'])) {
    Slide::delete((int)$_GET['delete_slide']);
    redirect('slides.php?msg=deleted');
}
if (isset($_GET['delete_banner'])) {
    Banner::delete((int)$_GET['delete_banner']);
    redirect('slides.php?msg=deleted');
}

$slides = Slide::getAll();
$banners = Banner::getAll();
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <!-- Topbar -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="flex items-center justify-between px-6 py-4">
            <h1 class="text-2xl font-black text-slate-800">Quản lý Slide & Banner</h1>
            <div class="flex gap-3">
                <a href="slide_form.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-sm">add</span> Thêm Slide
                </a>
                <a href="banner_form.php" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-lg font-medium flex items-center gap-2 transition-colors">
                    <span class="material-symbols-outlined text-sm">add</span> Thêm Banner Phụ
                </a>
            </div>
        </div>
    </header>

    <div class="p-6 max-w-7xl mx-auto grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Main Slides -->
        <div class="xl:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="font-bold text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-600">view_carousel</span> Slide Chính (Trái)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">Kéo thả để thay đổi thứ tự hiển thị. Các Slide hết hạn sẽ bị ẩn.</p>
                </div>
                <div class="p-4">
                    <ul id="sortable-slides" class="space-y-3">
                        <?php foreach ($slides as $s): ?>
                        <li data-id="<?= $s['id'] ?>" class="flex items-center gap-4 p-3 bg-white border border-slate-200 rounded-lg shadow-sm cursor-move hover:border-red-300 transition-colors">
                            <span class="material-symbols-outlined text-slate-400">drag_indicator</span>
                            <div class="w-20 h-14 rounded overflow-hidden flex items-center justify-center shrink-0 relative" style="background-color: <?= e($s['bg_color']) ?>">
                                <img src="<?= e($s['product_image']) ?>" alt="" class="h-full object-contain mix-blend-normal">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-slate-800 truncate"><?= e($s['title']) ?></p>
                                <p class="text-xs text-slate-500 truncate"><?= e($s['description']) ?></p>
                            </div>
                            <div class="text-right shrink-0">
                                <?php if ($s['is_active']): ?>
                                <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded-full">Hiện</span>
                                <?php else: ?>
                                <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-1 rounded-full">Ẩn</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-2 shrink-0 border-l border-slate-100 pl-4 ml-2">
                                <a href="slide_form.php?id=<?= $s['id'] ?>" class="text-blue-600 hover:text-blue-800 bg-blue-50 p-1.5 rounded transition-colors"><span class="material-symbols-outlined text-sm">edit</span></a>
                                <a href="slides.php?delete_slide=<?= $s['id'] ?>" onclick="return confirm('Xóa slide này?')" class="text-red-600 hover:text-red-800 bg-red-50 p-1.5 rounded transition-colors"><span class="material-symbols-outlined text-sm">delete</span></a>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Side Banners -->
        <div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="font-bold text-slate-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-purple-600">splitscreen</span> Banner Phụ (Phải)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">2 Banner phụ hiển thị bên cạnh Slide chính.</p>
                </div>
                <div class="p-4">
                    <ul id="sortable-banners" class="space-y-3">
                        <?php foreach ($banners as $b): ?>
                        <li data-id="<?= $b['id'] ?>" class="flex items-center gap-3 p-3 bg-white border border-slate-200 rounded-lg shadow-sm cursor-move hover:border-purple-300 transition-colors">
                            <span class="material-symbols-outlined text-slate-400">drag_indicator</span>
                            <div class="w-16 h-12 rounded bg-slate-100 overflow-hidden shrink-0">
                                <img src="<?= e($b['image_url']) ?>" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-slate-800 text-sm truncate"><?= e($b['title']) ?></p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0 border-l border-slate-100 pl-2">
                                <a href="banner_form.php?id=<?= $b['id'] ?>" class="text-blue-600 p-1"><span class="material-symbols-outlined text-sm">edit</span></a>
                                <a href="slides.php?delete_banner=<?= $b['id'] ?>" onclick="return confirm('Xóa banner này?')" class="text-red-600 p-1"><span class="material-symbols-outlined text-sm">delete</span></a>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
// Sortable for Slides
new Sortable(document.getElementById('sortable-slides'), {
    animation: 150,
    onEnd: function () {
        let order = [];
        document.querySelectorAll('#sortable-slides li').forEach((el, index) => {
            order.push({id: el.dataset.id, sort_order: index});
        });
        saveOrder('slide', order);
    }
});

// Sortable for Banners
new Sortable(document.getElementById('sortable-banners'), {
    animation: 150,
    onEnd: function () {
        let order = [];
        document.querySelectorAll('#sortable-banners li').forEach((el, index) => {
            order.push({id: el.dataset.id, sort_order: index});
        });
        saveOrder('banner', order);
    }
});

function saveOrder(type, order) {
    fetch('api_slides.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'sort', type: type, order: order })
    }).then(r => r.json()).then(res => {
        if (!res.success) alert('Lỗi khi lưu thứ tự');
    });
}
</script>
</body>
</html>
