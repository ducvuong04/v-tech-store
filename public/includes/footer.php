<?php
// includes/footer.php
require_once __DIR__ . '/../../app/Models/Footer.php';
$footerSettings = Footer::getSettings();
?>
<!-- ===== FOOTER V2 ===== -->
<footer class="bg-slate-950 text-slate-300 mt-20 pt-16 pb-8 border-t-[4px] border-red-600">
    <div class="max-w-7xl mx-auto px-4 lg:px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Col 1: V-Tech Info & Hotline -->
            <div>
                <a href="<?= SITE_URL ?>/" class="flex items-center gap-2 mb-6">
                    <div class="bg-red-600 p-1.5 rounded-lg">
                        <span class="material-symbols-outlined text-white text-xl" style="font-variation-settings:'FILL' 1;">bolt</span>
                    </div>
                    <span class="text-2xl font-black tracking-tighter text-white font-headline"><?= e($footerSettings['brand_name'] ?? 'V-Tech') ?></span>
                </a>
                <p class="text-sm leading-relaxed text-slate-400 mb-6">
                    <?= e($footerSettings['slogan'] ?? '') ?>
                </p>
                <div class="bg-slate-900 rounded-2xl p-5 border border-slate-800">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Tổng đài hỗ trợ (Miễn phí)</p>
                    <a href="tel:<?= e(preg_replace('/\s+/', '', $footerSettings['hotline'] ?? '19001234')) ?>" class="text-3xl font-black text-white hover:text-red-500 transition-colors">
                        <?= e($footerSettings['hotline'] ?? '1900 1234') ?>
                    </a>
                    <p class="text-xs text-slate-500 mt-2">Gọi mua, Khiếu nại, Bảo hành (<?= e($footerSettings['support_hours'] ?? '8:00 - 22:00') ?>)</p>
                </div>
            </div>

            <!-- Col 2: Customer Service Policies -->
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm font-headline">Chính sách dịch vụ</h4>
                <ul class="space-y-4">
                    <?php 
                    $policies = $footerSettings['policy_links'] ?? [];
                    usort($policies, function($a, $b) {
                        return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0);
                    });
                    foreach ($policies as $p):
                    ?>
                    <li>
                        <a href="<?= e($p['url']) ?>" class="hover:text-red-400 transition-colors text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-slate-500 text-[18px]"><?= e($p['icon'] ?? 'link') ?></span>
                            <?= e($p['label']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="<?= SITE_URL ?>/warranty_check.php" class="hover:text-red-400 transition-colors text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-slate-500 text-[18px]">verified</span>
                            Tra cứu bảo hành điện tử
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Company Info -->
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm font-headline">Thông tin công ty</h4>
                <ul class="space-y-4 text-sm text-slate-400">
                    <li>
                        <p class="font-bold text-slate-300"><?= e($footerSettings['company_name'] ?? '') ?></p>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] mt-0.5">location_on</span>
                        <span><?= e($footerSettings['company_address'] ?? '') ?></span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        <a href="mailto:<?= e($footerSettings['company_email'] ?? '') ?>" class="hover:text-red-400 transition-colors"><?= e($footerSettings['company_email'] ?? '') ?></a>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">description</span>
                        <span><?= e($footerSettings['company_gcn'] ?? '') ?></span>
                    </li>
                </ul>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <?php if (!empty($footerSettings['dmca_enabled']) && !empty($footerSettings['dmca_badge_url'])): ?>
                    <a href="<?= e($footerSettings['dmca_href'] ?? '#') ?>" target="_blank" rel="nofollow">
                        <img src="<?= e($footerSettings['dmca_badge_url']) ?>" alt="DMCA Protected" class="h-6 inline-block opacity-80 hover:opacity-100 transition-opacity"/>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($footerSettings['bct_enabled']) && !empty($footerSettings['bct_badge_url'])): ?>
                    <a href="<?= e($footerSettings['bct_href'] ?? '#') ?>" target="_blank" rel="nofollow">
                        <img src="<?= e($footerSettings['bct_badge_url']) ?>" alt="Bộ Công Thương" class="h-10 inline-block opacity-80 hover:opacity-100 transition-opacity"/>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Col 4: Newsletter & Social -->
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm font-headline">Đăng ký nhận tin khuyến mãi</h4>
                <form class="flex mb-6 relative group" id="newsletter-form">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-[20px]">mail</span>
                    <input type="email" name="email" required placeholder="Email của bạn"
                           class="bg-slate-900 border border-slate-800 rounded-xl pl-10 pr-28 py-3.5 text-sm w-full text-slate-200 focus:ring-1 focus:ring-red-500 focus:border-red-500 outline-none transition-all"/>
                    <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 bg-red-600 text-white px-5 rounded-lg font-bold text-sm hover:bg-red-500 transition-colors">
                        Đăng ký
                    </button>
                </form>

                <h4 class="text-white font-bold mb-4 uppercase tracking-wider text-sm font-headline mt-8">Kết nối với chúng tôi</h4>
                <div class="flex gap-3">
                    <?php 
                    $socials = $footerSettings['social_links'] ?? []; 
                    if (is_array($socials)):
                        usort($socials, function($a, $b) { return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0); });
                        foreach ($socials as $s): 
                            if (is_array($s) && !empty($s['url'])):
                                $color = !empty($s['color']) ? $s['color'] : 'bg-slate-700';
                                // if it's a hex code, put it in style, else put it in class
                                $isHex = strpos($color, '#') === 0;
                                $styleStr = $isHex ? 'background-color: ' . e($color) . ';' : '';
                                $classStr = $isHex ? '' : e($color);
                    ?>
                    <a href="<?= e($s['url']) ?>" title="<?= e($s['name'] ?? '') ?>" target="_blank" class="w-10 h-10 rounded-full flex items-center justify-center text-white hover:-translate-y-1 transition-transform shadow-lg <?= $classStr ?>" style="<?= $styleStr ?>">
                        <?php if (!empty($s['logo'])): ?>
                            <img src="<?= e($s['logo']) ?>" alt="<?= e($s['name'] ?? '') ?>" class="w-6 h-6 object-contain" />
                        <?php else: ?>
                            <span class="font-bold"><?= e($s['icon'] ?? substr($s['name'] ?? 'link', 0, 2)) ?></span>
                        <?php endif; ?>
                    </a>
                    <?php 
                            endif;
                        endforeach; 
                    endif;
                    ?>
                </div>
            </div>
        </div>

        <!-- Partners -->
        <div class="border-t border-slate-800 py-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Phương thức thanh toán</p>
                <div class="flex flex-wrap gap-3">
                    <?php 
                    $pm = $footerSettings['payment_methods'] ?? []; 
                    if (is_array($pm)):
                        usort($pm, function($a, $b) { return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0); });
                        foreach ($pm as $p):
                            if (is_array($p) && !empty($p['name'])):
                                $color = !empty($p['color']) ? $p['color'] : 'text-slate-800';
                                $isHex = strpos($color, '#') === 0;
                                $styleStr = $isHex ? 'color: ' . e($color) . ';' : '';
                                $classStr = $isHex ? '' : e($color);
                    ?>
                    <div class="bg-white px-3 py-1.5 rounded flex items-center justify-center h-8 shadow-sm border border-slate-200" title="<?= e($p['name']) ?>">
                        <?php if (!empty($p['logo'])): ?>
                            <img src="<?= e($p['logo']) ?>" alt="<?= e($p['name']) ?>" class="h-5 object-contain" />
                        <?php else: ?>
                            <span class="text-[10px] font-black <?= $classStr ?>" style="<?= $styleStr ?>"><?= e($p['name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php 
                            endif;
                        endforeach; 
                    endif;
                    ?>
                </div>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Đối tác vận chuyển</p>
                <div class="flex flex-wrap gap-3">
                    <?php 
                    $sp = $footerSettings['shipping_partners'] ?? []; 
                    if (is_array($sp)):
                        usort($sp, function($a, $b) { return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0); });
                        foreach ($sp as $p):
                            if (is_array($p) && !empty($p['name'])):
                                $color = !empty($p['color']) ? $p['color'] : 'text-slate-800';
                                $isHex = strpos($color, '#') === 0;
                                $styleStr = $isHex ? 'color: ' . e($color) . ';' : '';
                                $classStr = $isHex ? '' : e($color);
                    ?>
                    <div class="bg-white px-3 py-1.5 rounded flex items-center justify-center h-8 shadow-sm border border-slate-200" title="<?= e($p['name']) ?>">
                        <?php if (!empty($p['logo'])): ?>
                            <img src="<?= e($p['logo']) ?>" alt="<?= e($p['name']) ?>" class="h-5 object-contain" />
                        <?php else: ?>
                            <span class="text-[10px] font-black <?= $classStr ?>" style="<?= $styleStr ?>"><?= e($p['name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php 
                            endif;
                        endforeach; 
                    endif;
                    ?>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>© <?= e($footerSettings['copyright_year'] ?? date('Y')) ?> <?= e($footerSettings['brand_name'] ?? 'V-Tech') ?>. All rights reserved.</p>
            <p><?= $footerSettings['copyright_text'] ?? 'Designed with <span class="text-red-500">♥</span> in Vietnam' ?></p>
        </div>
    </div>
</footer>

<!-- Toast container -->
<div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"></div>

<script src="<?= SITE_URL ?>/assets/js/main.js?v=<?= time() ?>"></script>
<script src="<?= SITE_URL ?>/assets/js/cart.js?v=<?= time() ?>"></script>
<!-- Custom Messenger Floating Button for Personal FB -->
<a href="https://m.me/100013608632358" target="_blank" class="fixed bottom-24 right-6 z-[90] w-14 h-14 bg-blue-600 rounded-full flex items-center justify-center shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all cursor-pointer group">
    <svg viewBox="0 0 36 36" class="w-8 h-8 fill-white" xmlns="http://www.w3.org/2000/svg">
        <path d="M18 3C9.716 3 3 9.356 3 17.199c0 4.468 2.213 8.441 5.666 11.055V33l5.197-2.859c1.32.368 2.709.558 4.137.558 8.284 0 15-6.356 15-14.199S26.284 3 18 3zm1.611 19.349l-4.148-4.423-8.087 4.423 8.878-9.426 4.316 4.423 7.919-4.423-8.878 9.426z"/>
    </svg>
    <div class="absolute right-[65px] top-1/2 -translate-y-1/2 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
        Chat qua Messenger
    </div>
</a>

<!-- Custom Internal Chat Widget (ẩn với admin vì admin dùng trang Live Chat riêng) -->
<?php 
    require_once __DIR__ . '/../../app/Core/auth.php';
    $__chatUser = currentUser();
    $__isAdmin = ($__chatUser && $__chatUser['role'] === 'admin');
?>
<?php if (!$__isAdmin): ?>
<div id="internal-chat-widget" class="fixed bottom-6 right-6 z-[90] flex flex-col items-end">
    <!-- Chat Window -->
    <div id="internal-chat-window" class="w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mb-4 hidden flex-col transition-all origin-bottom-right" style="height: 450px;">
        <!-- Header -->
        <div class="bg-primary text-white p-4 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined">support_agent</span>
                <span class="font-bold text-sm">Hỗ trợ trực tuyến</span>
            </div>
            <button onclick="toggleInternalChat()" class="text-white hover:text-slate-200">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
        
        <!-- Messages Area -->
        <div id="internal-chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50 flex flex-col">
            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="flex-1 flex flex-col items-center justify-center text-center">
                <span class="material-symbols-outlined text-4xl text-slate-300 mb-2">lock</span>
                <p class="text-sm text-slate-500 mb-3">Vui lòng đăng nhập để trò chuyện với nhân viên hỗ trợ.</p>
                <a href="<?= SITE_URL ?>/login.php" class="px-4 py-2 bg-primary text-white text-xs font-bold rounded-lg hover:bg-primary-container">Đăng nhập ngay</a>
            </div>
            <?php else: ?>
            <div class="text-center text-xs text-slate-400 my-2">Bắt đầu cuộc trò chuyện</div>
            <?php endif; ?>
        </div>
        
        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-slate-200 shrink-0">
            <form id="internal-chat-form" onsubmit="sendInternalMessage(event)" class="flex items-center gap-2" <?= !isset($_SESSION['user_id']) ? 'style="opacity: 0.5; pointer-events: none;"' : '' ?>>
                <input type="text" id="internal-chat-input" class="flex-1 text-sm border-slate-300 rounded-full px-4 py-2 focus:ring-primary focus:border-primary" placeholder="Nhập tin nhắn..." autocomplete="off" <?= !isset($_SESSION['user_id']) ? 'disabled' : '' ?>>
                <button type="submit" class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center hover:bg-primary-container shrink-0" <?= !isset($_SESSION['user_id']) ? 'disabled' : '' ?>>
                    <span class="material-symbols-outlined text-[16px]">send</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Button -->
    <button onclick="toggleInternalChat()" class="w-14 h-14 bg-primary text-white rounded-full flex items-center justify-center shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all relative group">
        <span class="material-symbols-outlined text-3xl">chat</span>
        <div class="absolute right-[65px] top-1/2 -translate-y-1/2 bg-slate-800 text-white text-xs px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
            Chat với chúng tôi
        </div>
        <span id="internal-chat-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full hidden border-2 border-white">0</span>
    </button>
</div>

<style>
@keyframes ai-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
}
.ai-dot-bounce {
    animation: ai-bounce 1s infinite ease-in-out;
}
</style>

<?php 
$__aiStatus = 'off';
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../../app/Models/AIChatbot.php';
    $__aiSettings = AIChatbot::getSettings();
    $__aiStatus = $__aiSettings['ai_status'] ?? 'off';
}
?>
<script>
const AI_CHATBOT_STATUS = '<?= $__aiStatus ?>';
let internalChatInterval = null;
let internalLastMsgId = 0;
let internalChatOpen = false;
let aiSmartTimer = null;

function toggleInternalChat() {
    const win = document.getElementById('internal-chat-window');
    internalChatOpen = !win.classList.contains('flex');
    
    if (internalChatOpen) {
        win.classList.remove('hidden');
        win.classList.add('flex');
        
        <?php if (isset($_SESSION['user_id'])): ?>
        // Start polling when open
        if (!internalChatInterval) {
            fetchInternalMessages(); // initial load
            internalChatInterval = setInterval(fetchInternalMessages, 2000);
        }
        setTimeout(() => document.getElementById('internal-chat-input').focus(), 100);
        <?php endif; ?>
    } else {
        win.classList.add('hidden');
        win.classList.remove('flex');
        
        if (internalChatInterval) {
            clearInterval(internalChatInterval);
            internalChatInterval = null;
        }
    }
}

<?php if (isset($_SESSION['user_id'])): ?>
async function fetchInternalMessages() {
    try {
        const res = await fetch(`<?= SITE_URL ?>/api/chat_fetch.php?last_id=${internalLastMsgId}`);
        const data = await res.json();
        
        if (data.success && data.data.length > 0) {
            // Huỷ bộ hẹn giờ Smart AI nếu nhận được tin nhắn từ Admin thật (is_admin_reply == 1)
            if (data.data.some(msg => msg.is_admin_reply == 1)) {
                if (aiSmartTimer) {
                    clearTimeout(aiSmartTimer);
                    aiSmartTimer = null;
                }
            }
            
            // Ẩn hiệu ứng gõ nếu AI đã trả lời
            if (data.data.some(msg => msg.is_admin_reply == 2)) {
                hideAITypingIndicator();
            }

            renderInternalMessages(data.data);
            internalLastMsgId = data.data[data.data.length - 1].id;
        }
    } catch (e) {}
}

function parseContent(text) {
    if (!text) return '';
    
    // Parse Product Rich Cards [PRODUCT:id=ID|name=NAME|price=PRICE|image=IMAGE]
    let parsedText = text.replace(/\[PRODUCT:id=(\d+)\|name=([^|]+)\|price=([^|]+)\|image=([^\]]+)\]/gi, function(match, id, name, price, image) {
        let finalImg = image.trim();
        if (!/^https?:\/\//i.test(finalImg) && !/^\//.test(finalImg)) {
            finalImg = '<?= SITE_URL ?>/' + finalImg;
        }
        return `
        <div class="product-chat-card bg-white border border-slate-200 rounded-xl p-3 mt-2 flex flex-col gap-2 shadow-sm max-w-[280px]">
            <div class="flex gap-2.5 items-center">
                <img src="${finalImg}" class="w-12 h-12 object-contain rounded-lg bg-slate-50 border border-slate-100 p-0.5 shrink-0" alt="${name}">
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-slate-800 text-[12px] leading-tight line-clamp-2">${name}</h4>
                    <div class="text-rose-600 font-extrabold text-[13px] mt-0.5">${price}</div>
                </div>
            </div>
            <div class="flex gap-1.5 w-full mt-1">
                <a href="<?= SITE_URL ?>/product.php?id=${id}" class="flex-1 text-center py-1.5 px-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-[11px] transition-colors" target="_blank">Chi tiết</a>
                <button onclick="buyNowFromChat(${id}, this)" class="flex-1 text-center py-1.5 px-2 bg-gradient-to-r from-red-600 to-rose-600 hover:opacity-90 text-white font-bold rounded-lg text-[11px] transition-opacity shadow-sm flex items-center justify-center gap-0.5">
                    <span class="material-symbols-outlined text-[12px] font-variation-normal">shopping_cart</span>Mua ngay
                </button>
            </div>
        </div>`;
    });

    // Parse Markdown links [Text](URL)
    parsedText = parsedText.replace(/\[([^\]]+)\]\(([^)]+)\)/g, function(match, label, url) {
        let finalUrl = url;
        if (!/^https?:\/\//i.test(url) && !/^\//.test(url)) {
            finalUrl = '<?= SITE_URL ?>/' + url;
        }
        return `<a href="${finalUrl}" class="text-blue-600 hover:text-blue-800 font-semibold underline inline-flex items-center" target="_blank">${label}<span class="material-symbols-outlined text-[13px] ml-0.5" style="font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20">open_in_new</span></a>`;
    });

    let html = parsedText.replace(/\n/g, '<br>');
    html = html.replace(/\[IMG:(.*?)\]/g, function(match, url) {
        return `<a href="${url}" target="_blank" class="block mt-2"><img src="${url}" class="max-w-full h-auto rounded-lg border border-slate-200 shadow-sm" style="max-height: 150px;" alt="Attached image"></a>`;
    });
    return html;
}

async function buyNowFromChat(productId, btn) {
    if (!productId) return;
    
    // Đổi trạng thái button để báo đang xử lý
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<span class="animate-spin rounded-full h-3 w-3 border-2 border-white border-t-transparent inline-block mr-1"></span>Đang xử lý`;
    
    try {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('qty', 1);
        formData.append('action', 'add');
        
        const res = await fetch('<?= SITE_URL ?>/api/cart.php', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        
        if (data.success) {
            // Chuyển hướng ngay tới trang thanh toán
            window.location.href = '<?= SITE_URL ?>/checkout.php';
        } else {
            alert(data.message || 'Có lỗi xảy ra, vui lòng thử lại.');
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    } catch (e) {
        alert('Không thể kết nối đến hệ thống giỏ hàng.');
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    }
}

function renderInternalMessages(messages) {
    const container = document.getElementById('internal-chat-messages');
    // Remove the empty state message if exists
    const emptyState = container.querySelector('.text-center.text-xs');
    if (emptyState && messages.length > 0) emptyState.remove();
    
    let html = '';
    messages.forEach(msg => {
        const isSelf = (msg.is_admin_reply == 0);
        const content = parseContent(msg.message);
        
        if (isSelf) {
            html += `
            <div class="flex justify-end mb-2">
                <div class="bg-[#e31c25] text-white px-3 py-2 rounded-2xl rounded-tr-sm max-w-[85%] text-[13px] shadow-sm font-medium">
                    ${content}
                </div>
            </div>`;
        } else {
            const isAI = (msg.is_admin_reply == 2);
            if (isAI) {
                html += `
                <div class="flex flex-col mb-2 items-start shrink-0">
                    <span class="text-[10px] text-slate-400 font-bold ml-7 mb-1 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[10px] text-blue-500 font-variation-normal">smart_toy</span>
                        Trợ lý ảo V-Tech
                    </span>
                    <div class="flex gap-1.5 items-start max-w-[85%]">
                        <div class="w-5 h-5 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0 mt-0.5 shadow-sm text-blue-500">
                            <span class="material-symbols-outlined text-[10px]">smart_toy</span>
                        </div>
                        <div class="bg-blue-50 border border-blue-100 text-slate-800 px-3 py-2 rounded-2xl rounded-tl-sm text-[13px] shadow-sm font-medium leading-relaxed">
                            ${content}
                        </div>
                    </div>
                </div>`;
            } else {
                html += `
                <div class="flex justify-start mb-2">
                    <div class="bg-white border border-slate-200 text-slate-800 px-3 py-2 rounded-2xl rounded-tl-sm max-w-[85%] text-[13px] shadow-sm">
                        ${content}
                    </div>
                </div>`;
            }
        }
    });
    
    container.insertAdjacentHTML('beforeend', html);
    container.scrollTop = container.scrollHeight;
}

function showAITypingIndicator() {
    const container = document.getElementById('internal-chat-messages');
    if (document.getElementById('ai-typing-indicator')) return;
    
    const html = `
    <div id="ai-typing-indicator" class="flex flex-col mb-2 items-start shrink-0">
        <span class="text-[10px] text-slate-400 font-bold ml-7 mb-1 flex items-center gap-1">
            <span class="material-symbols-outlined text-[10px] text-blue-500 font-variation-normal">smart_toy</span>
            Trợ lý ảo đang gõ...
        </span>
        <div class="flex gap-1.5 items-start">
            <div class="w-5 h-5 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0 mt-0.5 shadow-sm text-blue-500">
                <span class="material-symbols-outlined text-[10px]">smart_toy</span>
            </div>
            <div class="bg-blue-50 border border-blue-100 px-3 py-2.5 rounded-2xl rounded-tl-sm flex items-center gap-1 shadow-sm">
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full ai-dot-bounce" style="animation-delay: 0ms"></span>
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full ai-dot-bounce" style="animation-delay: 150ms"></span>
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full ai-dot-bounce" style="animation-delay: 300ms"></span>
            </div>
        </div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    container.scrollTop = container.scrollHeight;
}

function hideAITypingIndicator() {
    const el = document.getElementById('ai-typing-indicator');
    if (el) el.remove();
}

function triggerAIImmediately() {
    setTimeout(() => {
        showAITypingIndicator();
        setTimeout(async () => {
            try {
                const res = await fetch('<?= SITE_URL ?>/api/ai_processor.php', { method: 'POST' });
                const data = await res.json();
                if (data.success && data.data) {
                    hideAITypingIndicator();
                    renderInternalMessages([data.data]);
                    internalLastMsgId = data.data.id;
                } else {
                    hideAITypingIndicator();
                }
            } catch (e) {
                hideAITypingIndicator();
            }
        }, 1500);
    }, 500);
}

function startAISmartTimer() {
    if (aiSmartTimer) {
        clearTimeout(aiSmartTimer);
    }
    aiSmartTimer = setTimeout(async () => {
        showAITypingIndicator();
        try {
            const res = await fetch('<?= SITE_URL ?>/api/ai_processor.php', { method: 'POST' });
            const data = await res.json();
            if (data.success && data.data) {
                hideAITypingIndicator();
                renderInternalMessages([data.data]);
                internalLastMsgId = data.data.id;
            } else {
                hideAITypingIndicator();
            }
        } catch (e) {
            hideAITypingIndicator();
        }
    }, 30000);
}

async function sendInternalMessage(e) {
    e.preventDefault();
    const input = document.getElementById('internal-chat-input');
    const message = input.value.trim();
    if (!message) return;
    
    input.value = '';
    
    const container = document.getElementById('internal-chat-messages');
    const tempHtml = `
        <div class="flex justify-end opacity-50 mb-2" id="temp-internal-msg">
            <div class="bg-[#e31c25] text-white px-3 py-2 rounded-2xl rounded-tr-sm max-w-[85%] text-[13px] shadow-sm font-medium">
                ${parseContent(message)}
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', tempHtml);
    container.scrollTop = container.scrollHeight;
    
    try {
        const formData = new FormData();
        formData.append('message', message);
        formData.append('receiver_id', 0); // Gửi tới Admin
        formData.append('is_admin_reply', 0);
        
        await fetch('<?= SITE_URL ?>/api/chat_send.php', { method: 'POST', body: formData });
        
        document.getElementById('temp-internal-msg').remove();
        fetchInternalMessages();
        
        // Kích hoạt phản hồi AI
        if (AI_CHATBOT_STATUS === 'always_on') {
            triggerAIImmediately();
        } else if (AI_CHATBOT_STATUS === 'smart') {
            startAISmartTimer();
        }
    } catch (e) {
        const tempMsg = document.getElementById('temp-internal-msg');
        if (tempMsg) {
            tempMsg.classList.remove('opacity-50');
            tempMsg.classList.add('bg-red-500');
        }
    }
}
<?php endif; ?>
</script>

<?php endif; // !$__isAdmin ?>

</body>
</html>
