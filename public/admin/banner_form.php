<?php
$pageTitle = "Thêm/Sửa Banner Phụ";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/Banner.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$banner = [
    'title' => '', 'image_url' => '', 'link' => '', 'is_active' => 1
];

if ($id) {
    $banner = Banner::getById($id);
    if (!$banner) redirect('slides.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageUrl = $_POST['image_url'];
    
    // Xử lý upload ảnh nếu có
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../public/assets/images/banners/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image_file']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
            $imageUrl = SITE_URL . '/assets/images/banners/' . $fileName;
        }
    }

    $data = [
        'title' => $_POST['title'],
        'image_url' => $imageUrl,
        'link' => $_POST['link'],
        'is_active' => isset($_POST['is_active']) ? 1 : 0
    ];
    if ($id) {
        Banner::update($id, $data);
    } else {
        $data['sort_order'] = 0;
        Banner::insert($data);
    }
    redirect('slides.php?msg=saved');
}
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10 px-6 py-4 flex items-center gap-4">
        <a href="slides.php" class="text-slate-500 hover:text-slate-800"><span class="material-symbols-outlined">arrow_back</span></a>
        <h1 class="text-2xl font-black text-slate-800"><?= $id ? 'Sửa Banner' : 'Thêm Banner Mới' ?></h1>
    </header>

    <div class="p-6 max-w-4xl mx-auto flex flex-col md:flex-row gap-6">
        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data" class="flex-1 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tiêu đề (Để phân biệt/quản lý)</label>
                    <input type="text" name="title" id="title" value="<?= e($banner['title']) ?>" class="w-full rounded-lg border-slate-300 focus:border-purple-500 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ảnh Banner</label>
                    <div class="flex flex-col gap-2">
                        <input type="file" name="image_file" id="image_file" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-400 font-medium whitespace-nowrap">Hoặc nhập Link ảnh:</span>
                            <input type="text" name="image_url" id="image_url" value="<?= e($banner['image_url']) ?>" placeholder="https://..." class="w-full rounded-lg border-slate-300 focus:border-purple-500 focus:ring-purple-500 text-sm">
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Nên dùng ảnh tỷ lệ 16:9 hoặc chữ nhật ngang phù hợp với layout nhỏ bên phải.</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Link Đích (Khi click vào ảnh)</label>
                    <input type="text" name="link" value="<?= e($banner['link']) ?>" class="w-full rounded-lg border-slate-300 focus:border-purple-500 focus:ring-purple-500">
                </div>
                <div class="mt-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" class="rounded text-purple-600 focus:ring-purple-500" <?= $banner['is_active'] ? 'checked' : '' ?>>
                        <span class="font-bold text-slate-700">Kích hoạt Banner này</span>
                    </label>
                </div>
            </div>
            <div class="mt-8 border-t border-slate-200 pt-4 text-right">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2 rounded-lg transition-colors">Lưu Banner</button>
            </div>
        </form>

        <!-- PREVIEW -->
        <div class="w-64 flex flex-col gap-2">
            <h3 class="font-bold text-slate-800 text-lg">Preview</h3>
            <div class="rounded-xl overflow-hidden shadow border border-slate-200 bg-slate-100 aspect-video flex items-center justify-center relative">
                <img id="prev_img" src="<?= e($banner['image_url']) ?>" class="w-full h-full object-cover" onerror="this.style.display='none'" onload="this.style.display='block'">
                <span id="prev_ph" class="text-xs text-slate-400 absolute <?= $banner['image_url'] ? 'hidden' : '' ?>">Chưa có ảnh</span>
            </div>
        </div>
    </div>
</main>

<script>
    const imgInput = document.getElementById('image_url');
    const fileInput = document.getElementById('image_file');
    const prevImg = document.getElementById('prev_img');
    const prevPh = document.getElementById('prev_ph');

    function updatePreview(src) {
        if(src) {
            prevImg.src = src;
            prevImg.style.display = 'block';
            prevPh.classList.add('hidden');
        } else {
            prevImg.src = '';
            prevImg.style.display = 'none';
            prevPh.classList.remove('hidden');
        }
    }

    imgInput.addEventListener('input', function() {
        updatePreview(this.value);
    });

    fileInput.addEventListener('change', function(e) {
        if(this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                updatePreview(e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
</body>
</html>
