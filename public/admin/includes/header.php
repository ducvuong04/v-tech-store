<?php
ob_start();
require_once __DIR__ . '/../../../app/Core/config.php';
require_once __DIR__ . '/../../../app/Core/functions.php';
require_once __DIR__ . '/../../../app/Core/auth.php';

// Kiểm tra quyền cơ bản để vào Admin
requireLogin('admin/index.php');

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Tự động phân quyền dựa trên trang hiện tại
$permissionMap = [
    'news' => 'posts', 'news_form' => 'posts', 'news_categories' => 'posts', 'news_category_form' => 'posts',
    'slides' => 'interface', 'slide_form' => 'interface', 'banner_form' => 'interface', 'footer_settings' => 'interface',
    'orders' => 'orders', 'invoice' => 'orders', 'warranties' => 'orders', 'warranty_form' => 'orders',
    'products' => 'products', 'product_form' => 'products', 'categories' => 'products', 'category_form' => 'products', 'brands' => 'products', 'brand_form' => 'products',
    'inventory' => 'products', 'inventory_inbound' => 'products', 'inventory_adjust' => 'products', 'inventory_logs' => 'products',
    'flash_sales' => 'marketing', 'flash_sale_edit' => 'marketing', 'vouchers' => 'marketing', 'voucher_form' => 'marketing',
    'users' => 'users', 'user_form' => 'users', 'user_permissions' => 'users',
    'interactions' => 'interactions', 'admin_chat' => 'interactions', 'ai_chatbot' => 'interactions', 'contacts' => 'interactions',
];

if (isset($permissionMap[$currentPage])) {
    requirePermission($permissionMap[$currentPage]);
} else {
    // Trang index hoặc trang không map module
    requireAdmin();
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= $pageTitle ?? 'Admin Dashboard | V-Tech' ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

<!-- SIDEBAR -->
<aside class="w-64 bg-slate-900 text-slate-300 flex flex-col transition-all duration-300 shrink-0">
    <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-950">
        <a href="<?= SITE_URL ?>/index.php" class="text-2xl font-black text-white hover:text-red-400 transition-colors">V-TECH <span class="text-xs font-normal text-slate-400 ml-1">ADMIN</span></a>
    </div>
    
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
        <p class="px-2 text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Quản lý</p>
        
        <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'index' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">dashboard</span> Tổng quan
        </a>

        <?php if (hasPermission('posts')): ?>
        <p class="px-2 text-xs font-bold uppercase tracking-wider text-slate-500 mt-6 mb-2">Nội dung</p>
        <a href="news.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['news', 'news_form']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">article</span> Bài viết (Tin tức)
        </a>
        <a href="news_categories.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['news_categories', 'news_category_form']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">category</span> Danh mục Tin tức
        </a>
        <?php endif; ?>

        <?php if (hasPermission('interface')): ?>
        <p class="px-2 text-xs font-bold uppercase tracking-wider text-slate-500 mt-6 mb-2">Giao diện</p>
        <a href="slides.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['slides', 'slide_form', 'banner_form']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">view_carousel</span> Quản lý Slide
        </a>
        <a href="footer_settings.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'footer_settings' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">vertical_align_bottom</span> Chân trang
        </a>
        <?php endif; ?>

        <?php if (hasPermission('orders')): ?>
        <a href="orders.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'orders' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white mt-6' ?>">
            <span class="material-symbols-outlined">shopping_cart</span> Đơn hàng
        </a>
        <a href="warranties.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'warranties' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">home_repair_service</span> Bảo hành
        </a>
        <?php endif; ?>

        <?php if (hasPermission('products')): ?>
        <a href="products.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'products' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">inventory_2</span> Sản phẩm
        </a>
        <a href="brands.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['brands', 'brand_form']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">stars</span> Thương hiệu
        </a>
        <a href="inventory.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['inventory', 'inventory_inbound', 'inventory_adjust', 'inventory_logs']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">warehouse</span> Kho hàng
        </a>
        <?php endif; ?>

        <?php if (hasPermission('marketing')): ?>
        <a href="flash_sales.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['flash_sales', 'flash_sale_edit']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">bolt</span> Flash Sale
        </a>
        <a href="vouchers.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= in_array($currentPage, ['vouchers', 'voucher_form']) ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">confirmation_number</span> Voucher
        </a>
        <?php endif; ?>

        <?php if (hasPermission('users')): ?>
        <a href="users.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'users' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">group</span> Phân quyền & User
        </a>
        <?php endif; ?>

        <?php if (hasPermission('interactions')): ?>
        <a href="interactions.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'interactions' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">forum</span> Tương tác & CSKH
        </a>
        <a href="admin_chat.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'admin_chat' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">chat</span> Live Chat
            <span id="admin-chat-badge" class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span>
        </a>
        <a href="ai_chatbot.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'ai_chatbot' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">smart_toy</span> AI Chatbot
        </a>
        <a href="contacts.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors <?= $currentPage === 'contacts' ? 'bg-red-600 text-white font-medium' : 'hover:bg-slate-800 hover:text-white' ?>">
            <span class="material-symbols-outlined">contact_mail</span> Quản lý Liên hệ
            <span id="contact-badge" class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- JS for Chat Badge & Contact Badge Polling -->
    <script>
        function updateChatBadge() {
            fetch('<?= SITE_URL ?>/api/chat_unread_count.php')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.getElementById('admin-chat-badge');
                        if (data.data > 0) {
                            badge.textContent = data.data;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }
                    }
                }).catch(e => {});
        }
        function updateContactBadge() {
            fetch('<?= SITE_URL ?>/api/contact_new_count.php')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('contact-badge');
                    if (badge && data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('hidden');
                    } else if (badge) {
                        badge.classList.add('hidden');
                    }
                }).catch(e => {});
        }
        document.addEventListener('DOMContentLoaded', () => {
            updateChatBadge();
            updateContactBadge();
            setInterval(updateChatBadge, 5000);
            setInterval(updateContactBadge, 30000);
        });
    </script>

    <div class="p-4 border-t border-slate-800">
        <a href="<?= SITE_URL ?>/index.php" class="flex items-center justify-center gap-2 w-full py-2 bg-slate-800 rounded-lg hover:bg-slate-700 transition-colors text-sm font-medium">
            <span class="material-symbols-outlined text-sm">open_in_new</span> Xem Website
        </a>
    </div>
</aside>

<!-- MAIN CONTENT WRAPPER -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
        <div class="flex items-center gap-4">
            <h1 class="text-xl font-bold text-slate-800"><?= $pageTitle ?? 'Dashboard' ?></h1>
        </div>
        <div class="flex items-center gap-4">
            <?php $user = currentUser(); ?>
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium hidden sm:block"><?= e($user['name']) ?></span>
                <div class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center font-bold text-sm overflow-hidden">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= SITE_URL . '/' . e($user['avatar']) ?>" class="w-full h-full object-cover" alt="Avatar" />
                    <?php else: ?>
                        <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- CONTENT AREA -->
    <main class="flex-1 overflow-y-auto p-6 bg-slate-50 relative">
        <?php $flash = getFlash(); if ($flash): ?>
        <div id="flash-msg" class="mb-6 px-4 py-3 rounded-xl shadow-sm text-sm font-bold <?= $flash['type'] === 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200' ?>">
            <?= e($flash['message']) ?>
        </div>
        <script>setTimeout(() => { const el = document.getElementById('flash-msg'); if(el) el.style.display='none'; }, 3000);</script>
        <?php endif; ?>
