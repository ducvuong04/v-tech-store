<?php
// ============================================================
// admin/user_form.php - Thêm thành viên mới
// ============================================================
$pageTitle = 'Thêm thành viên';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/User.php';
require_once __DIR__ . '/includes/header.php';

if (!isAdmin()) {
    setFlash('error', 'Chỉ Administrator mới có quyền truy cập trang này.');
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim(post('first_name'));
    $lastName = trim(post('last_name'));
    $email = trim(post('email'));
    $phone = trim(post('phone'));
    $password = post('password');
    $gender = post('gender', 'male');
    $role = post('role', 'customer');
    $status = post('status', 'active');

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $errors[] = 'Vui lòng nhập đầy đủ Tên, Email và Mật khẩu.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if (empty($errors)) {
        // Sử dụng logic đăng ký
        $registerData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'gender' => $gender
        ];

        $result = User::register($registerData);
        if ($result['success']) {
            $newUserId = $result['user_id'];
            // Cập nhật role & status
            if ($role !== 'customer') {
                User::updateRole($newUserId, $role);
            }
            if ($status !== 'active') {
                User::updateStatus($newUserId, $status);
            }

            setFlash('success', 'Đã thêm thành viên mới thành công!');
            redirect('users.php');
        } else {
            $errors[] = $result['message'];
        }
    }
}
?>

<div class="flex items-center gap-4 mb-6">
    <a href="users.php" class="text-slate-400 hover:text-slate-600 transition"><span class="material-symbols-outlined text-3xl">arrow_back</span></a>
    <h2 class="text-2xl font-black text-slate-800">Thêm thành viên mới</h2>
</div>

<?php if (!empty($errors)): ?>
<div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">
    <?php foreach ($errors as $err) echo "<div>• " . e($err) . "</div>"; ?>
</div>
<?php endif; ?>

<div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 max-w-4xl">
    <form method="POST" class="space-y-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Thông tin cá nhân</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Họ (Last Name) *</label>
                <input name="last_name" required type="text" value="<?= e(post('last_name')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" placeholder="Nguyễn Văn">
            </div>
            
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Tên (First Name) *</label>
                <input name="first_name" required type="text" value="<?= e(post('first_name')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition" placeholder="A">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Giới tính</label>
                <select name="gender" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition cursor-pointer">
                    <option value="male" <?= post('gender') === 'male' ? 'selected' : '' ?>>Nam</option>
                    <option value="female" <?= post('gender') === 'female' ? 'selected' : '' ?>>Nữ</option>
                    <option value="other" <?= post('gender') === 'other' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>
        </div>

        <h3 class="text-lg font-bold text-slate-800 mb-4 pt-6 pb-2 border-b border-slate-100">Tài khoản & Liên hệ</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Email (Tài khoản đăng nhập) *</label>
                <input name="email" required type="email" value="<?= e(post('email')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition" placeholder="email@example.com">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Số điện thoại</label>
                <input name="phone" type="tel" value="<?= e(post('phone')) ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition" placeholder="09xxxx">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Mật khẩu khởi tạo *</label>
                <input name="password" required type="password" minlength="6" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition" placeholder="Nhập ít nhất 6 ký tự">
            </div>
        </div>

        <h3 class="text-lg font-bold text-slate-800 mb-4 pt-6 pb-2 border-b border-slate-100">Cấu hình Hệ thống</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Vai trò phân quyền</label>
                <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition cursor-pointer">
                    <option value="customer" <?= post('role') === 'customer' ? 'selected' : '' ?>>👤 Customer (Khách hàng)</option>
                    <option value="staff" <?= post('role') === 'staff' ? 'selected' : '' ?>>🛠️ Staff (Nhân viên)</option>
                    <option value="admin" <?= post('role') === 'admin' ? 'selected' : '' ?>>👑 Admin (Quản trị viên)</option>
                </select>
                <p class="text-xs text-slate-400 mt-1">Cẩn trọng khi cấp quyền Admin.</p>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-bold uppercase text-slate-500 tracking-wider">Trạng thái tài khoản</label>
                <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none transition cursor-pointer">
                    <option value="active" <?= post('status') === 'active' ? 'selected' : '' ?>>🟢 Đang hoạt động</option>
                    <option value="inactive" <?= post('status') === 'inactive' ? 'selected' : '' ?>>⚪ Tạm khóa (Inactive)</option>
                    <option value="banned" <?= post('status') === 'banned' ? 'selected' : '' ?>>🔴 Cấm (Banned)</option>
                </select>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 flex justify-end gap-3">
            <a href="users.php" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hủy</a>
            <button type="submit" class="bg-red-600 text-white px-8 py-2.5 rounded-xl font-bold hover:bg-red-700 transition shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">person_add</span> Tạo tài khoản
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
