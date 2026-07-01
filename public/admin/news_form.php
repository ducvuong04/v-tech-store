<?php
$pageTitle = "Thêm/Sửa Bài viết";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Models/News.php';
require_once __DIR__ . '/../../app/Models/NewsCategory.php';

requireEditor();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = [
    'title' => '', 'slug' => '', 'thumbnail' => '', 'summary' => '', 'content' => '', 
    'category_id' => 0, 'tags' => '', 'status' => 'draft', 'meta_title' => '', 'meta_desc' => '',
    'published_at' => date('Y-m-d\TH:i')
];
$selectedProducts = [];

if ($id) {
    $post = News::getById($id);
    if (!$post) redirect('news.php');
    if ($post['published_at']) {
        $post['published_at'] = date('Y-m-d\TH:i', strtotime($post['published_at']));
    }
    $related = News::getRelatedProducts($id);
    foreach ($related as $r) {
        $selectedProducts[] = $r['id'];
    }
}

$categories = NewsCategory::getAll();
$products = DB::query("SELECT id, name FROM products ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thumbnail = $_POST['thumbnail_url'] ?? '';
    
    if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../public/assets/images/news/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = time() . '_' . basename($_FILES['thumbnail_file']['name']);
        if (move_uploaded_file($_FILES['thumbnail_file']['tmp_name'], $uploadDir . $fileName)) {
            $thumbnail = SITE_URL . '/assets/images/news/' . $fileName;
        }
    }

    $data = [
        'title' => $_POST['title'],
        'slug' => $_POST['slug'],
        'thumbnail' => $thumbnail,
        'summary' => $_POST['summary'],
        'content' => $_POST['content'],
        'category_id' => (int)$_POST['category_id'],
        'tags' => $_POST['tags'],
        'status' => $_POST['status'],
        'meta_title' => $_POST['meta_title'],
        'meta_desc' => $_POST['meta_desc'],
        'published_at' => $_POST['published_at'] ? date('Y-m-d H:i:s', strtotime($_POST['published_at'])) : null,
    ];

    if ($id) {
        News::update($id, $data);
        $newsId = $id;
    } else {
        $newsId = News::insert($data);
    }

    News::detachAllProducts($newsId);
    if (!empty($_POST['products'])) {
        foreach ($_POST['products'] as $pId) {
            News::attachProduct($newsId, (int)$pId);
        }
    }

    redirect('news.php?msg=saved');
}
?>
<main class="flex-1 h-screen overflow-y-auto bg-slate-50">
    <header class="bg-white shadow-sm sticky top-0 z-10 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="news.php" class="text-slate-500 hover:text-slate-800"><span class="material-symbols-outlined">arrow_back</span></a>
            <h1 class="text-2xl font-black text-slate-800"><?= $id ? 'Sửa Bài viết' : 'Viết Bài mới' ?></h1>
        </div>
        <button type="button" onclick="document.getElementById('newsForm').submit()" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg transition-colors">Lưu Bài Viết</button>
    </header>

    <div class="p-6 max-w-6xl mx-auto">
        <form id="newsForm" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Cột nội dung chính -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Tiêu đề bài viết</label>
                        <input type="text" name="title" id="title" value="<?= e($post['title']) ?>" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 font-bold text-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Đường dẫn tĩnh (URL)</label>
                        <input type="text" name="slug" id="slug" value="<?= e($post['slug']) ?>" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 font-mono text-sm text-slate-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Mô tả ngắn (Summary)</label>
                        <textarea name="summary" rows="3" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 text-sm"><?= e($post['summary']) ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nội dung bài viết</label>
                        <textarea name="content" id="editor"><?= e($post['content']) ?></textarea>
                    </div>
                </div>

                <!-- SEO Block -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 text-lg border-b border-slate-100 pb-2">Tối ưu SEO</h3>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="<?= e($post['meta_title']) ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Meta Description</label>
                        <textarea name="meta_desc" rows="2" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500"><?= e($post['meta_desc']) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Cột cài đặt phụ -->
            <div class="space-y-6">
                <!-- Status & Publish Date -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 text-lg border-b border-slate-100 pb-2">Đăng bài</h3>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Trạng thái</label>
                        <select name="status" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 font-medium">
                            <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Bản nháp</option>
                            <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Công khai</option>
                            <option value="scheduled" <?= $post['status'] === 'scheduled' ? 'selected' : '' ?>>Hẹn giờ đăng</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Ngày giờ đăng</label>
                        <input type="datetime-local" name="published_at" value="<?= $post['published_at'] ?>" class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                    </div>
                </div>

                <!-- Category & Tags -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Danh mục</label>
                        <select name="category_id" required class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $post['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nhãn (Tags)</label>
                        <input type="text" name="tags" value="<?= e($post['tags']) ?>" placeholder="VD: Đánh giá, Mở hộp..." class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500">
                    </div>
                </div>

                <!-- Thumbnail -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 text-lg border-b border-slate-100 pb-2">Ảnh đại diện (16:9)</h3>
                    <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                    <input type="text" name="thumbnail_url" id="thumbnail_url" value="<?= e($post['thumbnail']) ?>" placeholder="Hoặc nhập link ảnh..." class="w-full rounded-lg border-slate-300 focus:border-red-500 focus:ring-red-500 text-sm mt-2">
                    
                    <div class="mt-4 rounded-lg overflow-hidden border border-slate-200 aspect-video flex items-center justify-center bg-slate-50 relative">
                        <img id="prev_thumb" src="<?= e($post['thumbnail']) ?>" class="w-full h-full object-cover" onerror="this.style.display='none'" onload="this.style.display='block'">
                        <span id="prev_ph" class="text-xs text-slate-400 absolute <?= $post['thumbnail'] ? 'hidden' : '' ?>">Chưa có ảnh</span>
                    </div>
                </div>

                <!-- Related Products -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 text-lg border-b border-slate-100 pb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-500">sell</span> Gắn Sản phẩm
                    </h3>
                    <p class="text-xs text-slate-500">Các sản phẩm này sẽ hiện ở cuối bài viết để kích thích mua hàng.</p>
                    <div class="h-48 overflow-y-auto border border-slate-200 rounded-lg p-3 bg-slate-50 space-y-2">
                        <?php foreach ($products as $p): ?>
                        <label class="flex items-center gap-2 p-2 hover:bg-white rounded cursor-pointer border border-transparent hover:border-slate-200 transition-colors">
                            <input type="checkbox" name="products[]" value="<?= $p['id'] ?>" <?= in_array($p['id'], $selectedProducts) ? 'checked' : '' ?> class="rounded text-red-600 focus:ring-red-500">
                            <span class="text-sm font-medium text-slate-700"><?= e($p['name']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>

<!-- Tích hợp CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
<script>
    // Custom Upload Adapter Plugin
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file
                .then(file => new Promise((resolve, reject) => {
                    const data = new FormData();
                    data.append('upload', file);
                    fetch('api_upload_news.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.error) {
                            reject(result.error.message);
                        } else {
                            resolve({ default: result.url });
                        }
                    })
                    .catch(error => {
                        reject('Upload failed');
                    });
                }));
        }
        abort() {}
    }
    
    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ClassicEditor
        .create(document.querySelector('#editor'), {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'imageUpload', 'blockQuote', 'insertTable', 'mediaEmbed', 'undo', 'redo'
                ]
            },
            language: 'vi'
        })
        .catch(error => {
            console.error(error);
        });

    // Thumbnail Preview logic
    const imgUrl = document.getElementById('thumbnail_url');
    const imgFile = document.getElementById('thumbnail_file');
    const prevThumb = document.getElementById('prev_thumb');
    const prevPh = document.getElementById('prev_ph');

    function updatePreview(src) {
        if(src) {
            prevThumb.src = src;
            prevThumb.style.display = 'block';
            prevPh.classList.add('hidden');
        } else {
            prevThumb.src = '';
            prevThumb.style.display = 'none';
            prevPh.classList.remove('hidden');
        }
    }

    imgUrl.addEventListener('input', function() { updatePreview(this.value); });
    imgFile.addEventListener('change', function(e) {
        if(this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { updatePreview(e.target.result); }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Auto generate slug
    document.getElementById('title').addEventListener('input', function() {
        <?php if(!$id): ?>
        let slug = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        slug = slug.replace(/đ/g, 'd').replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
        
        // Auto fill meta title if empty
        let metaTitle = document.querySelector('input[name="meta_title"]');
        if(!metaTitle.value) metaTitle.value = this.value;
        <?php endif; ?>
    });
</script>
<style>
/* Tinh chỉnh CKEditor */
.ck-editor__editable_inline {
    min-height: 400px;
    padding: 20px !important;
}
.ck-content img {
    border-radius: 8px;
    margin: 10px 0;
}
</style>
</body>
</html>
