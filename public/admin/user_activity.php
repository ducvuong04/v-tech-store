<?php
// admin/user_activity.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/User.php';

$pageTitle = 'Nhật ký hoạt động';
require_once __DIR__ . '/includes/header.php';

// Only Admin or Staff with 'users' permission can view other people's logs.
// A staff member could potentially view their own logs if we want, but let's restrict to users module for now.
requirePermission('users');

$id = (int)get('id');
$user = DB::queryOne('SELECT * FROM users WHERE id = ?', [$id]);

if (!$user) {
    setFlash('error', 'Không tìm thấy người dùng!');
    redirect('users.php');
}

$page = (int)get('page', 1);
$perPage = 20;

// Get total logs
$totalLogs = DB::queryOne("SELECT COUNT(*) as t FROM activity_logs WHERE user_id = ?", [$id])['t'];
$pager = paginate((int)$totalLogs, $page, $perPage);

// Get logs
$logs = DB::query("SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT {$pager['perPage']} OFFSET {$pager['offset']}", [$id]);

?>

<div class="flex items-center gap-4 mb-6">
    <a href="users.php" class="text-slate-400 hover:text-slate-600 transition"><span class="material-symbols-outlined text-3xl">arrow_back</span></a>
    <div>
        <h2 class="text-2xl font-black text-slate-800">Nhật ký hoạt động</h2>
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
                <span class="text-xs text-slate-500">
                    Vai trò: <span class="font-bold uppercase"><?= e($user['role']) ?></span>
                </span>
            </div>
        </div>
    </div>

    <div class="p-6">
        <?php if (empty($logs)): ?>
            <div class="text-center py-10 text-slate-400">
                <span class="material-symbols-outlined text-5xl mb-2 text-slate-300">history_toggle_off</span>
                <p>Chưa có lịch sử hoạt động nào.</p>
            </div>
        <?php else: ?>
            <div class="relative border-l-2 border-slate-200 ml-3 md:ml-6 space-y-8 pb-4">
                <?php foreach ($logs as $log): ?>
                    <div class="relative pl-6 md:pl-8 group">
                        <!-- Timeline Dot -->
                        <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-white border-2 border-primary group-hover:bg-primary transition-colors"></div>
                        
                        <!-- Content -->
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 shadow-sm group-hover:shadow-md transition">
                            <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-2 mb-2">
                                <h4 class="font-bold text-slate-800 text-base"><?= e($log['action']) ?></h4>
                                <div class="flex items-center gap-2 text-xs text-slate-400 shrink-0">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    <span><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></span>
                                </div>
                            </div>
                            
                            <?php if (!empty($log['details'])): ?>
                                <div class="text-sm text-slate-600 bg-white p-3 rounded border border-slate-100 mt-2 font-mono text-xs overflow-x-auto">
                                    <?php
                                        $decoded = json_decode($log['details'], true);
                                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                            echo '<ul class="list-disc pl-4">';
                                            foreach($decoded as $k => $v) {
                                                echo "<li><strong>" . e($k) . ":</strong> " . e(is_array($v) ? json_encode($v) : $v) . "</li>";
                                            }
                                            echo '</ul>';
                                        } else {
                                            echo nl2br(e($log['details']));
                                        }
                                    ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($log['ip_address'])): ?>
                                <div class="mt-2 flex items-center gap-1 text-[10px] text-slate-400 uppercase font-bold tracking-wider">
                                    <span class="material-symbols-outlined text-[12px]">public</span>
                                    IP: <?= e($log['ip_address']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($pager['total'] > $perPage): ?>
                <div class="flex justify-center mt-8 gap-2">
                    <?php for($i = 1; $i <= ceil($pager['total']/$perPage); $i++): ?>
                        <a href="?id=<?= $id ?>&page=<?= $i ?>" class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-sm <?= $page == $i ? 'bg-primary text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
