<?php
// admin/footer_settings.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Footer.php';

// Auth checks are done in header.php, but double check
requireLogin('admin/index.php');
requirePermission('interface');

// Handle Newsletter Export CSV
if (get('action') === 'export_newsletter') {
    $emails = Footer::getNewsletters();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=newsletters_' . date('Ymd_His') . '.csv');
    $output = fopen('php://output', 'w');
    // Add UTF-8 BOM for Excel compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, ['ID', 'Email', 'Ngày đăng ký']);
    foreach ($emails as $row) {
        fputcsv($output, [$row['id'], $row['email'], $row['created_at']]);
    }
    fclose($output);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');

    if ($action === 'save_footer') {
        // Collect form data
        $brand_name = post('brand_name');
        $slogan = post('slogan');
        $hotline = post('hotline');
        $support_hours = post('support_hours');
        
        $company_name = post('company_name');
        $company_address = post('company_address');
        $company_email = post('company_email');
        $company_gcn = post('company_gcn');
        
        $dmca_enabled = (int)post('dmca_enabled', 0);
        $dmca_badge_url = post('dmca_badge_url');
        if (!empty($_FILES['dmca_badge_file']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/badges/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $filename = time() . '_dmca_' . basename($_FILES['dmca_badge_file']['name']);
            if (move_uploaded_file($_FILES['dmca_badge_file']['tmp_name'], $uploadDir . $filename)) {
                $dmca_badge_url = SITE_URL . '/uploads/badges/' . $filename;
            }
        }
        $dmca_href = post('dmca_href');
        
        $bct_enabled = (int)post('bct_enabled', 0);
        $bct_badge_url = post('bct_badge_url');
        if (!empty($_FILES['bct_badge_file']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/badges/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $filename = time() . '_bct_' . basename($_FILES['bct_badge_file']['name']);
            if (move_uploaded_file($_FILES['bct_badge_file']['tmp_name'], $uploadDir . $filename)) {
                $bct_badge_url = SITE_URL . '/uploads/badges/' . $filename;
            }
        }
        $bct_href = post('bct_href');

        $uploadFooterLogo = function($fileArray, $index) {
            if (isset($fileArray['error'][$index]) && $fileArray['error'][$index] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../uploads/footer/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $filename = time() . '_' . rand(1000,9999) . '_' . basename($fileArray['name'][$index]);
                if (move_uploaded_file($fileArray['tmp_name'][$index], $uploadDir . $filename)) {
                    return SITE_URL . '/uploads/footer/' . $filename;
                }
            }
            return null;
        };

        $socialsRaw = $_POST['social_links'] ?? [];
        $social_links = [];
        $sortIdx = 1;
        foreach ($socialsRaw as $origIdx => $s) {
            if (empty($s['name']) || empty($s['url'])) continue;
            
            $uploadedLogo = $uploadFooterLogo($_FILES['social_logo_files'] ?? [], $origIdx);
            $logoUrl = $uploadedLogo ?: trim($s['logo'] ?? '');

            $social_links[] = [
                'name' => trim($s['name']),
                'url' => trim($s['url']),
                'icon' => trim($s['icon'] ?? ''),
                'color' => trim($s['color'] ?? ''),
                'logo' => $logoUrl,
                'sort' => $sortIdx++
            ];
        }

        // Policy links logic
        $policiesRaw = $_POST['policy_links'] ?? [];
        $policy_links = [];
        $sortIdx = 1;
        foreach ($policiesRaw as $p) {
            if (empty($p['label'])) continue;
            $policy_links[] = [
                'id' => $sortIdx,
                'label' => trim($p['label']),
                'url' => trim($p['url']),
                'icon' => trim($p['icon']),
                'sort' => $sortIdx
            ];
            $sortIdx++;
        }

        // Payments and Shipping
        $paymentsRaw = $_POST['payment_methods'] ?? [];
        $payment_methods = [];
        $sortIdx = 1;
        foreach ($paymentsRaw as $origIdx => $p) {
            if (empty($p['name'])) continue;
            
            $uploadedLogo = $uploadFooterLogo($_FILES['payment_logo_files'] ?? [], $origIdx);
            $logoUrl = $uploadedLogo ?: trim($p['logo'] ?? '');

            $payment_methods[] = [
                'name' => trim($p['name']),
                'color' => trim($p['color'] ?? ''),
                'logo' => $logoUrl,
                'sort' => $sortIdx++
            ];
        }

        $shippingRaw = $_POST['shipping_partners'] ?? [];
        $shipping_partners = [];
        $sortIdx = 1;
        foreach ($shippingRaw as $origIdx => $s) {
            if (empty($s['name'])) continue;
            
            $uploadedLogo = $uploadFooterLogo($_FILES['shipping_logo_files'] ?? [], $origIdx);
            $logoUrl = $uploadedLogo ?: trim($s['logo'] ?? '');

            $shipping_partners[] = [
                'name' => trim($s['name']),
                'color' => trim($s['color'] ?? ''),
                'logo' => $logoUrl,
                'sort' => $sortIdx++
            ];
        }

        $copyright_year = post('copyright_year');
        $copyright_text = post('copyright_text');

        // Save settings to DB & Refresh cache
        Footer::saveSettings([
            'brand_name' => $brand_name,
            'slogan' => $slogan,
            'hotline' => $hotline,
            'support_hours' => $support_hours,
            'company_name' => $company_name,
            'company_address' => $company_address,
            'company_email' => $company_email,
            'company_gcn' => $company_gcn,
            'dmca_enabled' => $dmca_enabled,
            'dmca_badge_url' => $dmca_badge_url,
            'dmca_href' => $dmca_href,
            'bct_enabled' => $bct_enabled,
            'bct_badge_url' => $bct_badge_url,
            'bct_href' => $bct_href,
            'social_links' => $social_links,
            'policy_links' => $policy_links,
            'payment_methods' => $payment_methods,
            'shipping_partners' => $shipping_partners,
            'copyright_year' => $copyright_year,
            'copyright_text' => $copyright_text
        ]);

        setFlash('success', 'Cấu hình chân trang đã được lưu và làm mới cache thành công!');
        redirect('footer_settings.php?tab=' . post('active_tab', 'general'));
    }

    if ($action === 'delete_newsletter') {
        $nid = (int)post('newsletter_id');
        Footer::deleteNewsletter($nid);
        setFlash('success', 'Đã xóa email khỏi danh sách nhận tin!');
        redirect('footer_settings.php?tab=newsletter');
    }
}

$settings = Footer::getSettings();
$newsletters = Footer::getNewsletters();
$activeTab = get('tab', 'general');

$pageTitle = 'Quản Lý Chân Trang | Admin';
$currentPage = 'footer_settings';
require_once __DIR__ . '/includes/header.php';
?>

<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Quản lý Chân Trang</h2>
            <p class="text-sm text-slate-500">Thiết lập thông tin thương hiệu, chính sách dịch vụ, cổng thanh toán và đối tác vận chuyển ở footer.</p>
        </div>
    </div>

    <!-- TABS NAVIGATION -->
    <div class="flex border-b border-slate-200 bg-white rounded-t-2xl px-6 pt-2">
        <a href="?tab=general" class="px-6 py-3 font-bold text-sm border-b-2 transition-all flex items-center gap-2 <?= $activeTab === 'general' ? 'border-red-600 text-red-600' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
            <span class="material-symbols-outlined text-[20px]">info</span> Thông tin chung & Đối tác
        </a>
        <a href="?tab=policies" class="px-6 py-3 font-bold text-sm border-b-2 transition-all flex items-center gap-2 <?= $activeTab === 'policies' ? 'border-red-600 text-red-600' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
            <span class="material-symbols-outlined text-[20px]">link</span> Chính sách & Mạng xã hội
        </a>
        <a href="?tab=newsletter" class="px-6 py-3 font-bold text-sm border-b-2 transition-all flex items-center gap-2 <?= $activeTab === 'newsletter' ? 'border-red-600 text-red-600' : 'border-transparent text-slate-500 hover:text-slate-800' ?>">
            <span class="material-symbols-outlined text-[20px]">mail</span> Đăng ký nhận tin (<?= count($newsletters) ?>)
        </a>
    </div>

    <!-- FORM CONFIGURATION -->
    <?php if ($activeTab !== 'newsletter'): ?>
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="action" value="save_footer"/>
        <input type="hidden" name="active_tab" value="<?= e($activeTab) ?>"/>

        <?php if ($activeTab === 'general'): ?>
        <!-- TAB 1: GENERAL INFO & PARTNERS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left & Middle: Brand, Company Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Thông tin thương hiệu & Hotline -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                        <span class="material-symbols-outlined text-red-500">storefront</span> 1. Thương hiệu & Hotline (Khối trái)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Tên thương hiệu</label>
                            <input type="text" name="brand_name" required value="<?= e($settings['brand_name'] ?? 'V-Tech') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Slogan / Mô tả ngắn</label>
                            <textarea name="slogan" required rows="1" 
                                      class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"><?= e($settings['slogan'] ?? '') ?></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Hotline hỗ trợ</label>
                            <input type="text" name="hotline" required value="<?= e($settings['hotline'] ?? '1900 1234') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Giờ trực hỗ trợ</label>
                            <input type="text" name="support_hours" required value="<?= e($settings['support_hours'] ?? '8:00 - 22:00') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                    </div>
                </div>

                <!-- Thông tin doanh nghiệp & Pháp lý -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                        <span class="material-symbols-outlined text-red-500">business</span> 2. Thông tin pháp lý công ty
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Tên công ty đầy đủ</label>
                            <input type="text" name="company_name" required value="<?= e($settings['company_name'] ?? '') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Địa chỉ công ty</label>
                            <input type="text" name="company_address" required value="<?= e($settings['company_address'] ?? '') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Email hỗ trợ khách hàng</label>
                                <input type="email" name="company_email" required value="<?= e($settings['company_email'] ?? '') ?>" 
                                       class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Giấy chứng nhận ĐKDN (GCNĐKDN)</label>
                                <input type="text" name="company_gcn" required value="<?= e($settings['company_gcn'] ?? '') ?>" 
                                       class="w-full border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-red-500 focus:border-red-500"/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tích hợp Chứng nhận Badges -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-6">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                        <span class="material-symbols-outlined text-red-500">verified_user</span> 3. Huy chương & Chứng nhận pháp lý
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- DMCA Badge -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="font-bold text-slate-800 text-sm">Huy hiệu DMCA Protected</label>
                                <input type="checkbox" name="dmca_enabled" value="1" <?= ($settings['dmca_enabled'] ?? 0) ? 'checked' : '' ?> 
                                       class="w-5 h-5 text-red-600 rounded focus:ring-red-500 border-slate-300"/>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Đường dẫn logo ảnh (Hoặc tải lên)</label>
                                <div class="space-y-2">
                                    <input type="text" name="dmca_badge_url" value="<?= e($settings['dmca_badge_url'] ?? '') ?>" placeholder="Nhập đường dẫn URL ảnh..."
                                           class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-red-500 focus:border-red-500"/>
                                    <input type="file" name="dmca_badge_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition"/>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Đường dẫn liên kết (Link href)</label>
                                <input type="text" name="dmca_href" value="<?= e($settings['dmca_href'] ?? '') ?>" 
                                       class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-red-500 focus:border-red-500"/>
                            </div>
                        </div>

                        <!-- Bo Cong Thuong -->
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                            <div class="flex items-center justify-between">
                                <label class="font-bold text-slate-800 text-sm">Huy hiệu Bộ Công Thương</label>
                                <input type="checkbox" name="bct_enabled" value="1" <?= ($settings['bct_enabled'] ?? 0) ? 'checked' : '' ?> 
                                       class="w-5 h-5 text-red-600 rounded focus:ring-red-500 border-slate-300"/>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Đường dẫn logo ảnh (Hoặc tải lên)</label>
                                <div class="space-y-2">
                                    <input type="text" name="bct_badge_url" value="<?= e($settings['bct_badge_url'] ?? '') ?>" placeholder="Nhập đường dẫn URL ảnh..."
                                           class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-red-500 focus:border-red-500"/>
                                    <input type="file" name="bct_badge_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition"/>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Đường dẫn liên kết (Link href)</label>
                                <input type="text" name="bct_href" value="<?= e($settings['bct_href'] ?? '') ?>" 
                                       class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-red-500 focus:border-red-500"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Partners, Copyright & Submit Button -->
            <div class="space-y-6">
                <!-- Cổng thanh toán -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                            <span class="material-symbols-outlined text-red-500">payments</span> 4. Cổng thanh toán hiển thị
                        </h3>
                        <button type="button" onclick="addPaymentRow()" class="text-xs font-bold text-red-600 hover:text-red-700 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg border border-red-200 transition">
                            <span class="material-symbols-outlined text-[16px]">add</span> Thêm
                        </button>
                    </div>
                    <div class="space-y-3" id="payment-methods-container">
                        <?php 
                        $payments = $settings['payment_methods'] ?? [];
                        usort($payments, function($a, $b) {
                            return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0);
                        });
                        $idx = 0;
                        foreach ($payments as $p):
                        ?>
                        <div class="payment-row flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200 relative group transition hover:border-slate-300">
                            <div class="flex-1 space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn</label>
                                        <input type="text" name="payment_methods[<?= $idx ?>][name]" required value="<?= e($p['name'] ?? '') ?>" placeholder="VD: VISA" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu chữ (Class/Hex)</label>
                                        <input type="text" name="payment_methods[<?= $idx ?>][color]" value="<?= e($p['color'] ?? '') ?>" placeholder="VD: text-blue-900 hoặc #1e3a8a" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên)</label>
                                    <div class="space-y-1">
                                        <input type="text" name="payment_methods[<?= $idx ?>][logo]" value="<?= e($p['logo'] ?? '') ?>" placeholder="VD: /uploads/icons/visa.png hoặc URL ảnh bất kỳ" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                        <input type="file" name="payment_logo_files[<?= $idx ?>]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1 items-center justify-center border-l border-slate-200 pl-2">
                                <button type="button" onclick="movePaymentRowUp(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_less</span></button>
                                <button type="button" onclick="movePaymentRowDown(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_more</span></button>
                                <button type="button" onclick="removePaymentRow(this)" class="text-red-400 hover:text-red-600"><span class="material-symbols-outlined text-[14px]">close</span></button>
                            </div>
                        </div>
                        <?php $idx++; endforeach; ?>
                        
                        <?php if (empty($payments)): ?>
                        <div class="text-center py-4 text-slate-400 text-xs">Chưa có phương thức thanh toán.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Đối tác vận chuyển -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                            <span class="material-symbols-outlined text-red-500">local_shipping</span> 5. Đối tác vận chuyển
                        </h3>
                        <button type="button" onclick="addShippingRow()" class="text-xs font-bold text-red-600 hover:text-red-700 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg border border-red-200 transition">
                            <span class="material-symbols-outlined text-[16px]">add</span> Thêm
                        </button>
                    </div>
                    <div class="space-y-3" id="shipping-partners-container">
                        <?php 
                        $shippings = $settings['shipping_partners'] ?? [];
                        usort($shippings, function($a, $b) {
                            return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0);
                        });
                        $idx = 0;
                        foreach ($shippings as $p):
                        ?>
                        <div class="shipping-row flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200 relative group transition hover:border-slate-300">
                            <div class="flex-1 space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn</label>
                                        <input type="text" name="shipping_partners[<?= $idx ?>][name]" required value="<?= e($p['name'] ?? '') ?>" placeholder="VD: Giao Hàng Nhanh" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu chữ (Class/Hex)</label>
                                        <input type="text" name="shipping_partners[<?= $idx ?>][color]" value="<?= e($p['color'] ?? '') ?>" placeholder="VD: text-orange-600 hoặc #ea580c" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên)</label>
                                    <div class="space-y-1">
                                        <input type="text" name="shipping_partners[<?= $idx ?>][logo]" value="<?= e($p['logo'] ?? '') ?>" placeholder="VD: /uploads/icons/ghn.png hoặc URL ảnh bất kỳ" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                        <input type="file" name="shipping_logo_files[<?= $idx ?>]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1 items-center justify-center border-l border-slate-200 pl-2">
                                <button type="button" onclick="moveShippingRowUp(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_less</span></button>
                                <button type="button" onclick="moveShippingRowDown(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_more</span></button>
                                <button type="button" onclick="removeShippingRow(this)" class="text-red-400 hover:text-red-600"><span class="material-symbols-outlined text-[14px]">close</span></button>
                            </div>
                        </div>
                        <?php $idx++; endforeach; ?>
                        
                        <?php if (empty($shippings)): ?>
                        <div class="text-center py-4 text-slate-400 text-xs">Chưa có đối tác vận chuyển.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Bản quyền & thiết kế -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                        <span class="material-symbols-outlined text-red-500">copyright</span> 6. Bản quyền & Meta
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Năm bản quyền</label>
                            <input type="text" name="copyright_year" required value="<?= e($settings['copyright_year'] ?? date('Y')) ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-500 mb-2">Dòng chữ Meta thiết kế</label>
                            <input type="text" name="copyright_text" required value="<?= e($settings['copyright_text'] ?? 'Designed with ♥ in Vietnam') ?>" 
                                   class="w-full border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500"/>
                        </div>
                    </div>
                </div>

                <!-- Nút lưu cấu hình -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">save</span> Lưu Cấu Hình
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($activeTab === 'policies'): ?>
        <!-- TAB 2: POLICIES & SOCIAL LINKS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left & Middle: Policies Link CRUD -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                            <span class="material-symbols-outlined text-red-500">article</span> 1. Chính sách dịch vụ (Cột 1)
                        </h3>
                        <button type="button" onclick="addPolicyLinkRow()" class="text-xs font-bold text-red-600 hover:text-red-700 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg border border-red-200 transition">
                            <span class="material-symbols-outlined text-[16px]">add</span> Thêm liên kết
                        </button>
                    </div>

                    <!-- List of Policy Links -->
                    <div class="space-y-3" id="policy-links-container">
                        <?php 
                        $policies = $settings['policy_links'] ?? [];
                        // Sort by sort index
                        usort($policies, function($a, $b) {
                            return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0);
                        });
                        $idx = 0;
                        foreach ($policies as $p):
                        ?>
                        <div class="policy-row flex flex-col md:flex-row items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200 relative group transition hover:border-slate-300">
                            <!-- Icon Select -->
                            <div class="w-full md:w-36">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Icon</label>
                                <select name="policy_links[<?= $idx ?>][icon]" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs">
                                    <?php 
                                    $icons = ['verified' => 'verified (Tích xanh)', 'swap_horiz' => 'swap_horiz (Mũi tên đổi trả)', 'local_shipping' => 'local_shipping (Xe tải)', 'security' => 'security (Khiên bảo mật)', 'help' => 'help (Dấu hỏi chấm)', 'info' => 'info (Thông tin)', 'link' => 'link (Liên kết thường)'];
                                    foreach ($icons as $ikey => $ilabel):
                                    ?>
                                    <option value="<?= $ikey ?>" <?= ($p['icon'] ?? 'link') === $ikey ? 'selected' : '' ?>><?= $ilabel ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Label -->
                            <div class="w-full flex-1">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn (Label)</label>
                                <input type="text" name="policy_links[<?= $idx ?>][label]" required value="<?= e($p['label']) ?>" placeholder="VD: Chính sách giao hàng"
                                       class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs"/>
                            </div>

                            <!-- URL -->
                            <div class="w-full flex-1">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn (URL)</label>
                                <input type="text" name="policy_links[<?= $idx ?>][url]" required value="<?= e($p['url']) ?>" placeholder="VD: /chinh-sach-giao-hang.php"
                                       class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs"/>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-1.5 mt-4 md:mt-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-200 w-full md:w-auto justify-end">
                                <button type="button" onclick="moveRowUp(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Di chuyển lên">
                                    <span class="material-symbols-outlined text-[20px]">keyboard_arrow_up</span>
                                </button>
                                <button type="button" onclick="moveRowDown(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Di chuyển xuống">
                                    <span class="material-symbols-outlined text-[20px]">keyboard_arrow_down</span>
                                </button>
                                <button type="button" onclick="removePolicyRow(this)" class="p-1 hover:bg-red-100 text-red-600 rounded transition" title="Xóa liên kết">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </div>
                        </div>
                        <?php $idx++; endforeach; ?>

                        <?php if (empty($policies)): ?>
                        <div id="no-policies-placeholder" class="text-center py-8 text-slate-400 text-sm">
                            Chưa cấu hình liên kết chính sách dịch vụ nào. Hãy bấm "Thêm liên kết" để bắt đầu.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Social Links -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 text-base">
                            <span class="material-symbols-outlined text-red-500">share</span> 2. Đường dẫn Mạng xã hội
                        </h3>
                        <button type="button" onclick="addSocialRow()" class="text-xs font-bold text-red-600 hover:text-red-700 flex items-center gap-1 bg-red-50 px-3 py-1.5 rounded-lg border border-red-200 transition">
                            <span class="material-symbols-outlined text-[16px]">add</span> Thêm
                        </button>
                    </div>
                    <p class="text-xs text-slate-400">Thêm các liên kết mạng xã hội của cửa hàng. Có thể tùy chỉnh màu nền và icon.</p>
                    
                    <div class="space-y-3" id="social-links-container">
                        <?php 
                        $socials = $settings['social_links'] ?? [];
                        // Sort by sort index
                        usort($socials, function($a, $b) {
                            return ($a['sort'] ?? 0) <=> ($b['sort'] ?? 0);
                        });
                        $idx = 0;
                        foreach ($socials as $s):
                        ?>
                        <div class="social-row bg-slate-50 p-3 rounded-xl border border-slate-200 relative group transition hover:border-slate-300">
                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nền tảng</label>
                                    <input type="text" name="social_links[<?= $idx ?>][name]" required value="<?= e($s['name'] ?? '') ?>" placeholder="VD: Facebook" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Mã Icon (chữ thường)</label>
                                    <input type="text" name="social_links[<?= $idx ?>][icon]" required value="<?= e($s['icon'] ?? '') ?>" placeholder="VD: fb, yt, tt, ig" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu nền (Hex/Class)</label>
                                    <input type="text" name="social_links[<?= $idx ?>][color]" value="<?= e($s['color'] ?? '') ?>" placeholder="VD: #1877F2 hoặc bg-blue-600" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn URL</label>
                                    <input type="text" name="social_links[<?= $idx ?>][url]" required value="<?= e($s['url'] ?? '') ?>" placeholder="VD: https://facebook.com/vtech" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên - Ghi đè Icon)</label>
                                <div class="space-y-1">
                                    <input type="text" name="social_links[<?= $idx ?>][logo]" value="<?= e($s['logo'] ?? '') ?>" placeholder="VD: /uploads/icons/fb.png hoặc URL ảnh" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                                    <input type="file" name="social_logo_files[<?= $idx ?>]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
                                </div>
                            </div>
                            <div class="flex justify-end items-center gap-1.5 border-t border-slate-200 pt-2">
                                <button type="button" onclick="moveSocialRowUp(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Lên"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_up</span></button>
                                <button type="button" onclick="moveSocialRowDown(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Xuống"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span></button>
                                <button type="button" onclick="removeSocialRow(this)" class="p-1 hover:bg-red-100 text-red-600 rounded transition" title="Xóa"><span class="material-symbols-outlined text-[16px]">delete</span></button>
                            </div>
                        </div>
                        <?php $idx++; endforeach; ?>
                        
                        <?php if (empty($socials)): ?>
                        <div id="no-socials-placeholder" class="text-center py-4 text-slate-400 text-xs">Chưa có liên kết MXH nào.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Nút lưu cấu hình -->
                <div class="flex justify-end pt-2">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">save</span> Lưu Cấu Hình
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </form>
    <?php endif; ?>

    <?php if ($activeTab === 'newsletter'): ?>
    <!-- TAB 3: NEWSLETTERS TABLE & ACTIONS -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Danh sách khách hàng đăng ký nhận tin</h3>
                <p class="text-xs text-slate-500">Nhận diện email đăng ký từ ô "Đăng ký nhận tin khuyến mãi" ở chân trang chủ.</p>
            </div>
            <a href="?action=export_newsletter" class="bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2 self-start sm:self-auto">
                <span class="material-symbols-outlined text-[18px]">download</span> Xuất danh sách (CSV)
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-3 font-medium">STT</th>
                        <th class="px-6 py-3 font-medium">Email của khách</th>
                        <th class="px-6 py-3 font-medium">Ngày đăng ký</th>
                        <th class="px-6 py-3 font-medium text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php 
                    $no = 1;
                    foreach ($newsletters as $row): 
                    ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-500 font-bold"><?= $no++ ?></td>
                        <td class="px-6 py-4 font-semibold text-slate-800"><?= e($row['email']) ?></td>
                        <td class="px-6 py-4 text-slate-500"><?= date('d/m/Y H:i:s', strtotime($row['created_at'])) ?></td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa email này?');" class="inline">
                                <input type="hidden" name="action" value="delete_newsletter"/>
                                <input type="hidden" name="newsletter_id" value="<?= $row['id'] ?>"/>
                                <button type="submit" class="text-red-500 hover:text-red-700 material-symbols-outlined text-lg">delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($newsletters)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">Chưa có ai đăng ký nhận tin khuyến mãi.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Template & Script for Dynamic policy addition -->
<script>
let policyIdx = <?= isset($policies) ? count($policies) : 0 ?>;

function addPolicyLinkRow() {
    // Hide placeholder
    const placeholder = document.getElementById('no-policies-placeholder');
    if (placeholder) placeholder.style.display = 'none';

    const container = document.getElementById('policy-links-container');
    const div = document.createElement('div');
    div.className = 'policy-row flex flex-col md:flex-row items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200 relative group transition hover:border-slate-300';
    div.innerHTML = `
        <div class="w-full md:w-36">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Icon</label>
            <select name="policy_links[${policyIdx}][icon]" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs">
                <option value="link">link (Liên kết thường)</option>
                <option value="verified">verified (Tích xanh)</option>
                <option value="swap_horiz">swap_horiz (Mũi tên đổi trả)</option>
                <option value="local_shipping">local_shipping (Xe tải)</option>
                <option value="security">security (Khiên bảo mật)</option>
                <option value="help">help (Dấu hỏi chấm)</option>
                <option value="info">info (Thông tin)</option>
            </select>
        </div>
        <div class="w-full flex-1">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn (Label)</label>
            <input type="text" name="policy_links[${policyIdx}][label]" required value="" placeholder="VD: Chính sách giao hàng"
                   class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs"/>
        </div>
        <div class="w-full flex-1">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn (URL)</label>
            <input type="text" name="policy_links[${policyIdx}][url]" required value="#" placeholder="VD: /chinh-sach-giao-hang.php"
                   class="w-full border-slate-200 rounded-lg px-3 py-1.5 text-xs"/>
        </div>
        <div class="flex items-center gap-1.5 mt-4 md:mt-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-200 w-full md:w-auto justify-end">
            <button type="button" onclick="moveRowUp(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Di chuyển lên">
                <span class="material-symbols-outlined text-[20px]">keyboard_arrow_up</span>
            </button>
            <button type="button" onclick="moveRowDown(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Di chuyển xuống">
                <span class="material-symbols-outlined text-[20px]">keyboard_arrow_down</span>
            </button>
            <button type="button" onclick="removePolicyRow(this)" class="p-1 hover:bg-red-100 text-red-600 rounded transition" title="Xóa liên kết">
                <span class="material-symbols-outlined text-[20px]">delete</span>
            </button>
        </div>
    `;
    container.appendChild(div);
    policyIdx++;
    reindexRows();
}

function removePolicyRow(btn) {
    const row = btn.closest('.policy-row');
    if (row) {
        row.remove();
        reindexRows();
    }
}

function moveRowUp(btn) {
    const row = btn.closest('.policy-row');
    if (row && row.previousElementSibling && row.previousElementSibling.classList.contains('policy-row')) {
        row.parentNode.insertBefore(row, row.previousElementSibling);
        reindexRows();
    }
}

function moveRowDown(btn) {
    const row = btn.closest('.policy-row');
    if (row && row.nextElementSibling && row.nextElementSibling.classList.contains('policy-row')) {
        row.parentNode.insertBefore(row.nextElementSibling, row);
        reindexRows();
    }
}

function reindexRows() {
    const rows = document.querySelectorAll('.policy-row');
    rows.forEach((row, idx) => {
        const iconSelect = row.querySelector('select[name*="[icon]"]');
        const labelInput = row.querySelector('input[name*="[label]"]');
        const urlInput = row.querySelector('input[name*="[url]"]');
        
        if (iconSelect) iconSelect.name = `policy_links[${idx}][icon]`;
        if (labelInput) labelInput.name = `policy_links[${idx}][label]`;
        if (urlInput) urlInput.name = `policy_links[${idx}][url]`;
    });

    const placeholder = document.getElementById('no-policies-placeholder');
    if (placeholder) {
        placeholder.style.display = rows.length === 0 ? 'block' : 'none';
    }
}

// Social Links JS
let socialIdx = <?= isset($socials) ? count($socials) : 0 ?>;
function addSocialRow() {
    const container = document.getElementById('social-links-container');
    const div = document.createElement('div');
    div.className = 'social-row bg-slate-50 p-3 rounded-xl border border-slate-200 relative group transition hover:border-slate-300';
    div.innerHTML = `
        <div class="grid grid-cols-2 gap-3 mb-3">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nền tảng</label>
                <input type="text" name="social_links[${socialIdx}][name]" required placeholder="VD: Facebook" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Mã Icon (chữ thường)</label>
                <input type="text" name="social_links[${socialIdx}][icon]" required placeholder="VD: fb, yt, tt, ig" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mb-3">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu nền (Hex/Class)</label>
                <input type="text" name="social_links[${socialIdx}][color]" placeholder="VD: #1877F2 hoặc bg-blue-600" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn URL</label>
                <input type="text" name="social_links[${socialIdx}][url]" required placeholder="VD: https://facebook.com/vtech" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
            </div>
        </div>
        <div class="mb-3">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên - Ghi đè Icon)</label>
            <div class="space-y-1">
                <input type="text" name="social_links[${socialIdx}][logo]" placeholder="VD: /uploads/icons/fb.png hoặc URL ảnh" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                <input type="file" name="social_logo_files[${socialIdx}]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
            </div>
        </div>
        <div class="flex justify-end items-center gap-1.5 border-t border-slate-200 pt-2">
            <button type="button" onclick="moveSocialRowUp(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Lên"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_up</span></button>
            <button type="button" onclick="moveSocialRowDown(this)" class="p-1 hover:bg-slate-200 text-slate-600 rounded transition" title="Xuống"><span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span></button>
            <button type="button" onclick="removeSocialRow(this)" class="p-1 hover:bg-red-100 text-red-600 rounded transition" title="Xóa"><span class="material-symbols-outlined text-[16px]">delete</span></button>
        </div>
    `;
    const placeholder = document.getElementById('no-socials-placeholder');
    if (placeholder) placeholder.remove();
    container.appendChild(div);
    socialIdx++;
    reindexSocials();
}
function removeSocialRow(btn) { btn.closest('.social-row').remove(); reindexSocials(); }
function moveSocialRowUp(btn) { const row = btn.closest('.social-row'); if (row.previousElementSibling && row.previousElementSibling.classList.contains('social-row')) { row.parentNode.insertBefore(row, row.previousElementSibling); reindexSocials(); } }
function moveSocialRowDown(btn) { const row = btn.closest('.social-row'); if (row.nextElementSibling && row.nextElementSibling.classList.contains('social-row')) { row.parentNode.insertBefore(row.nextElementSibling, row); reindexSocials(); } }
function reindexSocials() {
    document.querySelectorAll('.social-row').forEach((row, idx) => {
        ['name', 'icon', 'color', 'url', 'logo'].forEach(field => {
            const el = row.querySelector(`input[name*="[${field}]"]`);
            if (el) el.name = `social_links[${idx}][${field}]`;
        });
    });
}

// Payment Methods JS
let paymentIdx = <?= isset($payments) ? count($payments) : 0 ?>;
function addPaymentRow() {
    const container = document.getElementById('payment-methods-container');
    const div = document.createElement('div');
    div.className = 'payment-row flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200 relative group transition hover:border-slate-300';
    div.innerHTML = `
        <div class="flex-1 space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn</label>
                    <input type="text" name="payment_methods[${paymentIdx}][name]" required placeholder="VD: VISA" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu chữ (Class/Hex)</label>
                    <input type="text" name="payment_methods[${paymentIdx}][color]" placeholder="VD: text-blue-900 hoặc #1e3a8a" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên)</label>
                <div class="space-y-1">
                    <input type="text" name="payment_methods[${paymentIdx}][logo]" placeholder="VD: /uploads/icons/visa.png hoặc URL ảnh bất kỳ" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                    <input type="file" name="payment_logo_files[${paymentIdx}]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-1 items-center justify-center border-l border-slate-200 pl-2">
            <button type="button" onclick="movePaymentRowUp(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_less</span></button>
            <button type="button" onclick="movePaymentRowDown(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_more</span></button>
            <button type="button" onclick="removePaymentRow(this)" class="text-red-400 hover:text-red-600"><span class="material-symbols-outlined text-[14px]">close</span></button>
        </div>
    `;
    container.appendChild(div);
    paymentIdx++;
    reindexPayments();
}
function removePaymentRow(btn) { btn.closest('.payment-row').remove(); reindexPayments(); }
function movePaymentRowUp(btn) { const row = btn.closest('.payment-row'); if (row.previousElementSibling && row.previousElementSibling.classList.contains('payment-row')) { row.parentNode.insertBefore(row, row.previousElementSibling); reindexPayments(); } }
function movePaymentRowDown(btn) { const row = btn.closest('.payment-row'); if (row.nextElementSibling && row.nextElementSibling.classList.contains('payment-row')) { row.parentNode.insertBefore(row.nextElementSibling, row); reindexPayments(); } }
function reindexPayments() {
    document.querySelectorAll('.payment-row').forEach((row, idx) => {
        ['name', 'color', 'logo'].forEach(field => {
            const el = row.querySelector(`input[name*="[${field}]"]`);
            if (el) el.name = `payment_methods[${idx}][${field}]`;
        });
    });
}

// Shipping Partners JS
let shippingIdx = <?= isset($shippings) ? count($shippings) : 0 ?>;
function addShippingRow() {
    const container = document.getElementById('shipping-partners-container');
    const div = document.createElement('div');
    div.className = 'shipping-row flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200 relative group transition hover:border-slate-300';
    div.innerHTML = `
        <div class="flex-1 space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tên nhãn</label>
                    <input type="text" name="shipping_partners[${shippingIdx}][name]" required placeholder="VD: Giao Hàng Nhanh" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Màu chữ (Class/Hex)</label>
                    <input type="text" name="shipping_partners[${shippingIdx}][color]" placeholder="VD: text-orange-600 hoặc #ea580c" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Đường dẫn Logo (Hoặc tải ảnh lên)</label>
                <div class="space-y-1">
                    <input type="text" name="shipping_partners[${shippingIdx}][logo]" placeholder="VD: /uploads/icons/ghn.png hoặc URL ảnh bất kỳ" class="w-full border-slate-200 rounded-lg px-2 py-1.5 text-xs"/>
                    <input type="file" name="shipping_logo_files[${shippingIdx}]" accept="image/*" class="w-full text-[10px] file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"/>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-1 items-center justify-center border-l border-slate-200 pl-2">
            <button type="button" onclick="moveShippingRowUp(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_less</span></button>
            <button type="button" onclick="moveShippingRowDown(this)" class="text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">expand_more</span></button>
            <button type="button" onclick="removeShippingRow(this)" class="text-red-400 hover:text-red-600"><span class="material-symbols-outlined text-[14px]">close</span></button>
        </div>
    `;
    container.appendChild(div);
    shippingIdx++;
    reindexShippings();
}
function removeShippingRow(btn) { btn.closest('.shipping-row').remove(); reindexShippings(); }
function moveShippingRowUp(btn) { const row = btn.closest('.shipping-row'); if (row.previousElementSibling && row.previousElementSibling.classList.contains('shipping-row')) { row.parentNode.insertBefore(row, row.previousElementSibling); reindexShippings(); } }
function moveShippingRowDown(btn) { const row = btn.closest('.shipping-row'); if (row.nextElementSibling && row.nextElementSibling.classList.contains('shipping-row')) { row.parentNode.insertBefore(row.nextElementSibling, row); reindexShippings(); } }
function reindexShippings() {
    document.querySelectorAll('.shipping-row').forEach((row, idx) => {
        ['name', 'color', 'logo'].forEach(field => {
            const el = row.querySelector(`input[name*="[${field}]"]`);
            if (el) el.name = `shipping_partners[${idx}][${field}]`;
        });
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
