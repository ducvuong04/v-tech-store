<?php
// public/admin/admin_chat.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';
requireLogin('admin/index.php');
requirePermission('interactions');

$pageTitle = 'Live Chat Trực Tuyến';

require_once __DIR__ . '/includes/header.php';
?>

<main class="flex-1 ml-64 bg-slate-50 min-h-screen flex flex-col h-screen">
    <!-- Chat Header -->
    <div class="px-8 py-5 border-b border-slate-200 bg-white shrink-0 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Live Chat</h1>
            <p class="text-sm text-slate-500 mt-1">Hỗ trợ khách hàng trực tuyến theo thời gian thực</p>
        </div>
    </div>

    <!-- Chat Interface 3 Columns -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- Left Column: Customer List -->
        <div class="w-[340px] bg-white border-r border-slate-200 flex flex-col shrink-0">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <input type="text" id="chat-search" placeholder="Tìm kiếm khách hàng..." class="w-full text-sm border-slate-300 rounded-xl px-4 py-2 mb-3 focus:ring-primary focus:border-primary">
                <!-- Filter Tabs -->
                <div class="flex bg-slate-200/50 p-1 rounded-lg">
                    <button class="flex-1 text-xs font-semibold py-1.5 rounded bg-white shadow-sm text-slate-800" id="tab-all" onclick="setChatFilter('all')">Tất cả</button>
                    <button class="flex-1 text-xs font-semibold py-1.5 rounded text-slate-500 hover:text-slate-800 transition" id="tab-unread" onclick="setChatFilter('unread')">Chưa đọc</button>
                </div>
            </div>
            <div id="customer-list" class="flex-1 overflow-y-auto">
                <div class="p-8 text-center text-slate-400 text-sm">Đang tải danh sách...</div>
            </div>
        </div>

        <!-- Center Column: Chat Box -->
        <div class="flex-1 flex flex-col bg-slate-50 relative">
            <!-- Header for active chat -->
            <div id="active-chat-header" class="h-16 border-b border-slate-200 bg-white px-6 flex items-center justify-between shrink-0 hidden z-10 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg" id="active-chat-avatar"></div>
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full hidden" id="active-chat-online"></div>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800" id="active-chat-name">Tên khách hàng</h3>
                        <p class="text-xs text-slate-500" id="active-chat-email">email@example.com</p>
                    </div>
                </div>
                <!-- Toggle Info Sidebar Button (Mobile/Tablet) -->
                <button onclick="toggleInfoSidebar()" class="text-slate-400 hover:text-primary transition p-2 rounded-lg hover:bg-slate-100">
                    <span class="material-symbols-outlined">info</span>
                </button>
            </div>

            <!-- Empty state -->
            <div id="empty-chat-state" class="flex-1 flex flex-col items-center justify-center text-slate-400">
                <span class="material-symbols-outlined text-6xl mb-4 text-slate-300">forum</span>
                <p>Chọn một khách hàng để bắt đầu trò chuyện</p>
            </div>

            <!-- Chat messages area -->
            <div id="chat-messages-container" class="flex-1 overflow-y-auto p-6 space-y-4 hidden flex-col">
                <!-- Messages will be appended here -->
            </div>

            <!-- Quick Replies & Input area -->
            <div id="chat-input-area" class="bg-white border-t border-slate-200 shrink-0 hidden flex-col">
                <!-- Quick replies -->
                <div class="px-4 pt-3 flex gap-2 overflow-x-auto pb-1 scrollbar-hide">
                    <button onclick="insertQuickReply('Chào bạn, V-Tech có thể giúp gì cho bạn?')" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-full whitespace-nowrap transition border border-slate-200">Chào hỏi 👋</button>
                    <button onclick="insertQuickReply('Cảm ơn bạn đã quan tâm. Sản phẩm này hiện đang còn hàng ạ.')" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-full whitespace-nowrap transition border border-slate-200">Còn hàng ✅</button>
                    <button onclick="insertQuickReply('Dạ, V-Tech xin ghi nhận thông tin và sẽ kiểm tra ngay ạ.')" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-full whitespace-nowrap transition border border-slate-200">Kiểm tra thông tin 🔍</button>
                </div>
                
                <form id="chat-form" onsubmit="sendMessage(event)" class="p-4 flex items-end gap-3">
                    <input type="hidden" id="selected-customer-id" value="">
                    
                    <button type="button" onclick="triggerImageUpload()" class="p-2 text-slate-400 hover:text-primary transition shrink-0" title="Gửi hình ảnh">
                        <span class="material-symbols-outlined">image</span>
                    </button>
                    
                    <textarea id="chat-input" rows="1" class="flex-1 border-slate-300 rounded-2xl px-4 py-3 text-sm focus:ring-primary focus:border-primary resize-none max-h-32" placeholder="Nhập tin nhắn... (Nhấn Enter để gửi, Shift+Enter để xuống dòng)"></textarea>
                    
                    <button type="button" onclick="insertEmoji('😊')" class="p-2 text-slate-400 hover:text-primary transition shrink-0" title="Nhấn Win + . để mở bộ Emoji đầy đủ trên Windows">
                        <span class="material-symbols-outlined">mood</span>
                    </button>
                    
                    <button type="submit" class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center hover:bg-[#c91820] transition-colors shadow-md shrink-0">
                        <span class="material-symbols-outlined text-[20px]">send</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Context/Info Sidebar -->
        <div id="info-sidebar" class="w-[300px] bg-white border-l border-slate-200 flex-col shrink-0 hidden overflow-y-auto">
            <div class="h-16 border-b border-slate-200 px-6 flex items-center shrink-0">
                <h3 class="font-bold text-slate-800">Thông tin khách hàng</h3>
            </div>
            
            <div id="info-sidebar-content" class="p-6">
                <!-- Info will be loaded here -->
                <div class="animate-pulse flex flex-col items-center">
                    <div class="w-20 h-20 bg-slate-200 rounded-full mb-4"></div>
                    <div class="w-32 h-4 bg-slate-200 rounded mb-2"></div>
                    <div class="w-24 h-3 bg-slate-200 rounded"></div>
                </div>
            </div>
        </div>

    </div>
</main>

<audio id="notification-sound" src="<?= SITE_URL ?>/assets/sounds/ting.mp3" preload="auto"></audio>

<script>
let lastMessageId = 0;
let pollingInterval = null;
let currentFilter = 'all';
let rawCustomersData = [];

// Khởi tạo
document.addEventListener('DOMContentLoaded', () => {
    fetchCustomerList();
    setInterval(fetchCustomerList, 5000); // Tải lại DS khách mỗi 5s
    
    const chatInput = document.getElementById('chat-input');
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.getElementById('chat-form').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        }
    });
});

function playNotificationSound() {
    const audio = document.getElementById('notification-sound');
    if (audio) {
        audio.play().catch(e => console.log('Autoplay prevented', e));
    }
}

// Hàm format nội dung tin nhắn (Parse thẻ [IMG:...])
function parseMessageContent(text) {
    if (!text) return '';
    let html = text.replace(/\n/g, '<br>');
    // Parse [IMG:url]
    html = html.replace(/\[IMG:(.*?)\]/g, function(match, url) {
        return `<a href="${url}" target="_blank" class="block mt-2"><img src="${url}" class="max-w-full h-auto rounded-lg border border-slate-200 shadow-sm" style="max-height: 200px;" alt="Attached image"></a>`;
    });
    return html;
}

// Xử lý bộ lọc
function setChatFilter(filter) {
    currentFilter = filter;
    document.getElementById('tab-all').className = filter === 'all' 
        ? 'flex-1 text-xs font-semibold py-1.5 rounded bg-white shadow-sm text-slate-800' 
        : 'flex-1 text-xs font-semibold py-1.5 rounded text-slate-500 hover:text-slate-800 transition';
    document.getElementById('tab-unread').className = filter === 'unread' 
        ? 'flex-1 text-xs font-semibold py-1.5 rounded bg-white shadow-sm text-slate-800' 
        : 'flex-1 text-xs font-semibold py-1.5 rounded text-slate-500 hover:text-slate-800 transition';
    
    renderCustomerList(rawCustomersData);
}

// Xử lý nút chức năng
function insertQuickReply(text) {
    const input = document.getElementById('chat-input');
    input.value = text;
    input.focus();
}

function insertEmoji(emoji) {
    const input = document.getElementById('chat-input');
    input.value += emoji;
    input.focus();
    // Hint: Nhấn Win + . để mở emoji picker
}

function triggerImageUpload() {
    // Để đơn giản và an toàn, ta dùng prompt lấy link ảnh. 
    // Trong thực tế có thể mở file input và upload lên server qua API riêng.
    const url = prompt("Nhập đường dẫn (URL) hình ảnh bạn muốn gửi:");
    if (url) {
        const input = document.getElementById('chat-input');
        input.value += `[IMG:${url}]`;
        input.focus();
    }
}

function toggleInfoSidebar() {
    const sidebar = document.getElementById('info-sidebar');
    if (sidebar.classList.contains('hidden')) {
        sidebar.classList.remove('hidden');
        sidebar.classList.add('flex');
    } else {
        sidebar.classList.add('hidden');
        sidebar.classList.remove('flex');
    }
}

// Fetch danh sách
async function fetchCustomerList() {
    try {
        const res = await fetch('<?= SITE_URL ?>/api/chat_admin_list.php');
        const data = await res.json();
        if (data.success) {
            rawCustomersData = data.data;
            renderCustomerList(rawCustomersData);
        }
    } catch (e) { console.error('Lỗi tải danh sách KH', e); }
}

function renderCustomerList(customers) {
    const container = document.getElementById('customer-list');
    const selectedId = document.getElementById('selected-customer-id').value;
    const searchTerm = document.getElementById('chat-search').value.toLowerCase();
    
    // Lọc dữ liệu
    let filtered = customers.filter(c => {
        if (searchTerm && !c.customer_name.toLowerCase().includes(searchTerm)) return false;
        if (currentFilter === 'unread' && parseInt(c.unread_count) === 0) return false;
        return true;
    });
    
    if (filtered.length === 0) {
        container.innerHTML = '<div class="p-8 text-center text-slate-400 text-sm">Chưa có cuộc hội thoại nào.</div>';
        return;
    }
    
    let html = '';
    const now = new Date().getTime();
    
    filtered.forEach(c => {
        const isSelected = (c.customer_id == selectedId) ? 'bg-blue-50 border-l-4 border-primary' : 'hover:bg-slate-50 border-l-4 border-transparent';
        const unreadBadge = parseInt(c.unread_count) > 0 ? `<span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">${c.unread_count}</span>` : '';
        const initial = c.customer_name.charAt(0).toUpperCase();
        
        // Nhãn cảnh báo cần hỗ trợ thực tế
        const needsHuman = parseInt(c.chat_needs_human) === 1;
        const needsHumanBadge = needsHuman ? `<span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-[10px] font-extrabold px-1.5 py-0.5 rounded border border-red-200 animate-pulse whitespace-nowrap">⚠️ CẦN TRỢ GIÚP</span>` : '';

        // Tính toán online (Nếu có tương tác trong 10 phút)
        let isOnline = false;
        if (c.last_customer_activity) {
            const lastAct = new Date(c.last_customer_activity).getTime();
            if (now - lastAct < 10 * 60 * 1000) isOnline = true;
        }
        const onlineDot = isOnline ? '<div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>' : '';
        
        // Preview tin nhắn cuối
        let previewMsg = c.last_message || '...';
        if (previewMsg.includes('[IMG:')) previewMsg = '📷 Hình ảnh';
        else if (previewMsg.length > 30) previewMsg = previewMsg.substring(0, 30) + '...';
        const previewColor = parseInt(c.unread_count) > 0 ? 'text-slate-800 font-semibold' : 'text-slate-500';

        // Tạo avatar HTML - dùng ảnh nếu có, nếu không dùng chữ cái đầu
        const avatarHtml = c.customer_avatar
            ? '<img src="<?= SITE_URL ?>/' + c.customer_avatar + '" class="w-full h-full object-cover" alt="Avatar" />'
            : initial;
        const avatarContainerClass = c.customer_avatar
            ? 'w-10 h-10 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-sm overflow-hidden'
            : 'w-10 h-10 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-sm';

        html += `
        <div class="px-4 py-3 border-b border-slate-100 cursor-pointer flex items-center gap-3 transition-colors ${isSelected}" onclick="selectCustomer(${c.customer_id}, '${c.customer_name}', '${c.customer_email}', ${isOnline}, '${c.customer_avatar || ''}')">
            <div class="relative shrink-0">
                <div class="${avatarContainerClass}">
                    ${avatarHtml}
                </div>
                ${onlineDot}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex justify-between items-center mb-0.5">
                    <h4 class="font-bold text-sm text-slate-800 truncate flex items-center gap-1.5">
                        ${c.customer_name}
                        ${needsHumanBadge}
                    </h4>
                    ${unreadBadge}
                </div>
                <div class="flex justify-between items-center">
                    <p class="text-xs truncate ${previewColor}">${previewMsg}</p>
                    <p class="text-[10px] text-slate-400 ml-2 whitespace-nowrap">${formatTimeStr(c.last_msg_time)}</p>
                </div>
            </div>
        </div>
        `;
    });
    
    container.innerHTML = html;
}

function formatTimeStr(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    if (diff < 60) return 'Vừa xong';
    if (diff < 3600) return Math.floor(diff/60) + ' phút';
    if (diff < 86400) return Math.floor(diff/3600) + ' giờ';
    return date.toLocaleDateString('vi-VN');
}

function selectCustomer(id, name, email, isOnline, avatarPath = '') {
    const prevId = document.getElementById('selected-customer-id').value;
    
    document.getElementById('selected-customer-id').value = id;
    document.getElementById('active-chat-name').textContent = name;
    document.getElementById('active-chat-email').textContent = email;

    // Cập nhật avatar trong header chat đang active
    const avatarEl = document.getElementById('active-chat-avatar');
    avatarEl.classList.add('overflow-hidden');
    if (avatarPath) {
        avatarEl.innerHTML = `<img src="<?= SITE_URL ?>/${avatarPath}" class="w-full h-full object-cover" alt="Avatar" />`;
    } else {
        avatarEl.innerHTML = '';
        avatarEl.textContent = name.charAt(0).toUpperCase();
    }
    
    if(isOnline) {
        document.getElementById('active-chat-online').classList.remove('hidden');
    } else {
        document.getElementById('active-chat-online').classList.add('hidden');
    }
    
    document.getElementById('empty-chat-state').classList.add('hidden');
    document.getElementById('active-chat-header').classList.remove('hidden');
    document.getElementById('chat-messages-container').classList.remove('hidden');
    document.getElementById('chat-messages-container').classList.add('flex');
    document.getElementById('chat-input-area').classList.remove('hidden');
    document.getElementById('chat-input-area').classList.add('flex');
    
    // Hiển thị info sidebar
    document.getElementById('info-sidebar').classList.remove('hidden');
    document.getElementById('info-sidebar').classList.add('flex');
    
    // Reset data
    if (prevId != id) {
        document.getElementById('chat-messages-container').innerHTML = '';
        lastMessageId = 0;
        fetchUserInfo(id);
    }
    
    // Khởi tạo polling mới
    if (pollingInterval) clearInterval(pollingInterval);
    fetchMessages();
    pollingInterval = setInterval(fetchMessages, 2000); // Load tin nhắn mỗi 2s
    
    // Refresh list to clear badge
    fetchCustomerList();
}

async function fetchUserInfo(customerId) {
    const container = document.getElementById('info-sidebar-content');
    container.innerHTML = `<div class="animate-pulse flex flex-col items-center"><div class="w-20 h-20 bg-slate-200 rounded-full mb-4"></div><div class="w-32 h-4 bg-slate-200 rounded mb-2"></div></div>`;
    
    try {
        const res = await fetch(`<?= SITE_URL ?>/api/chat_user_info.php?customer_id=${customerId}`);
        const data = await res.json();
        
        if (data.success) {
            const cus = data.data.customer;
            const orders = data.data.orders;
            
            const sidebarAvatarHtml = cus.avatar
                ? `<img src="<?= SITE_URL ?>/${cus.avatar}" class="w-full h-full object-cover" alt="Avatar" />`
                : cus.first_name.charAt(0);
            const sidebarAvatarClass = cus.avatar
                ? 'w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl font-bold mb-3 overflow-hidden'
                : 'w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl font-bold mb-3';

            let html = `
                <div class="flex flex-col items-center text-center pb-6 border-b border-slate-100">
                    <div class="${sidebarAvatarClass}">
                        ${sidebarAvatarHtml}
                    </div>
                    <h4 class="font-bold text-lg text-slate-800">${cus.first_name} ${cus.last_name}</h4>
                    <span class="inline-block px-2.5 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mt-2">
                        ${cus.rank}
                    </span>
                </div>
                
                <div class="py-4 border-b border-slate-100 space-y-3">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-slate-400 text-[18px]">mail</span>
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-0.5">Email</p>
                            <p class="text-sm font-medium text-slate-800 truncate">${cus.email}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-slate-400 text-[18px]">phone</span>
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-0.5">Số điện thoại</p>
                            <p class="text-sm font-medium text-slate-800">${cus.phone || 'Chưa cập nhật'}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-slate-400 text-[18px]">calendar_today</span>
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500 mb-0.5">Thành viên từ</p>
                            <p class="text-sm font-medium text-slate-800">${formatTimeStr(cus.created_at)} (${cus.days_joined} ngày)</p>
                        </div>
                    </div>
                </div>
            `;
            
            // Orders
            html += `<div class="pt-4"><h5 class="font-bold text-sm text-slate-800 mb-3">Đơn hàng gần đây</h5>`;
            
            if (orders.length === 0) {
                html += `<p class="text-sm text-slate-500 text-center py-4">Chưa có đơn hàng nào</p>`;
            } else {
                html += `<div class="space-y-3">`;
                orders.forEach(o => {
                    let statusColor = 'bg-slate-100 text-slate-600';
                    let statusText = 'Chờ xử lý';
                    if (o.status === 'processing') { statusColor = 'bg-blue-100 text-blue-600'; statusText = 'Đang xử lý'; }
                    if (o.status === 'completed') { statusColor = 'bg-green-100 text-green-600'; statusText = 'Hoàn thành'; }
                    if (o.status === 'cancelled') { statusColor = 'bg-red-100 text-red-600'; statusText = 'Đã hủy'; }
                    
                    html += `
                        <div class="border border-slate-200 rounded-lg p-3 hover:border-primary transition cursor-pointer" title="Chuyển đến trang Quản lý đơn hàng" onclick="window.open('<?= SITE_URL ?>/admin/orders.php')">
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-bold text-sm text-slate-800">#${o.id}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full font-bold ${statusColor}">${statusText}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-slate-500">
                                <span>${formatTimeStr(o.created_at)}</span>
                                <span class="font-bold text-slate-800">${new Intl.NumberFormat('vi-VN').format(o.total)}đ</span>
                            </div>
                        </div>
                    `;
                });
                html += `</div>`;
            }
            
            container.innerHTML = html;
        }
    } catch (e) { 
        container.innerHTML = '<p class="text-red-500 text-sm text-center">Lỗi tải thông tin</p>';
    }
}

async function fetchMessages() {
    const customerId = document.getElementById('selected-customer-id').value;
    if (!customerId) return;
    
    try {
        const res = await fetch(`<?= SITE_URL ?>/api/chat_fetch.php?customer_id=${customerId}&last_id=${lastMessageId}`);
        const data = await res.json();
        
        if (data.success && data.data.length > 0) {
            const isFirstLoad = (lastMessageId === 0);
            renderMessages(data.data);
            lastMessageId = data.data[data.data.length - 1].id;
            
            // Nếu có tin nhắn mới (không phải load lần đầu) và tin nhắn đó là của KH (is_admin_reply = 0), phát âm thanh
            if (!isFirstLoad) {
                const hasNewCustomerMsg = data.data.some(m => m.is_admin_reply == 0);
                if (hasNewCustomerMsg) playNotificationSound();
            }
        }
    } catch (e) { console.error('Lỗi tải tin nhắn', e); }
}

function renderMessages(messages) {
    const container = document.getElementById('chat-messages-container');
    let html = '';
    
    messages.forEach(msg => {
        const isAdmin = (msg.is_admin_reply == 1);
        const isAI = (msg.is_admin_reply == 2);
        const content = parseMessageContent(msg.message);
        const timeStr = formatTimeStr(msg.created_at);
        
        if (isAdmin) {
            // Admin (Right side)
            html += `
            <div class="flex justify-end mb-4 group">
                <div class="flex flex-col items-end">
                    <div class="bg-[#e31c25] text-white px-4 py-2.5 rounded-2xl rounded-tr-sm max-w-[80%] text-sm shadow-sm font-medium">
                        ${content}
                    </div>
                    <div class="flex items-center gap-1 mt-1 text-[10px] text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span>${timeStr}</span>
                        <span class="material-symbols-outlined text-[12px] text-primary">done_all</span>
                        <span>Đã gửi</span>
                    </div>
                </div>
            </div>`;
        } else if (isAI) {
            // AI (Right side, styled differently)
            html += `
            <div class="flex justify-end mb-4 group">
                <div class="flex flex-col items-end">
                    <span class="text-[10px] text-slate-400 font-bold mb-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px] text-blue-500 font-variation-normal">smart_toy</span>
                        Trợ lý ảo V-Tech
                    </span>
                    <div class="bg-blue-50 border border-blue-100 text-slate-800 px-4 py-2.5 rounded-2xl rounded-tr-sm max-w-[80%] text-sm shadow-sm font-medium leading-relaxed">
                        ${content}
                    </div>
                    <div class="flex items-center gap-1 mt-1 text-[10px] text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span>${timeStr}</span>
                        <span class="material-symbols-outlined text-[12px] text-blue-500">smart_toy</span>
                        <span>AI tự động trả lời</span>
                    </div>
                </div>
            </div>`;
        } else {
            // Customer (Left side)
            html += `
            <div class="flex justify-start mb-4 group">
                <div class="flex flex-col items-start">
                    <div class="bg-white border border-slate-200 text-slate-800 px-4 py-2.5 rounded-2xl rounded-tl-sm max-w-[80%] text-sm shadow-sm">
                        ${content}
                    </div>
                    <div class="flex items-center gap-1 mt-1 text-[10px] text-slate-400 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span>${timeStr}</span>
                    </div>
                </div>
            </div>`;
        }
    });
    
    container.insertAdjacentHTML('beforeend', html);
    
    // Smooth scroll to bottom
    container.scrollTo({
        top: container.scrollHeight,
        behavior: 'smooth'
    });
}

async function sendMessage(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    const receiverId = document.getElementById('selected-customer-id').value;
    
    if (!message || !receiverId) return;
    
    input.value = ''; // Xóa input ngay lập tức
    
    // Optimistic UI update
    const container = document.getElementById('chat-messages-container');
    const tempHtml = `
        <div class="flex justify-end mb-4 opacity-50 transition-opacity" id="temp-msg">
            <div class="flex flex-col items-end">
                <div class="bg-[#e31c25] text-white px-4 py-2.5 rounded-2xl rounded-tr-sm max-w-[80%] text-sm shadow-sm">
                    ${parseMessageContent(message)}
                </div>
                <div class="flex items-center gap-1 mt-1 text-[10px] text-slate-400">
                    <span class="material-symbols-outlined text-[12px]">schedule</span>
                    <span>Đang gửi...</span>
                </div>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', tempHtml);
    container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' });
    
    try {
        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', receiverId);
        formData.append('is_admin_reply', 1);
        
        await fetch('<?= SITE_URL ?>/api/chat_send.php', { method: 'POST', body: formData });
        
        const tempMsg = document.getElementById('temp-msg');
        if (tempMsg) tempMsg.remove();
        
        fetchMessages(); // Lấy dữ liệu thật
    } catch (e) {
        console.error('Gửi tin nhắn thất bại', e);
        const tempMsg = document.getElementById('temp-msg');
        if (tempMsg) {
            tempMsg.classList.remove('opacity-50');
            tempMsg.querySelector('.bg-primary').classList.replace('bg-primary', 'bg-red-500');
            tempMsg.querySelector('.text-slate-400').innerHTML = '<span class="text-red-500">Lỗi gửi tin</span>';
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
