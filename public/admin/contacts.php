<?php
// ============================================================
// public/admin/contacts.php — Quản lý phản hồi liên hệ
// ============================================================
$pageTitle = 'Quản lý Liên hệ | Admin';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../../app/Core/db.php';

$statusFilter = isset($_GET['status']) && $_GET['status'] !== '' ? (int)$_GET['status'] : -1;
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;

$where  = $statusFilter >= 0 ? 'WHERE status = ' . $statusFilter : '';
$total  = DB::queryOne("SELECT COUNT(*) as cnt FROM contact_submissions $where")['cnt'] ?? 0;
$rows   = DB::query("SELECT * FROM contact_submissions $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");

$countNew  = DB::queryOne("SELECT COUNT(*) as cnt FROM contact_submissions WHERE status=0")['cnt'] ?? 0;
$countProc = DB::queryOne("SELECT COUNT(*) as cnt FROM contact_submissions WHERE status=1")['cnt'] ?? 0;
$countDone = DB::queryOne("SELECT COUNT(*) as cnt FROM contact_submissions WHERE status=2")['cnt'] ?? 0;

$totalPages = max(1, ceil($total / $perPage));

$statusLabels = [0 => ['Mới', 'bg-red-100 text-red-700'], 1 => ['Đang xử lý', 'bg-amber-100 text-amber-700'], 2 => ['Đã xong', 'bg-green-100 text-green-700']];
?>

<div class="max-w-7xl mx-auto">
  <!-- Stats -->
  <div class="grid grid-cols-3 gap-4 mb-6">
    <?php foreach([
      ['Mới','inbox','text-red-600','bg-red-50 border-red-200',$countNew,0],
      ['Đang xử lý','pending_actions','text-amber-600','bg-amber-50 border-amber-200',$countProc,1],
      ['Đã xong','check_circle','text-green-600','bg-green-50 border-green-200',$countDone,2],
    ] as [$lbl,$icon,$tc,$bg,$cnt,$sv]): ?>
    <a href="contacts.php?status=<?= $sv ?>" class="<?= $bg ?> border rounded-xl p-4 flex items-center gap-4 hover:shadow-md transition-shadow no-underline">
      <div class="w-12 h-12 rounded-xl <?= str_replace(['bg-','border-'],['bg-',''],$bg) ?> flex items-center justify-center">
        <span class="material-symbols-outlined <?= $tc ?> text-2xl"><?= $icon ?></span>
      </div>
      <div>
        <p class="text-sm text-slate-500 font-medium"><?= $lbl ?></p>
        <p class="text-2xl font-black text-slate-800"><?= $cnt ?></p>
      </div>
    </a>
    <?php endforeach; ?>
  </div>

  <!-- Filter + Table card -->
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-3">
      <h2 class="font-bold text-slate-800 text-lg">Danh sách liên hệ</h2>
      <div class="flex gap-2">
        <a href="contacts.php" class="px-4 py-2 rounded-lg text-sm font-bold <?= $statusFilter === -1 ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">Tất cả</a>
        <a href="contacts.php?status=0" class="px-4 py-2 rounded-lg text-sm font-bold <?= $statusFilter === 0 ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">Mới <?= $countNew > 0 ? "($countNew)" : '' ?></a>
        <a href="contacts.php?status=1" class="px-4 py-2 rounded-lg text-sm font-bold <?= $statusFilter === 1 ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">Đang xử lý</a>
        <a href="contacts.php?status=2" class="px-4 py-2 rounded-lg text-sm font-bold <?= $statusFilter === 2 ? 'bg-green-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">Đã xong</a>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
          <tr>
            <th class="px-4 py-3 text-left">Người gửi</th>
            <th class="px-4 py-3 text-left">Liên hệ</th>
            <th class="px-4 py-3 text-left">Chủ đề</th>
            <th class="px-4 py-3 text-left">Nội dung</th>
            <th class="px-4 py-3 text-left">Ngày gửi</th>
            <th class="px-4 py-3 text-left">Trạng thái</th>
            <th class="px-4 py-3 text-center">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (empty($rows)): ?>
          <tr><td colspan="7" class="text-center py-16 text-slate-400">
            <span class="material-symbols-outlined text-4xl block mb-2">inbox</span>Không có liên hệ nào.
          </td></tr>
          <?php else: foreach ($rows as $r):
            [$slabel, $sbadge] = $statusLabels[$r['status']] ?? ['?', 'bg-slate-100 text-slate-600'];
          ?>
          <tr class="hover:bg-slate-50 transition-colors <?= $r['status'] === 0 ? 'font-semibold' : '' ?>">
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-sm flex-shrink-0">
                  <?= strtoupper(mb_substr($r['full_name'], 0, 1)) ?>
                </div>
                <span class="text-slate-800"><?= htmlspecialchars($r['full_name']) ?></span>
              </div>
            </td>
            <td class="px-4 py-3 text-slate-600">
              <?php if ($r['email']): ?><div><?= htmlspecialchars($r['email']) ?></div><?php endif; ?>
              <?php if ($r['phone']): ?><div class="text-slate-500"><?= htmlspecialchars($r['phone']) ?></div><?php endif; ?>
            </td>
            <td class="px-4 py-3"><span class="bg-slate-100 text-slate-600 text-xs font-bold px-2 py-1 rounded-full"><?= htmlspecialchars($r['subject'] ?: 'Khác') ?></span></td>
            <td class="px-4 py-3 text-slate-600 max-w-xs">
              <p class="line-clamp-2 text-xs"><?= htmlspecialchars(mb_substr($r['message'], 0, 100)) ?><?= mb_strlen($r['message']) > 100 ? '…' : '' ?></p>
            </td>
            <td class="px-4 py-3 text-slate-500 text-xs whitespace-nowrap"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
            <td class="px-4 py-3"><span class="<?= $sbadge ?> text-xs font-bold px-2.5 py-1 rounded-full"><?= $slabel ?></span></td>
            <td class="px-4 py-3 text-center">
              <button onclick="openDetail(<?= htmlspecialchars(json_encode($r), ENT_QUOTES) ?>)"
                      class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-800 text-white rounded-lg text-xs font-bold hover:bg-slate-700 transition-colors">
                <span class="material-symbols-outlined text-sm">open_in_new</span> Xem
              </button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
      <p class="text-sm text-slate-500">Tổng <?= $total ?> liên hệ</p>
      <div class="flex gap-2">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="contacts.php?status=<?= $statusFilter ?>&page=<?= $i ?>"
           class="w-8 h-8 flex items-center justify-center rounded-lg text-sm font-bold <?= $i === $page ? 'bg-red-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
          <?= $i ?>
        </a>
        <?php endfor; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- ── Detail Modal ── -->
<div id="contact-modal" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4" style="display:none!important;">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
    <!-- Modal Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
      <h3 class="font-black text-slate-800 text-lg">Chi tiết liên hệ</h3>
      <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 transition-colors text-slate-400 hover:text-slate-700">✕</button>
    </div>
    <!-- Modal Body -->
    <div class="flex-1 overflow-y-auto p-6 space-y-5">
      <!-- Sender info -->
      <div class="grid grid-cols-2 gap-4 text-sm">
        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Họ tên</p><p class="font-semibold text-slate-800" id="m-name"></p></div>
        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Email</p><p class="text-slate-700" id="m-email"></p></div>
        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Điện thoại</p><p class="text-slate-700" id="m-phone"></p></div>
        <div><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Chủ đề</p><p class="text-slate-700" id="m-subject"></p></div>
        <div class="col-span-2"><p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Ngày gửi</p><p class="text-slate-700" id="m-date"></p></div>
      </div>
      <!-- Message -->
      <div>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nội dung</p>
        <div id="m-message" class="bg-slate-50 rounded-xl p-4 text-sm text-slate-700 whitespace-pre-wrap leading-relaxed border border-slate-200"></div>
      </div>
      <!-- Attachment -->
      <div id="m-attachment-wrap" style="display:none">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Ảnh đính kèm</p>
        <a id="m-attachment-link" href="#" target="_blank">
          <img id="m-attachment-img" src="" alt="Ảnh đính kèm" class="max-h-64 rounded-xl border border-slate-200 object-contain bg-slate-50"/>
        </a>
      </div>
      <!-- Previous reply -->
      <div id="m-prev-reply-wrap" style="display:none">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Phản hồi trước</p>
        <div id="m-prev-reply" class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-slate-700 whitespace-pre-wrap"></div>
        <p class="text-xs text-slate-400 mt-1" id="m-replied-by"></p>
      </div>
      <!-- Reply form -->
      <div>
        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Phản hồi của Admin</label>
        <textarea id="m-reply" rows="4" placeholder="Nhập nội dung phản hồi cho khách hàng..."
                  class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 resize-none transition"></textarea>
      </div>
      <!-- Status select -->
      <div class="flex items-center gap-4">
        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Trạng thái:</label>
        <select id="m-status" class="border border-slate-200 rounded-lg px-3 py-2 text-sm font-semibold focus:outline-none focus:border-red-400">
          <option value="0">🔴 Mới</option>
          <option value="1">🟡 Đang xử lý</option>
          <option value="2">🟢 Đã xong</option>
        </select>
      </div>
    </div>
    <!-- Modal Footer -->
    <div class="px-6 py-4 border-t border-slate-100 flex gap-3 flex-shrink-0">
      <button onclick="closeModal()" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-xl font-bold text-sm hover:bg-slate-200 transition-colors">Đóng</button>
      <button onclick="saveReply()" id="m-save-btn" class="flex-1 px-5 py-2.5 bg-red-600 text-white rounded-xl font-bold text-sm hover:bg-red-700 transition-colors flex items-center justify-center gap-2">
        <span class="material-symbols-outlined text-sm">save</span>Lưu phản hồi
      </button>
    </div>
  </div>
</div>

<script>
let currentId = null;

function openDetail(row) {
    currentId = row.id;
    document.getElementById('m-name').textContent    = row.full_name || '—';
    document.getElementById('m-email').textContent   = row.email || '—';
    document.getElementById('m-phone').textContent   = row.phone || '—';
    document.getElementById('m-subject').textContent = row.subject || 'Khác';
    document.getElementById('m-date').textContent    = row.created_at || '—';
    document.getElementById('m-message').textContent = row.message || '';
    document.getElementById('m-status').value        = row.status;
    document.getElementById('m-reply').value         = '';

    // Attachment
    const attachWrap = document.getElementById('m-attachment-wrap');
    if (row.attachment_path) {
        document.getElementById('m-attachment-img').src  = '<?= SITE_URL ?>/' + row.attachment_path;
        document.getElementById('m-attachment-link').href = '<?= SITE_URL ?>/' + row.attachment_path;
        attachWrap.style.display = 'block';
    } else {
        attachWrap.style.display = 'none';
    }

    // Previous reply
    const prevWrap = document.getElementById('m-prev-reply-wrap');
    if (row.admin_reply) {
        document.getElementById('m-prev-reply').textContent  = row.admin_reply;
        document.getElementById('m-replied-by').textContent  = 'Bởi ' + (row.replied_by || 'Admin') + ' lúc ' + (row.replied_at || '');
        prevWrap.style.display = 'block';
    } else {
        prevWrap.style.display = 'none';
    }

    document.getElementById('contact-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('contact-modal').style.display = 'none';
    document.body.style.overflow = '';
}

async function saveReply() {
    const btn    = document.getElementById('m-save-btn');
    const reply  = document.getElementById('m-reply').value.trim();
    const status = document.getElementById('m-status').value;

    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined text-sm" style="animation:spin .8s linear infinite">progress_activity</span> Đang lưu...';

    const fd = new FormData();
    fd.append('id', currentId);
    fd.append('status', status);
    fd.append('reply', reply);

    try {
        const res  = await fetch('<?= SITE_URL ?>/api/contact_reply.php', { method:'POST', body: fd });
        const data = await res.json();
        if (data.success) {
            closeModal();
            location.reload();
        } else {
            alert(data.message || 'Lỗi. Vui lòng thử lại.');
        }
    } catch {
        alert('Lỗi kết nối.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-sm">save</span> Lưu phản hồi';
    }
}

document.getElementById('contact-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
