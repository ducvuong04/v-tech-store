<?php
// admin/user_permissions.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/User.php';

// Chỉ Admin gốc hoặc những người có quyền 'users' mới được vào
$pageTitle = 'Cấu hình quyền';
require_once __DIR__ . '/includes/header.php';

$id = (int)get('id');
$user = DB::queryOne('SELECT * FROM users WHERE id = ?', [$id]);

if (!$user) {
    setFlash('error', 'Không tìm thấy người dùng!');
    redirect('users.php');
}

if ($user['role'] === 'customer') {
    setFlash('error', 'Khách hàng không thể được phân quyền quản trị. Vui lòng cấp quyền Staff trước.');
    redirect('users.php');
}

$modules = [
    'products' => ['name' => 'Sản phẩm & Kho hàng', 'icon' => 'inventory_2', 'desc' => 'Quản lý Sản phẩm, Danh mục và Nhập/Xuất kho hàng.'],
    'orders' => ['name' => 'Đơn hàng & Hóa đơn', 'icon' => 'shopping_cart', 'desc' => 'Quản lý, xử lý đơn hàng và in hóa đơn.'],
    'marketing' => ['name' => 'Marketing & Khuyến mãi', 'icon' => 'campaign', 'desc' => 'Quản lý Flash Sale, tạo Voucher và mã giảm giá.'],
    'posts' => ['name' => 'Nội dung Bài viết', 'icon' => 'article', 'desc' => 'Quản lý Tin tức, Bài viết và Danh mục tin.'],
    'interface' => ['name' => 'Giao diện & Chân trang', 'icon' => 'web', 'desc' => 'Quản lý Slide Banner và cấu hình chân trang.'],
    'users' => ['name' => 'Phân quyền & User', 'icon' => 'group', 'desc' => 'Quản lý thành viên, thay đổi vai trò và phân quyền (Nguy hiểm).'],
    'interactions' => ['name' => 'Tương tác & Live Chat', 'icon' => 'forum', 'desc' => 'Quản lý Đánh giá, Hỏi đáp và Live Chat trực tuyến.']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($user['role'] === 'admin') {
        setFlash('error', 'Không thể thay đổi cấu hình quyền của Quản trị viên (Admin luôn có toàn quyền).');
    } else {
        $perms = $_POST['permissions'] ?? [];
        
        DB::beginTransaction();
        try {
            // Xóa quyền cũ
            DB::execute("DELETE FROM user_permissions WHERE user_id = ?", [$id]);
            // Thêm quyền mới
            foreach ($perms as $module) {
                if (isset($modules[$module])) {
                    DB::execute("INSERT INTO user_permissions (user_id, module) VALUES (?, ?)", [$id, $module]);
                }
            }
            DB::commit();
            logActivity('Cập nhật quyền truy cập', ['target_user_id' => $id, 'permissions' => $perms]);
            setFlash('success', 'Đã cập nhật cấu hình quyền thành công! (Tài khoản này cần đăng nhập lại để cập nhật quyền).');
            redirect("user_permissions.php?id=$id");
        } catch (Exception $e) {
            DB::rollBack();
            setFlash('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}

// Lấy danh sách quyền hiện tại
$currentPerms = [];
$rows = DB::query("SELECT module FROM user_permissions WHERE user_id = ?", [$id]);
foreach ($rows as $r) {
    $currentPerms[] = $r['module'];
}
?>

<div class="flex items-center gap-4 mb-6">
    <a href="users.php" class="text-slate-400 hover:text-slate-600 transition"><span class="material-symbols-outlined text-3xl">arrow_back</span></a>
    <div>
        <h2 class="text-2xl font-black text-slate-800">Cấu hình Quyền (RBAC)</h2>
        <p class="text-sm text-slate-500">Tài khoản: <span class="font-bold text-slate-700"><?= e($user['email']) ?></span></p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-4xl">
    <div class="p-6 border-b border-slate-100 flex items-center gap-4 bg-slate-50">
        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-200 to-indigo-300 text-indigo-700 flex items-center justify-center font-black text-xl shadow-inner overflow-hidden">
            <?php if (!empty($user['avatar'])): ?>
                <img src="<?= SITE_URL . '/' . e($user['avatar']) ?>" class="w-full h-full object-cover" alt="Avatar" />
            <?php else: ?>
                <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
            <?php endif; ?>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-lg"><?= e($user['first_name'] . ' ' . $user['last_name']) ?></h3>
            <div class="flex items-center gap-2 mt-1">
                <span class="text-xs text-slate-500"><?= e($user['email']) ?></span>
                <span class="text-slate-300">•</span>
                <?php if ($user['role'] === 'admin'): ?>
                    <span class="bg-amber-100 text-amber-700 text-[10px] uppercase px-2 py-0.5 rounded font-black tracking-wider">👑 Admin (Gốc)</span>
                <?php else: ?>
                    <span class="bg-indigo-100 text-indigo-700 text-[10px] uppercase px-2 py-0.5 rounded font-black tracking-wider">🛠️ Staff (Nhân viên)</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <form method="POST" class="p-6">
        <?php if ($user['role'] === 'admin'): ?>
            <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded text-amber-800 mb-6 font-medium text-sm">
                Tài khoản này là Quản trị viên (Admin). Admin tự động có toàn quyền truy cập tất cả các chức năng hệ thống nên không thể cấu hình quyền riêng rẽ.
            </div>
        <?php else: ?>
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded text-blue-800 mb-6 text-sm">
                <p class="font-bold mb-1">Hướng dẫn phân quyền:</p>
                <p>Tích chọn vào các khối (module) chức năng mà bạn muốn cho phép nhân viên này truy cập. Các chức năng không được tích sẽ tự động bị ẩn đi đối với nhân viên này.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <?php foreach ($modules as $modKey => $modInfo): ?>
                    <label class="flex items-start gap-3 p-4 rounded-xl border-2 cursor-pointer transition-all duration-200
                        <?= in_array($modKey, $currentPerms) ? 'border-red-500 bg-red-50/30 shadow-sm' : 'border-slate-200 bg-slate-50 hover:bg-slate-100 hover:border-slate-300' ?>">
                        
                        <div class="mt-1">
                            <input type="checkbox" name="permissions[]" value="<?= $modKey ?>" 
                                   <?= in_array($modKey, $currentPerms) ? 'checked' : '' ?>
                                   class="w-5 h-5 text-red-600 rounded border-slate-300 focus:ring-red-500 cursor-pointer transition">
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-1.5 font-bold text-slate-800 mb-1">
                                <span class="material-symbols-outlined text-[20px] <?= in_array($modKey, $currentPerms) ? 'text-red-500' : 'text-slate-400' ?>"><?= $modInfo['icon'] ?></span>
                                <?= $modInfo['name'] ?>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed"><?= $modInfo['desc'] ?></p>
                        </div>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="users.php" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hủy thay đổi</a>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-sm transition flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span> Lưu Cấu Hình Quyền
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
// Thêm hiệu ứng highlight box khi tích checkbox
document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const label = this.closest('label');
        const icon = label.querySelector('.material-symbols-outlined');
        
        if (this.checked) {
            label.classList.remove('border-slate-200', 'bg-slate-50', 'hover:bg-slate-100', 'hover:border-slate-300');
            label.classList.add('border-red-500', 'bg-red-50/30', 'shadow-sm');
            icon.classList.remove('text-slate-400');
            icon.classList.add('text-red-500');
        } else {
            label.classList.remove('border-red-500', 'bg-red-50/30', 'shadow-sm');
            label.classList.add('border-slate-200', 'bg-slate-50', 'hover:bg-slate-100', 'hover:border-slate-300');
            icon.classList.remove('text-red-500');
            icon.classList.add('text-slate-400');
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
