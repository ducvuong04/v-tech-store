<?php
// public/admin/interactions.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';
requireLogin('admin/index.php');
requirePermission('interactions');

$pageTitle = 'Quản lý Tương tác Khách hàng';
$tab = get('tab', 'reviews'); // reviews or qa
$filter = get('filter', 'all'); // all, pending, answered, rejected

// Handle Actions (Approve, Reject, Reply, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $type   = post('type');
    $id     = (int)post('id');
    
    if ($type === 'review') {
        if ($action === 'approve') {
            DB::execute("UPDATE reviews SET status = 'approved' WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã duyệt đánh giá thành công.');
        } elseif ($action === 'reject') {
            DB::execute("UPDATE reviews SET status = 'rejected' WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã ẩn đánh giá.');
        } elseif ($action === 'delete') {
            DB::execute("DELETE FROM reviews WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã xóa đánh giá vĩnh viễn.');
        } elseif ($action === 'reply') {
            $reply = trim(post('reply'));
            DB::execute("UPDATE reviews SET reply = ?, status = 'approved' WHERE id = ?", [$reply, $id]);
            setFlash('toast_success', 'Đã lưu phản hồi và duyệt hiển thị.');
        }
        
        if ($action !== 'delete') {
            $rev = DB::queryOne("SELECT product_id FROM reviews WHERE id = ?", [$id]);
            if ($rev) {
                require_once __DIR__ . '/../../app/Models/Product.php';
                \App\Models\Product::updateRating($rev['product_id']);
            }
        }
    } elseif ($type === 'qa') {
        if ($action === 'approve') {
            DB::execute("UPDATE product_questions SET status = 'answered' WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã duyệt câu hỏi.');
        } elseif ($action === 'reject') {
            DB::execute("UPDATE product_questions SET status = 'rejected' WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã ẩn câu hỏi.');
        } elseif ($action === 'delete') {
            DB::execute("DELETE FROM product_questions WHERE id = ?", [$id]);
            setFlash('toast_success', 'Đã xóa câu hỏi vĩnh viễn.');
        } elseif ($action === 'reply') {
            $reply = trim(post('reply'));
            $author = currentUser()['name'];
            DB::execute("UPDATE product_questions SET answer = ?, answered_by = ?, status = 'answered', answered_at = NOW() WHERE id = ?", [$reply, $author, $id]);
            setFlash('toast_success', 'Đã trả lời câu hỏi và tự động duyệt.');
        }
    }
    
    redirect('interactions.php?tab=' . $tab . '&filter=' . $filter);
}

// Xây dựng điều kiện lọc
$whereReview = "1=1";
$whereQA = "1=1";
if ($filter === 'pending') {
    $whereReview .= " AND r.status = 'pending'";
    $whereQA .= " AND q.status = 'pending'";
} elseif ($filter === 'answered') {
    $whereReview .= " AND r.status = 'approved'";
    $whereQA .= " AND q.status = 'answered'";
} elseif ($filter === 'rejected') {
    $whereReview .= " AND r.status = 'rejected'";
    $whereQA .= " AND q.status = 'rejected'";
}

// Fetch Reviews (có check xem đã mua chưa)
$reviewsQuery = "
    SELECT r.*, p.name as product_name, p.thumbnail, u.first_name, u.last_name,
    (SELECT COUNT(*) FROM orders o JOIN order_items oi ON o.id = oi.order_id 
     WHERE o.user_id = r.user_id AND oi.product_id = r.product_id AND o.status = 'completed') as has_purchased
    FROM reviews r 
    JOIN products p ON r.product_id = p.id 
    LEFT JOIN users u ON r.user_id = u.id
    WHERE $whereReview
    ORDER BY r.created_at DESC
";
$reviews = DB::query($reviewsQuery);

// Fetch Q&A (có check xem đã mua chưa)
$qaQuery = "
    SELECT q.*, p.name as product_name, p.thumbnail, u.first_name, u.last_name,
    (SELECT COUNT(*) FROM orders o JOIN order_items oi ON o.id = oi.order_id 
     WHERE o.user_id = q.user_id AND oi.product_id = q.product_id AND o.status = 'completed') as has_purchased
    FROM product_questions q 
    JOIN products p ON q.product_id = p.id 
    LEFT JOIN users u ON q.user_id = u.id
    WHERE $whereQA
    ORDER BY q.created_at DESC
";
$questions = DB::query($qaQuery);

// Đếm tổng số lượng cho các tab
$countReviewsPending = DB::queryOne("SELECT COUNT(*) as total FROM reviews WHERE status = 'pending'")['total'];
$countQAPending = DB::queryOne("SELECT COUNT(*) as total FROM product_questions WHERE status = 'pending'")['total'];

require_once __DIR__ . '/includes/header.php';
?>

<!-- Add Toast CSS -->
<style>
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
    .toast-enter { animation: slideInRight 0.3s ease-out forwards; }
    .toast-leave { animation: fadeOut 0.3s ease-in forwards; }
</style>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-20 right-6 z-[100] flex flex-col gap-2"></div>

<?php if ($toast = getFlash('toast_success')): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        showToast('<?= e($toast) ?>', 'success');
    });
</script>
<?php endif; ?>

<main class="flex-1 ml-64 p-8 bg-slate-50 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800">Chăm sóc Khách hàng</h1>
                <p class="text-slate-500 mt-2">Quản lý Đánh giá và Hỏi đáp từ trang sản phẩm.</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-slate-200 mb-6 bg-white rounded-t-xl px-2 pt-2 shadow-sm">
            <a href="?tab=reviews&filter=<?= $filter ?>" class="px-6 py-3 font-bold relative <?= $tab==='reviews' ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-slate-800' ?>">
                Đánh giá
                <?php if($countReviewsPending > 0): ?>
                    <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full"><?= $countReviewsPending ?></span>
                <?php endif; ?>
            </a>
            <a href="?tab=qa&filter=<?= $filter ?>" class="px-6 py-3 font-bold relative <?= $tab==='qa' ? 'text-primary border-b-2 border-primary' : 'text-slate-500 hover:text-slate-800' ?>">
                Hỏi đáp
                <?php if($countQAPending > 0): ?>
                    <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full"><?= $countQAPending ?></span>
                <?php endif; ?>
            </a>
        </div>

        <!-- Filters -->
        <div class="flex gap-2 mb-6">
            <a href="?tab=<?= $tab ?>&filter=all" class="px-4 py-1.5 rounded-full text-sm font-medium border <?= $filter==='all' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">Tất cả</a>
            <a href="?tab=<?= $tab ?>&filter=pending" class="px-4 py-1.5 rounded-full text-sm font-medium border <?= $filter==='pending' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">Chờ xử lý</a>
            <a href="?tab=<?= $tab ?>&filter=answered" class="px-4 py-1.5 rounded-full text-sm font-medium border <?= $filter==='answered' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">Đã duyệt/Trả lời</a>
            <a href="?tab=<?= $tab ?>&filter=rejected" class="px-4 py-1.5 rounded-full text-sm font-medium border <?= $filter==='rejected' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' ?>">Đã ẩn</a>
        </div>

        <?php if ($tab === 'reviews'): ?>
        <!-- REVIEWS SECTION -->
        <div class="space-y-4">
            <?php if(empty($reviews)): ?>
                <div class="text-center py-12 text-slate-400 bg-white rounded-xl shadow-sm border border-slate-200">
                    Không tìm thấy đánh giá nào phù hợp.
                </div>
            <?php else: foreach($reviews as $r): 
                $avatarInitial = $r['author_name'] ? mb_substr($r['author_name'], 0, 1, 'UTF-8') : '?';
            ?>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex gap-4 hover:shadow-md transition">
                <img src="<?= e($r['thumbnail']) ?>" class="w-16 h-16 object-contain rounded bg-slate-50 border border-slate-100 shrink-0" />
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-2">
                        <a href="<?= SITE_URL ?>/product.php?id=<?= $r['product_id'] ?>" target="_blank" class="font-bold text-slate-800 text-lg hover:text-primary transition truncate">
                            <?= e($r['product_name']) ?> <span class="material-symbols-outlined text-[14px] align-middle">open_in_new</span>
                        </a>
                        <div class="shrink-0 ml-4">
                            <?php if ($r['status'] == 'pending'): ?>
                                <span class="bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold rounded-full">Chờ duyệt</span>
                            <?php elseif ($r['status'] == 'approved'): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full flex items-center gap-1 inline-flex"><span class="material-symbols-outlined text-[14px]">check_circle</span> Đã duyệt</span>
                            <?php else: ?>
                                <span class="bg-slate-100 text-slate-500 px-3 py-1 text-xs font-bold rounded-full flex items-center gap-1 inline-flex"><span class="material-symbols-outlined text-[14px]">visibility_off</span> Đã ẩn</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
                        <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0"><?= mb_strtoupper($avatarInitial, 'UTF-8') ?></div>
                        <span class="font-bold text-slate-700"><?= e($r['author_name']) ?></span>
                        
                        <?php if($r['has_purchased'] > 0): ?>
                            <span class="text-[10px] bg-green-50 text-green-600 px-2 py-0.5 rounded border border-green-200 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[12px]">verified</span> Đã mua hàng
                            </span>
                        <?php endif; ?>
                        
                        <div class="flex text-amber-400 text-xs ml-auto">
                            <?php for($i=1;$i<=5;$i++) echo $i<=$r['rating'] ? '★' : '☆'; ?>
                        </div>
                        <span>• <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></span>
                    </div>
                    
                    <p class="text-slate-600 bg-slate-50 p-4 rounded-lg border border-slate-100 text-sm italic mb-4">"<?= nl2br(e($r['comment'])) ?>"</p>
                    
                    <?php if ($r['reply']): ?>
                    <div class="mb-4 p-3 bg-blue-50 border border-blue-100 rounded-lg rounded-tl-none ml-4 relative">
                        <div class="absolute -left-2 top-0 w-4 h-4 bg-blue-50 border-l border-t border-blue-100 rotate-[-45deg] origin-top-right"></div>
                        <span class="text-xs font-bold text-blue-700 flex items-center gap-1 mb-1">
                            <span class="material-symbols-outlined text-[14px]">admin_panel_settings</span> Quản trị viên V-Tech
                        </span>
                        <p class="text-sm text-slate-700 relative z-10"><?= nl2br(e($r['reply'])) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex flex-wrap gap-2 items-center">
                        <button onclick="toggleReply('r<?= $r['id'] ?>')" class="px-4 py-2 bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">reply</span> Trả lời
                        </button>
                        
                        <?php if ($r['status'] !== 'approved'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="approve">
                            <input type="hidden" name="type" value="review">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="px-4 py-2 bg-green-50 text-green-600 hover:bg-green-100 border border-green-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">check</span> Duyệt hiển thị
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if ($r['status'] !== 'rejected'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="type" value="review">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="px-4 py-2 bg-slate-50 text-slate-500 hover:bg-slate-100 border border-slate-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">visibility_off</span> Ẩn
                            </button>
                        </form>
                        <?php endif; ?>

                        <form method="POST" class="inline ml-auto" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn đánh giá này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="type" value="review">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="px-3 py-2 text-red-500 hover:bg-red-50 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                            </button>
                        </form>
                    </div>
                    
                    <form method="POST" id="reply-form-r<?= $r['id'] ?>" class="hidden mt-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <input type="hidden" name="action" value="reply">
                        <input type="hidden" name="type" value="review">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <div class="mb-2 text-xs font-bold text-slate-600 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">chat</span> Phản hồi tới khách hàng
                        </div>
                        <textarea name="reply" rows="3" class="w-full text-sm border-slate-300 rounded-lg p-3 focus:ring-primary focus:border-primary shadow-inner" placeholder="Nhập câu trả lời chuyên nghiệp..."><?= e($r['reply']) ?></textarea>
                        <div class="mt-3 flex justify-end gap-2">
                            <button type="button" onclick="toggleReply('r<?= $r['id'] ?>')" class="px-4 py-2 bg-white border border-slate-300 text-slate-600 text-xs font-bold rounded-lg hover:bg-slate-50 transition">Hủy</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition shadow-md">Đăng phản hồi & Duyệt</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        
        <?php else: ?>
        <!-- Q&A SECTION -->
        <div class="space-y-4">
            <?php if(empty($questions)): ?>
                <div class="text-center py-12 text-slate-400 bg-white rounded-xl shadow-sm border border-slate-200">
                    Không tìm thấy câu hỏi nào phù hợp.
                </div>
            <?php else: foreach($questions as $q): 
                $avatarInitial = $q['author_name'] ? mb_substr($q['author_name'], 0, 1, 'UTF-8') : '?';
            ?>
            <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex gap-4 hover:shadow-md transition">
                <img src="<?= e($q['thumbnail']) ?>" class="w-16 h-16 object-contain rounded bg-slate-50 border border-slate-100 shrink-0" />
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-2">
                        <a href="<?= SITE_URL ?>/product.php?id=<?= $q['product_id'] ?>" target="_blank" class="font-bold text-slate-800 text-lg hover:text-primary transition truncate">
                            <?= e($q['product_name']) ?> <span class="material-symbols-outlined text-[14px] align-middle">open_in_new</span>
                        </a>
                        <div class="shrink-0 ml-4">
                            <?php if ($q['status'] == 'pending'): ?>
                                <span class="bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold rounded-full">Chờ trả lời</span>
                            <?php elseif ($q['status'] == 'answered'): ?>
                                <span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full flex items-center gap-1 inline-flex"><span class="material-symbols-outlined text-[14px]">check_circle</span> Đã duyệt & Trả lời</span>
                            <?php else: ?>
                                <span class="bg-slate-100 text-slate-500 px-3 py-1 text-xs font-bold rounded-full flex items-center gap-1 inline-flex"><span class="material-symbols-outlined text-[14px]">visibility_off</span> Đã ẩn</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
                        <div class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0"><?= mb_strtoupper($avatarInitial, 'UTF-8') ?></div>
                        <span class="font-bold text-slate-700"><?= e($q['author_name']) ?></span>
                        
                        <?php if($q['has_purchased'] > 0): ?>
                            <span class="text-[10px] bg-green-50 text-green-600 px-2 py-0.5 rounded border border-green-200 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[12px]">verified</span> Khách đã mua hàng
                            </span>
                        <?php endif; ?>
                        
                        <span class="ml-auto">• <?= date('d/m/Y H:i', strtotime($q['created_at'])) ?></span>
                    </div>
                    
                    <p class="text-slate-800 font-medium mb-4 bg-slate-50 p-4 rounded-lg border border-slate-100">
                        <span class="text-primary font-black mr-1">Q:</span> <?= nl2br(e($q['question'])) ?>
                    </p>
                    
                    <?php if ($q['answer']): ?>
                    <div class="mb-4 p-3 bg-blue-50 border border-blue-100 rounded-lg rounded-tl-none ml-4 relative">
                        <div class="absolute -left-2 top-0 w-4 h-4 bg-blue-50 border-l border-t border-blue-100 rotate-[-45deg] origin-top-right"></div>
                        <span class="text-xs font-bold text-blue-700 flex items-center gap-1 mb-1">
                            <span class="material-symbols-outlined text-[14px]">admin_panel_settings</span> Quản trị viên V-Tech (<?= e($q['answered_by']) ?>)
                        </span>
                        <p class="text-sm text-slate-700 relative z-10"><?= nl2br(e($q['answer'])) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex flex-wrap gap-2 items-center">
                        <button onclick="toggleReply('q<?= $q['id'] ?>')" class="px-4 py-2 bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">reply</span> Trả lời
                        </button>
                        
                        <?php if ($q['status'] !== 'answered'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="approve">
                            <input type="hidden" name="type" value="qa">
                            <input type="hidden" name="id" value="<?= $q['id'] ?>">
                            <button type="submit" class="px-4 py-2 bg-green-50 text-green-600 hover:bg-green-100 border border-green-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">check</span> Duyệt hiển thị
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if ($q['status'] !== 'rejected'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="type" value="qa">
                            <input type="hidden" name="id" value="<?= $q['id'] ?>">
                            <button type="submit" class="px-4 py-2 bg-slate-50 text-slate-500 hover:bg-slate-100 border border-slate-200 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">visibility_off</span> Ẩn
                            </button>
                        </form>
                        <?php endif; ?>

                        <form method="POST" class="inline ml-auto" onsubmit="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn câu hỏi này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="type" value="qa">
                            <input type="hidden" name="id" value="<?= $q['id'] ?>">
                            <button type="submit" class="px-3 py-2 text-red-500 hover:bg-red-50 text-xs font-bold rounded-lg transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">delete</span>
                            </button>
                        </form>
                    </div>
                    
                    <form method="POST" id="reply-form-q<?= $q['id'] ?>" class="hidden mt-4 bg-blue-50 p-4 rounded-xl border border-blue-200">
                        <input type="hidden" name="action" value="reply">
                        <input type="hidden" name="type" value="qa">
                        <input type="hidden" name="id" value="<?= $q['id'] ?>">
                        <div class="mb-2 text-xs font-bold text-blue-800 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">chat</span> Trả lời giải đáp thắc mắc
                        </div>
                        <textarea name="reply" rows="4" required class="w-full text-sm border-blue-300 rounded-lg p-3 focus:ring-primary focus:border-primary shadow-inner" placeholder="Nhập nội dung trả lời (Sẽ tự động hiển thị ra ngoài website)..."><?= e($q['answer']) ?></textarea>
                        <div class="mt-3 flex justify-end gap-2">
                            <button type="button" onclick="toggleReply('q<?= $q['id'] ?>')" class="px-4 py-2 bg-white border border-blue-300 text-slate-600 text-xs font-bold rounded-lg hover:bg-slate-50 transition">Hủy</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition shadow-md">Đăng trả lời & Duyệt</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
function toggleReply(id) {
    const form = document.getElementById('reply-form-' + id);
    form.classList.toggle('hidden');
    if (!form.classList.contains('hidden')) {
        form.querySelector('textarea').focus();
    }
}

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-enter bg-white border-l-4 ${type === 'success' ? 'border-green-500' : 'border-red-500'} shadow-lg rounded p-4 flex items-center gap-3 w-72`;
    
    const icon = type === 'success' ? 'check_circle' : 'error';
    const iconColor = type === 'success' ? 'text-green-500' : 'text-red-500';
    
    toast.innerHTML = `
        <span class="material-symbols-outlined ${iconColor}">${icon}</span>
        <div class="flex-1 text-sm font-medium text-slate-700">${message}</div>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.replace('toast-enter', 'toast-leave');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
