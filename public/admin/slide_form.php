<?php
$pageTitle = "Thêm/Sửa Slide Chính";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/Slide.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slide = [
    'title' => '', 'sub_tag' => '', 'description' => '', 'price' => '',
    'product_image' => '', 'bg_color' => '#0f172a', 'cta_link' => '',
    'start_date' => '', 'end_date' => '', 'is_active' => 1
];

if ($id) {
    $slide = Slide::getById($id);
    if (!$slide) redirect('slides.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productImage = $_POST['product_image'];
    
    // Xử lý upload ảnh nếu có
    if (isset($_FILES['product_image_file']) && $_FILES['product_image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../public/assets/images/slides/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['product_image_file']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['product_image_file']['tmp_name'], $targetPath)) {
            $productImage = SITE_URL . '/assets/images/slides/' . $fileName;
        }
    }

    $data = [
        'title' => $_POST['title'],
        'sub_tag' => $_POST['sub_tag'],
        'description' => $_POST['description'],
        'price' => $_POST['price'],
        'product_image' => $productImage,
        'bg_color' => $_POST['bg_color'],
        'cta_link' => $_POST['cta_link'],
        'start_date' => $_POST['start_date'] ?: null,
        'end_date' => $_POST['end_date'] ?: null,
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    if ($id) {
        Slide::update($id, $data);
    } else {
        $data['sort_order'] = 0;
        Slide::insert($data);
    }
    redirect('slides.php?msg=saved');
}
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10 px-6 py-4 flex items-center gap-4">
        <a href="slides.php" class="text-slate-500 hover:text-slate-800"><span class="material-symbols-outlined">arrow_back</span></a>
        <h1 class="text-2xl font-black text-slate-800"><?= $id ? 'Sửa Slide' : 'Thêm Slide Mới' ?></h1>
    </header>

    <div class="p-6 max-w-7xl mx-auto flex flex-col xl:flex-row gap-6">
        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data" class="flex-1 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tiêu đề (Title)</label>
                    <input type="text" name="title" id="title" value="<?= e($slide['title']) ?>" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tag phụ (Sub-tag)</label>
                    <input type="text" name="sub_tag" id="sub_tag" value="<?= e($slide['sub_tag']) ?>" placeholder="Vd: 🔥 Đặt trước ngay" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Giá bán hiển thị (Price)</label>
                    <input type="text" name="price" id="price" value="<?= e($slide['price']) ?>" placeholder="Vd: 34.990.000đ" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Mô tả ngắn (Description)</label>
                    <input type="text" name="description" id="description" value="<?= e($slide['description']) ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ảnh Sản Phẩm (PNG trong suốt)</label>
                    <div class="flex flex-col gap-2">
                        <input type="file" name="product_image_file" id="product_image_file" accept="image/png" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-400 font-medium whitespace-nowrap">Hoặc nhập Link ảnh:</span>
                            <input type="text" name="product_image" id="product_image" value="<?= e($slide['product_image']) ?>" placeholder="https://..." class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 text-sm">
                        </div>
                    </div>
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Màu Nền (Background Color)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="bg_color" id="bg_color" value="<?= e($slide['bg_color']) ?>" class="h-10 w-16 p-1 bg-white rounded cursor-pointer border border-slate-300">
                        <span class="text-xs text-slate-500">Nên chọn màu đồng bộ với máy</span>
                    </div>
                </div>
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-sm font-bold text-slate-700 mb-1">Link nút Call-to-action</label>
                    <input type="text" name="cta_link" id="cta_link" value="<?= e($slide['cta_link']) ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ngày bắt đầu hiển thị</label>
                    <input type="datetime-local" name="start_date" value="<?= $slide['start_date'] ? date('Y-m-d\TH:i', strtotime($slide['start_date'])) : '' ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ngày kết thúc</label>
                    <input type="datetime-local" name="end_date" value="<?= $slide['end_date'] ? date('Y-m-d\TH:i', strtotime($slide['end_date'])) : '' ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                </div>
                <div class="col-span-2 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" class="rounded text-red-600 focus:ring-red-500" <?= $slide['is_active'] ? 'checked' : '' ?>>
                        <span class="font-bold text-slate-700">Kích hoạt Slide này</span>
                    </label>
                </div>
            </div>
            <div class="mt-8 border-t border-slate-200 pt-4 text-right">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg transition-colors">Lưu Slide</button>
            </div>
        </form>

        <!-- PREVIEW -->
        <div class="xl:w-1/2 flex flex-col gap-2">
            <h3 class="font-bold text-slate-800 text-lg">Real-time Preview</h3>
            <div id="preview-box" class="relative rounded-2xl overflow-hidden min-h-[320px] bg-slate-900 flex items-center px-8 shadow-xl transition-all duration-300">
                <div class="flex-1 z-10">
                    <span id="prev_tag" class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-4"></span>
                    <h2 id="prev_title" class="text-3xl font-black text-white font-headline leading-tight mb-2"></h2>
                    <p id="prev_desc" class="text-slate-300 mb-4 text-sm"></p>
                    <p id="prev_price" class="text-2xl font-black text-red-400 mb-5"></p>
                    <a href="javascript:;" class="inline-block bg-red-600 text-white px-8 py-3 rounded-full font-bold shadow-lg">Mua ngay</a>
                </div>
                <div class="w-48 xl:w-64">
                    <img id="prev_img" src="" class="w-full h-48 xl:h-64 object-contain drop-shadow-2xl"/>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-2 text-center">Giao diện xem trước có thể khác biệt đôi chút so với thực tế tuỳ kích thước màn hình.</p>
        </div>
    </div>
</main>

<script>
    const inputs = ['title', 'sub_tag', 'description', 'price', 'product_image', 'bg_color'];
    
    function updatePreview() {
        document.getElementById('prev_title').textContent = document.getElementById('title').value || 'Tiêu đề Slide';
        document.getElementById('prev_tag').textContent = document.getElementById('sub_tag').value || 'Tag';
        document.getElementById('prev_desc').textContent = document.getElementById('description').value || 'Mô tả ngắn';
        document.getElementById('prev_price').textContent = document.getElementById('price').value || 'Giá';
        
        let img = document.getElementById('product_image').value;
        document.getElementById('prev_img').src = img ? img : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
        
        let color = document.getElementById('bg_color').value;
        // Generate a subtle gradient from the chosen color to a darker version of it or black
        document.getElementById('preview-box').style.background = `linear-gradient(90deg, ${color}, #000000)`;
    }

    const fileInput = document.getElementById('product_image_file');
    
    fileInput.addEventListener('change', function(e) {
        if(this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('prev_img').src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    inputs.forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });
    
    // Init on load
    updatePreview();
</script>
</body>
</html>
