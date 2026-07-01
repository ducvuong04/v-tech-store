<?php
// public/warranty_check.php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Models/Warranty.php';

$pageTitle = 'Tra cứu bảo hành - ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';

$keyword = get('k');
$results = [];

if ($keyword) {
    $results = Warranty::findByImeiOrPhone($keyword);
}

function getStatusBadgeUI($status) {
    switch ($status) {
        case 'pending': return '<span class="bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold rounded-full border border-amber-200">Đang chờ tiếp nhận</span>';
        case 'repairing': return '<span class="bg-blue-100 text-blue-700 px-3 py-1 text-xs font-bold rounded-full border border-blue-200">Đang sửa chữa</span>';
        case 'done': return '<span class="bg-green-100 text-green-700 px-3 py-1 text-xs font-bold rounded-full border border-green-200 flex items-center gap-1 inline-flex"><span class="material-symbols-outlined text-[14px]">check_circle</span> Đã sửa xong</span>';
        case 'returned': return '<span class="bg-slate-100 text-slate-600 px-3 py-1 text-xs font-bold rounded-full border border-slate-200">Đã trả khách</span>';
        default: return '';
    }
}
?>

<main class="min-h-[70vh] bg-slate-50 pt-24 pb-16">
    <div class="max-w-4xl mx-auto px-4">
        
        <div class="text-center mb-10">
            <div class="w-16 h-16 mx-auto bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-3xl">verified</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-black text-slate-800 mb-4 tracking-tight">Tra Cứu Bảo Hành Điện Tử</h1>
            <p class="text-slate-500 max-w-xl mx-auto">Kiểm tra thời hạn bảo hành và theo dõi tiến độ sửa chữa thiết bị của bạn tại hệ thống V-TECH.</p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-10 max-w-2xl mx-auto">
            <form method="GET" action="warranty_check.php" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input type="text" name="k" required value="<?= e($keyword) ?>" placeholder="Nhập Số điện thoại hoặc IMEI..." class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none transition font-medium text-slate-800">
                </div>
                <button type="submit" class="bg-red-600 text-white font-bold px-8 py-4 rounded-xl hover:bg-red-700 transition shadow-sm whitespace-nowrap">
                    Kiểm tra ngay
                </button>
            </form>
            <div class="mt-4 text-center text-sm text-slate-500">
                Mẹo: Số IMEI gồm 15 chữ số. Bạn có thể kiểm tra bằng cách bấm <b>*#06#</b> trên điện thoại.
            </div>
        </div>
        
        <?php if ($keyword !== null): ?>
            <?php if (empty($results)): ?>
                <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-slate-200">
                    <span class="material-symbols-outlined text-6xl text-slate-300 mb-4 block">search_off</span>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Không tìm thấy thông tin</h3>
                    <p class="text-slate-500">Chúng tôi không tìm thấy lịch sử bảo hành nào trùng khớp với "<b><?= e($keyword) ?></b>".<br>Vui lòng kiểm tra lại Số điện thoại hoặc IMEI.</p>
                </div>
            <?php else: ?>
                <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-green-500">check_circle</span> Kết quả tra cứu
                </h3>
                <div class="space-y-6">
                    <?php foreach ($results as $w): 
                        $isExpired = strtotime($w['end_date']) < time();
                    ?>
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition">
                            <!-- Header -->
                            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between md:items-center gap-4 bg-slate-50/50">
                                <div>
                                    <div class="text-sm text-slate-500 mb-1">Mã hóa đơn: <b class="text-slate-800">#<?= e($w['order_number']) ?></b></div>
                                    <div class="text-xs text-slate-400">Ghi nhận lúc: <?= date('d/m/Y H:i', strtotime($w['created_at'])) ?></div>
                                </div>
                                <div>
                                    <?= getStatusBadgeUI($w['status']) ?>
                                </div>
                            </div>
                            
                            <!-- Body -->
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Thông tin thiết bị</h4>
                                    <div class="flex gap-4">
                                        <img src="<?= e($w['thumbnail']) ?>" class="w-20 h-20 object-contain bg-white rounded-lg border border-slate-200 shrink-0">
                                        <div>
                                            <h5 class="font-bold text-slate-800 line-clamp-2 leading-tight mb-2"><?= e($w['product_name']) ?></h5>
                                            <div class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-[10px] px-2 py-1 rounded font-mono font-bold border border-slate-200">
                                                IMEI: <?= e($w['imei_serial']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Thời hạn bảo hành</h4>
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-slate-500">Ngày mua / Kích hoạt:</span>
                                            <span class="font-bold text-slate-800"><?= date('d/m/Y', strtotime($w['start_date'])) ?></span>
                                        </div>
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-slate-500">Ngày hết hạn:</span>
                                            <span class="font-bold <?= $isExpired ? 'text-red-500' : 'text-slate-800' ?>"><?= date('d/m/Y', strtotime($w['end_date'])) ?></span>
                                        </div>
                                        
                                        <div class="pt-3 border-t border-slate-100">
                                            <?php if ($isExpired): ?>
                                                <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm font-medium flex items-start gap-2">
                                                    <span class="material-symbols-outlined text-[18px]">warning</span>
                                                    Thiết bị đã hết hạn bảo hành. Bạn có thể sử dụng dịch vụ sửa chữa tính phí tại V-TECH.
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-green-50 text-green-700 p-3 rounded-lg text-sm font-medium flex items-start gap-2 border border-green-100">
                                                    <span class="material-symbols-outlined text-[18px]">verified</span>
                                                    Thiết bị vẫn đang trong thời gian bảo hành.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($w['issue_description'] || ($w['status'] !== 'pending' && $w['status'] !== 'returned')): ?>
                            <!-- Footer Details (Only if there's an issue reported) -->
                            <div class="p-6 bg-slate-50 border-t border-slate-100">
                                <?php if ($w['issue_description']): ?>
                                <div class="mb-4">
                                    <span class="text-xs font-bold text-slate-500 block mb-1">Tình trạng lỗi (Khách báo):</span>
                                    <p class="text-sm text-slate-800 font-medium italic">"<?= nl2br(e($w['issue_description'])) ?>"</p>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($w['status'] === 'repairing'): ?>
                                <div class="flex items-center gap-2 text-sm text-blue-600 bg-blue-50 p-3 rounded-lg border border-blue-100">
                                    <span class="material-symbols-outlined">build_circle</span>
                                    Kỹ thuật viên đang kiểm tra và xử lý thiết bị của bạn. Xin vui lòng chờ thêm.
                                </div>
                                <?php elseif ($w['status'] === 'done'): ?>
                                <div class="flex items-center gap-2 text-sm text-green-700 bg-green-50 p-3 rounded-lg border border-green-200">
                                    <span class="material-symbols-outlined">check_circle</span>
                                    Thiết bị đã được sửa chữa xong! Vui lòng mang biên nhận đến cửa hàng để nhận máy.
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
