<?php
// admin/users.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/User.php';

if (!isAdmin()) {
    setFlash('error', 'Chỉ Administrator mới có quyền quản lý thành viên.');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action') ?: 'update_role';
    $id = (int)post('id');
    
    // Ngăn admin tự hủy quyền hoặc khóa chính mình (ID 1 hoặc session user_id)
    if ($id === 1 || $id === $_SESSION['user_id']) {
        setFlash('error', 'Không thể tự thao tác trên Administrator gốc hoặc chính bạn!');
    } else {
        if ($action === 'delete') {
            $userEmail = DB::queryOne('SELECT email FROM users WHERE id = ?', [$id])['email'] ?? "ID $id";
            if (User::delete($id)) {
                logActivity('Xóa tài khoản', ['user_id' => $id, 'email' => $userEmail]);
                setFlash('success', 'Đã xóa tài khoản thành công!');
            } else {
                setFlash('error', 'Không thể xóa vì người dùng này đã có dữ liệu (đơn hàng, đánh giá...). Hãy thử khóa (Ban) tài khoản thay vì xóa.');
            }
        } elseif ($action === 'update_status') {
            $status = post('status'); // active, inactive, banned
            if (in_array($status, ['active', 'inactive', 'banned'])) {
                User::updateStatus($id, $status);
                logActivity('Cập nhật trạng thái tài khoản', ['user_id' => $id, 'new_status' => $status]);
                setFlash('success', 'Đã cập nhật trạng thái tài khoản!');
            }
        } else {
            $role = post('role'); // admin / staff / customer
            User::updateRole($id, $role);
            logActivity('Thay đổi vai trò', ['user_id' => $id, 'new_role' => $role]);
            setFlash('success', 'Đã phân quyền thành công!');
        }
    }
    redirect('users.php');
}

$q = get('q');
$roleFilter = get('role_filter');
$page = max(1, (int)get('page', 1));
$result = User::getAllAdmin($page, $q, $roleFilter);

$pageTitle = 'Quản lý Thành viên | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-black text-slate-800">Quản lý Thành viên</h2>
    <a href="user_form.php" class="bg-red-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-red-700 transition flex items-center gap-2 shadow-sm">
        <span class="material-symbols-outlined text-sm">person_add</span> Thêm thành viên
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
    <form method="GET" class="flex flex-wrap gap-4 items-center">
        <div class="flex-1 min-w-[250px]">
            <input type="text" name="q" placeholder="Tìm email hoặc tên..." value="<?= e($q) ?>"
                   class="w-full border border-slate-200 rounded-lg text-sm px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"/>
        </div>
        <div class="w-48">
            <select name="role_filter" class="w-full border border-slate-200 rounded-lg text-sm px-4 py-2.5 focus:ring-2 focus:ring-red-500 outline-none cursor-pointer">
                <option value="">Tất cả vai trò</option>
                <option value="customer" <?= $roleFilter === 'customer' ? 'selected' : '' ?>>👤 Customer</option>
                <option value="staff" <?= $roleFilter === 'staff' ? 'selected' : '' ?>>🛠️ Staff</option>
                <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>👑 Admin</option>
            </select>
        </div>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-slate-700 transition">Lọc & Tìm</button>
        <?php if ($q || $roleFilter): ?>
            <a href="users.php" class="text-slate-500 text-sm font-medium hover:text-red-500">Xóa lọc</a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">ID</th>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Người dùng</th>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs">Liên hệ</th>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Vai trò</th>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-center">Trạng thái</th>
                    <th class="px-6 py-4 font-bold uppercase tracking-wider text-xs text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if(empty($result['users'])): ?>
                <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">Không tìm thấy người dùng nào.</td></tr>
                <?php else: foreach($result['users'] as $u): 
                    $isCurrentUser = ($u['id'] === $_SESSION['user_id']);
                    $status = $u['status'] ?? 'active';
                ?>
                <tr class="<?= $isCurrentUser ? 'bg-red-50/30' : 'hover:bg-slate-50 transition-colors' ?>">
                    <td class="px-6 py-4 text-slate-500 font-medium">#<?= $u['id'] ?></td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 text-slate-600 flex items-center justify-center font-black text-sm shadow-inner overflow-hidden">
                                <?php if (!empty($u['avatar'])): ?>
                                    <img src="<?= SITE_URL . '/' . e($u['avatar']) ?>" class="w-full h-full object-cover" alt="Avatar" />
                                <?php else: ?>
                                    <?= strtoupper(substr($u['first_name'], 0, 1)) ?>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="font-bold text-slate-800 text-base flex items-center gap-2">
                                    <?= e($u['first_name'] . ' ' . $u['last_name']) ?>
                                    <?php if ($isCurrentUser): ?>
                                        <span class="bg-red-100 text-red-600 text-[10px] uppercase px-2 py-0.5 rounded font-black tracking-wider">Bạn</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-slate-400 mt-0.5">Tham gia: <?= date('d/m/Y', strtotime($u['created_at'])) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="material-symbols-outlined text-[16px] text-slate-400">mail</span>
                            <span><?= e($u['email']) ?></span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-800 font-bold">
                            <span class="material-symbols-outlined text-[16px] text-slate-400">call</span>
                            <span><?= e($u['phone']) ?: '<em class="text-slate-400 font-normal text-xs">Chưa cập nhật</em>' ?></span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if ($isCurrentUser || $u['id'] === 1): ?>
                            <div class="inline-flex items-center gap-1.5 border border-amber-200 bg-amber-50 text-amber-700 rounded-full text-xs font-bold py-1.5 px-3">
                                👑 Admin (Gốc)
                            </div>
                        <?php else: ?>
                            <form method="POST" class="inline-block relative group" onsubmit="return confirm('Xác nhận phân quyền cho người này?')">
                                <input type="hidden" name="action" value="update_role"/>
                                <input type="hidden" name="id" value="<?= $u['id'] ?>"/>
                                <select name="role" onchange="this.form.submit()"
                                        class="border-slate-200 rounded-full text-xs font-bold py-1.5 px-3 cursor-pointer outline-none transition-colors shadow-sm
                                               <?= $u['role']==='admin' ? 'bg-amber-100 text-amber-700 border-amber-200' : ($u['role']==='staff' ? 'bg-indigo-100 text-indigo-700 border-indigo-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100') ?>">
                                    <option value="customer" <?= $u['role']==='customer'?'selected':'' ?>>👤 Customer</option>
                                    <option value="staff" <?= $u['role']==='staff'?'selected':'' ?>>🛠️ Staff</option>
                                    <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>👑 Admin</option>
                                </select>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <?php if ($isCurrentUser || $u['id'] === 1): ?>
                            <div class="inline-flex items-center gap-1.5 text-green-600 font-bold text-xs bg-green-50 px-2 py-1 rounded-lg">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Đang hoạt động
                            </div>
                        <?php else: ?>
                            <form method="POST" class="inline-block relative group" onsubmit="return confirm('Xác nhận thay đổi trạng thái tài khoản này?')">
                                <input type="hidden" name="action" value="update_status"/>
                                <input type="hidden" name="id" value="<?= $u['id'] ?>"/>
                                <?php 
                                    $statusClass = 'bg-green-100 text-green-700 border-green-200';
                                    $dotClass = 'bg-green-500';
                                    if ($status === 'inactive') { $statusClass = 'bg-slate-100 text-slate-600 border-slate-200'; $dotClass = 'bg-slate-400'; }
                                    if ($status === 'banned') { $statusClass = 'bg-red-100 text-red-700 border-red-200'; $dotClass = 'bg-red-500'; }
                                ?>
                                <select name="status" onchange="this.form.submit()"
                                        class="border-slate-200 rounded-full text-xs font-bold py-1.5 px-3 pl-6 cursor-pointer outline-none transition-colors shadow-sm appearance-none relative <?= $statusClass ?>"
                                        style="background-image: none;">
                                    <option value="active" <?= $status==='active'?'selected':'' ?>>Đang HĐ</option>
                                    <option value="inactive" <?= $status==='inactive'?'selected':'' ?>>Tạm khóa</option>
                                    <option value="banned" <?= $status==='banned'?'selected':'' ?>>Cấm</option>
                                </select>
                                <span class="w-2 h-2 rounded-full absolute left-2 top-1/2 -translate-y-1/2 pointer-events-none <?= $dotClass ?>"></span>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <?php if (!$isCurrentUser && $u['id'] !== 1): ?>
                            <!-- Cấu hình quyền (RBAC) -->
                            <a href="user_permissions.php?id=<?= $u['id'] ?>" class="text-indigo-400 hover:text-indigo-600 p-2 inline-block transition" title="Cấu hình quyền">
                                <span class="material-symbols-outlined text-xl">admin_panel_settings</span>
                            </a>
                            <!-- Lịch sử hoạt động -->
                            <a href="user_activity.php?id=<?= $u['id'] ?>" class="text-slate-400 hover:text-blue-500 p-2 inline-block transition" title="Lịch sử hoạt động">
                                <span class="material-symbols-outlined text-xl">history</span>
                            </a>
                            <!-- Nút xóa gọi modal -->
                            <button type="button" onclick="openDeleteModal(<?= $u['id'] ?>, '<?= e($u['email']) ?>')" class="text-slate-400 hover:text-red-500 p-2 transition" title="Xóa tài khoản">
                                <span class="material-symbols-outlined text-xl">delete</span>
                            </button>
                        <?php else: ?>
                            <span class="text-slate-300 text-xs font-medium">Không khả dụng</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($result['pager']['totalPages'] > 1): ?>
    <div class="px-6 py-4 border-t border-slate-200 flex items-center justify-between">
        <div class="text-sm text-slate-500">
            Hiển thị trang <span class="font-bold text-slate-700"><?= $result['pager']['page'] ?></span> trên <span class="font-bold text-slate-700"><?= $result['pager']['totalPages'] ?></span>
        </div>
        <div class="flex justify-center gap-1">
            <?php for ($i=1; $i<=$result['pager']['totalPages']; $i++): ?>
            <a href="?page=<?= $i ?>&q=<?= e($q) ?>&role_filter=<?= e($roleFilter) ?>" class="w-8 h-8 flex items-center justify-center rounded-lg border <?= $i===$result['pager']['page']?'bg-slate-800 text-white border-slate-800 shadow-md':'border-slate-200 text-slate-500 hover:bg-slate-100' ?> text-sm font-bold transition-all">
                <?= $i ?>
            </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Xác nhận Xóa -->
<div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeDeleteModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-sm w-full mx-4 transform scale-95 transition-transform duration-300 flex flex-col items-center text-center">
        <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
            <span class="material-symbols-outlined text-3xl">warning</span>
        </div>
        <h3 class="text-xl font-black text-slate-800 mb-2">Xác nhận xóa!</h3>
        <p class="text-slate-500 text-sm mb-6">Bạn có chắc chắn muốn xóa tài khoản <strong id="deleteUserEmail" class="text-slate-700"></strong>? Hành động này không thể hoàn tác và mọi dữ liệu liên quan có thể bị mất.</p>
        
        <form method="POST" action="users.php" class="w-full flex gap-3">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="deleteUserId" value="">
            <button type="button" onclick="closeDeleteModal()" class="flex-1 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hủy</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl font-bold text-white bg-red-600 hover:bg-red-700 shadow-sm transition">Xóa vĩnh viễn</button>
        </form>
    </div>
</div>

<script>
function openDeleteModal(id, email) {
    document.getElementById('deleteUserId').value = id;
    document.getElementById('deleteUserEmail').innerText = email;
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('hidden');
    // trigger reflow
    void modal.offsetWidth;
    modal.classList.remove('opacity-0');
    modal.querySelector('.relative').classList.remove('scale-95');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('opacity-0');
    modal.querySelector('.relative').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
