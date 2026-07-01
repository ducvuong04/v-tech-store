<?php
// ============================================================
// public/admin/ai_chatbot.php — AI Chatbot Settings & RAG Admin Console
// ============================================================

require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Models/AIChatbot.php';

$pageTitle = 'Cấu hình AI Chatbot';
require_once __DIR__ . '/includes/header.php';

// Xử lý các hành động POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_settings') {
        $aiStatus = $_POST['ai_status'] ?? 'off';
        $apiKey = trim($_POST['gemini_api_key'] ?? '');
        $systemInstruction = trim($_POST['system_instruction'] ?? '');

        AIChatbot::updateSetting('ai_status', $aiStatus);
        AIChatbot::updateSetting('gemini_api_key', $apiKey);
        AIChatbot::updateSetting('system_instruction', $systemInstruction);

        setFlash('success', 'Đã lưu cấu hình AI Chatbot thành công!');
        redirect('ai_chatbot.php');
    }

    if ($action === 'add_knowledge') {
        $topic = trim($_POST['topic'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (!empty($topic) && !empty($content)) {
            AIChatbot::addKnowledge($topic, $content, $isActive);
            setFlash('success', 'Đã thêm tài liệu tri thức mới!');
        } else {
            setFlash('error', 'Vui lòng nhập đầy đủ Chủ đề và Nội dung!');
        }
        redirect('ai_chatbot.php');
    }

    if ($action === 'edit_knowledge') {
        $id = (int)($_POST['id'] ?? 0);
        $topic = trim($_POST['topic'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id > 0 && !empty($topic) && !empty($content)) {
            AIChatbot::updateKnowledge($id, $topic, $content, $isActive);
            setFlash('success', 'Đã cập nhật tài liệu tri thức!');
        } else {
            setFlash('error', 'Cập nhật thất bại. Vui lòng kiểm tra lại thông tin.');
        }
        redirect('ai_chatbot.php');
    }

    if ($action === 'delete_knowledge') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            AIChatbot::deleteKnowledge($id);
            setFlash('success', 'Đã xóa tài liệu tri thức!');
        }
        redirect('ai_chatbot.php');
    }
}

// Lấy thông tin cấu hình và tri thức
$settings = AIChatbot::getSettings();
$knowledgeBase = AIChatbot::getKnowledgeBase();

$currentStatus = $settings['ai_status'] ?? 'off';
$apiKey = $settings['gemini_api_key'] ?? '';
$systemInstruction = $settings['system_instruction'] ?? '';
?>

<!-- HÀNH TRÌNH TƯƠNG TÁC -->
<div class="mb-6">
    <h2 class="text-2xl font-black text-slate-800">Cấu hình Trợ lý ảo AI Chatbot</h2>
    <p class="text-slate-500 text-sm">Quản lý hoạt động của AI, thiết lập khóa Gemini API và huấn luyện kho tri thức hỗ trợ khách hàng tự động.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- CỘT TRÁI: CẤU HÌNH AI -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-red-500">settings</span> Cấu hình hoạt động
            </h3>
            
            <form method="POST" class="space-y-5">
                <input type="hidden" name="action" value="update_settings">
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Chế độ hoạt động</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="border rounded-xl p-3 flex flex-col items-center justify-center cursor-pointer transition select-none hover:bg-slate-50 <?= $currentStatus === 'off' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 text-slate-600' ?>">
                            <input type="radio" name="ai_status" value="off" class="sr-only" <?= $currentStatus === 'off' ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span class="material-symbols-outlined mb-1">power_settings_off</span>
                            <span class="text-xs font-bold">Tắt AI</span>
                        </label>
                        <label class="border rounded-xl p-3 flex flex-col items-center justify-center cursor-pointer transition select-none hover:bg-slate-50 <?= $currentStatus === 'always_on' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 text-slate-600' ?>">
                            <input type="radio" name="ai_status" value="always_on" class="sr-only" <?= $currentStatus === 'always_on' ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span class="material-symbols-outlined mb-1">smart_toy</span>
                            <span class="text-xs font-bold">Luôn bật</span>
                        </label>
                        <label class="border rounded-xl p-3 flex flex-col items-center justify-center cursor-pointer transition select-none hover:bg-slate-50 <?= $currentStatus === 'smart' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 text-slate-600' ?>">
                            <input type="radio" name="ai_status" value="smart" class="sr-only" <?= $currentStatus === 'smart' ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span class="material-symbols-outlined mb-1">psychology</span>
                            <span class="text-xs font-bold">Chế độ Smart</span>
                        </label>
                    </div>
                    <p class="text-slate-400 text-[11px] mt-2 leading-relaxed">
                        * <strong>Chế độ Smart</strong>: AI chỉ tự động trả lời nếu sau 30 giây kể từ khi khách hỏi mà không có Admin nào nhắn lại.
                    </p>
                </div>

                <div>
                    <label for="gemini_api_key" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Google Gemini API Key</label>
                    <div class="relative">
                        <input type="password" id="gemini_api_key" name="gemini_api_key" value="<?= e($apiKey) ?>" placeholder="Nhập khóa API từ Google AI Studio..." class="w-full pl-3 pr-10 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-red-500 focus:ring-red-500">
                        <button type="button" onclick="toggleApiKeyVisibility()" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600">
                            <span id="visibility-icon" class="material-symbols-outlined text-lg">visibility</span>
                        </button>
                    </div>
                    <p class="text-slate-400 text-[11px] mt-1">Lấy khóa API miễn phí tại <a href="https://aistudio.google.com/" target="_blank" class="text-red-500 underline font-bold">Google AI Studio</a>.</p>
                </div>

                <div>
                    <label for="system_instruction" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">System Instruction (Lời khuyên/Bản sắc cho AI)</label>
                    <textarea id="system_instruction" name="system_instruction" rows="8" class="w-full p-3 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-red-500 focus:ring-red-500 font-sans" placeholder="Viết các chỉ dẫn cốt lõi như thái độ, phong cách xưng hô của chatbot tại đây..."><?= e($systemInstruction) ?></textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-2.5 rounded-lg hover:bg-slate-800 transition flex items-center justify-center gap-2 text-sm shadow-sm">
                        <span class="material-symbols-outlined text-lg">save</span> Lưu cấu hình
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- CỘT PHẢI: KHO TRI THỨC (RAG KNOWLEDGE BASE) -->
    <div class="lg:col-span-7 space-y-6">
        
        <!-- Form Thêm tri thức -->
        <div id="knowledge-form-card" class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 id="form-title" class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-red-500">add_task</span> Thêm tài liệu tri thức huấn luyện AI
            </h3>
            
            <form id="knowledge-form" method="POST" class="space-y-4">
                <input type="hidden" name="action" id="form-action" value="add_knowledge">
                <input type="hidden" name="id" id="kb-id" value="">
                
                <div>
                    <label for="topic" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Chủ đề / Câu hỏi (Topic / Keyword)</label>
                    <input type="text" id="topic" name="topic" required placeholder="Ví dụ: Chính sách bảo hành iPhone, Quy trình đổi trả 1 đổi 1..." class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-red-500 focus:ring-red-500">
                </div>

                <div>
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nội dung câu trả lời / Tài liệu (Content)</label>
                    <textarea id="content" name="content" required rows="5" placeholder="Ví dụ: V-Tech cam kết bảo hành 12 tháng 1 đổi 1 đối với các dòng iPhone nếu xuất hiện lỗi phần cứng từ nhà sản xuất..." class="w-full p-3 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-red-500 focus:ring-red-500"></textarea>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" id="is_active" checked class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <span class="text-sm font-medium text-slate-700">Kích hoạt tài liệu này</span>
                    </label>
                    
                    <div class="flex items-center gap-2">
                        <button type="button" id="cancel-edit-btn" onclick="resetKnowledgeForm()" class="hidden px-4 py-2 border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Hủy sửa</button>
                        <button type="submit" id="submit-kb-btn" class="bg-red-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-red-700 transition">Thêm tri thức</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Danh sách tri thức -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <span class="material-symbols-outlined text-red-500">menu_book</span> Kho dữ liệu tri thức của bạn (<?= count($knowledgeBase) ?>)
                </h3>
            </div>
            
            <div class="divide-y divide-slate-100 max-h-[500px] overflow-y-auto">
                <?php if (empty($knowledgeBase)): ?>
                    <div class="p-8 text-center text-slate-500 text-sm">Chưa có tài liệu tri thức nào được thêm. Hãy thêm để AI có tư liệu trả lời khách hàng nhé!</div>
                <?php else: foreach ($knowledgeBase as $kb): ?>
                    <div class="p-5 hover:bg-slate-50 transition-colors relative group">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-slate-800 text-base flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full <?= $kb['is_active'] ? 'bg-green-500' : 'bg-slate-400' ?>"></span>
                                <?= e($kb['topic']) ?>
                            </h4>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="populateEditForm(<?= htmlspecialchars(json_encode($kb)) ?>)" class="text-slate-400 hover:text-blue-500 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Sửa">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <form method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài liệu này?');">
                                    <input type="hidden" name="action" value="delete_knowledge">
                                    <input type="hidden" name="id" value="<?= $kb['id'] ?>">
                                    <button type="submit" class="text-slate-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-slate-100 transition" title="Xóa">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line"><?= e($kb['content']) ?></p>
                        <div class="text-[10px] text-slate-400 mt-2">Cập nhật lúc: <?= date('d/m/Y H:i', strtotime($kb['updated_at'])) ?></div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function toggleApiKeyVisibility() {
    const keyInput = document.getElementById('gemini_api_key');
    const icon = document.getElementById('visibility-icon');
    if (keyInput.type === 'password') {
        keyInput.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        keyInput.type = 'password';
        icon.textContent = 'visibility';
    }
}

function populateEditForm(data) {
    document.getElementById('form-action').value = 'edit_knowledge';
    document.getElementById('kb-id').value = data.id;
    document.getElementById('topic').value = data.topic;
    document.getElementById('content').value = data.content;
    document.getElementById('is_active').checked = parseInt(data.is_active) === 1;

    document.getElementById('form-title').innerHTML = '<span class="material-symbols-outlined text-blue-500">edit_note</span> Cập nhật tài liệu tri thức';
    document.getElementById('submit-kb-btn').textContent = 'Cập nhật';
    document.getElementById('submit-kb-btn').className = 'bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition';
    document.getElementById('cancel-edit-btn').classList.remove('hidden');

    // Cuộn lên form sửa
    document.getElementById('knowledge-form-card').scrollIntoView({ behavior: 'smooth' });
}

function resetKnowledgeForm() {
    document.getElementById('form-action').value = 'add_knowledge';
    document.getElementById('kb-id').value = '';
    document.getElementById('topic').value = '';
    document.getElementById('content').value = '';
    document.getElementById('is_active').checked = true;

    document.getElementById('form-title').innerHTML = '<span class="material-symbols-outlined text-red-500">add_task</span> Thêm tài liệu tri thức huấn luyện AI';
    document.getElementById('submit-kb-btn').textContent = 'Thêm tri thức';
    document.getElementById('submit-kb-btn').className = 'bg-red-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-red-700 transition';
    document.getElementById('cancel-edit-btn').classList.add('hidden');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
