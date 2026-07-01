<?php
// admin/warranty_form.php
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/Warranty.php';

$pageTitle = 'Phiếu Bảo Hành';
require_once __DIR__ . '/includes/header.php';

$id = (int)get('id');
$warranty = null;
$isEdit = false;

if ($id > 0) {
    $isEdit = true;
    $warranty = Warranty::getById($id);
    if (!$warranty) {
        setFlash('error', 'Không tìm thấy phiếu bảo hành!');
        redirect('warranties.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'order_id' => (int)post('order_id'),
        'product_id' => (int)post('product_id'),
        'user_id' => post('user_id') ? (int)post('user_id') : null,
        'customer_name' => post('customer_name'),
        'customer_phone' => post('customer_phone'),
        'imei_serial' => post('imei_serial'),
        'start_date' => post('start_date'),
        'end_date' => post('end_date'),
        'status' => post('status', 'pending'),
        'issue_description' => post('issue_description'),
        'staff_notes' => post('staff_notes')
    ];
    
    // Validation basic
    if (empty($data['customer_name']) || empty($data['customer_phone']) || empty($data['imei_serial'])) {
        setFlash('error', 'Vui lòng điền đầy đủ các thông tin bắt buộc (Tên, SĐT, IMEI).');
    } else {
        try {
            if ($isEdit) {
                // In edit mode, we don't update order_id, product_id, imei_serial (usually fixed)
                Warranty::update($id, $data);
                logActivity('Cập nhật phiếu bảo hành', ['warranty_id' => $id, 'imei' => $data['imei_serial']]);
                setFlash('success', 'Đã cập nhật phiếu bảo hành!');
                redirect("warranty_form.php?id=$id");
            } else {
                if (empty($data['order_id']) || empty($data['product_id'])) {
                    setFlash('error', 'Vui lòng tra cứu và chọn Đơn hàng & Sản phẩm.');
                } else {
                    $newId = Warranty::insert($data);
                    logActivity('Tạo phiếu bảo hành mới', ['warranty_id' => $newId, 'imei' => $data['imei_serial']]);
                    setFlash('success', 'Đã tạo phiếu bảo hành mới thành công!');
                    redirect('warranties.php');
                }
            }
        } catch (Exception $e) {
            setFlash('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}
?>

<div class="flex items-center gap-4 mb-6">
    <a href="warranties.php" class="text-slate-400 hover:text-slate-600 transition"><span class="material-symbols-outlined text-3xl">arrow_back</span></a>
    <div>
        <h2 class="text-2xl font-black text-slate-800"><?= $isEdit ? 'Cập nhật Phiếu Bảo Hành' : 'Tạo Phiếu Bảo Hành Mới' ?></h2>
        <p class="text-slate-500 text-sm mt-1"><?= $isEdit ? 'Chỉnh sửa thông tin sửa chữa và cập nhật tiến độ.' : 'Ghi nhận sản phẩm lỗi từ khách hàng cần bảo hành.' ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-8">
            <form method="POST" id="warranty-form" class="p-8">
                <?php if (!$isEdit): ?>
                <!-- Search Order Section (Only for New) -->
                <div class="mb-8 pb-8 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-500">search</span> 1. Tra cứu đơn hàng
                    </h3>
                    <div class="flex gap-2">
                        <input type="text" id="search_order_number" placeholder="Nhập mã đơn hàng (VD: VT-123456)" class="flex-1 border-slate-300 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary">
                        <button type="button" onclick="fetchOrderDetails()" class="bg-slate-800 text-white px-6 py-3 rounded-xl font-bold shadow-sm hover:bg-slate-900 transition flex items-center gap-2">
                            Tra cứu
                        </button>
                    </div>
                    <div id="search-result" class="mt-4 text-sm hidden"></div>
                </div>
                
                <!-- Hidden inputs to store fetched data -->
                <input type="hidden" name="order_id" id="val_order_id">
                <input type="hidden" name="user_id" id="val_user_id">
                <input type="hidden" name="product_id" id="val_product_id">
                <?php endif; ?>

                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-500">assignment</span> <?= $isEdit ? 'Thông tin phiếu' : '2. Lập phiếu' ?>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Tên khách hàng <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name" id="val_customer_name" required value="<?= e($warranty['customer_name'] ?? '') ?>" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Số điện thoại <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_phone" id="val_customer_phone" required value="<?= e($warranty['customer_phone'] ?? '') ?>" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Số IMEI / Serial <span class="text-red-500">*</span></label>
                    <input type="text" name="imei_serial" <?= $isEdit ? 'readonly' : 'required' ?> value="<?= e($warranty['imei_serial'] ?? '') ?>" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary font-mono bg-slate-50 uppercase" placeholder="VD: 358123456789012">
                    <?php if($isEdit): ?><p class="text-xs text-slate-400 mt-1">Không thể thay đổi IMEI sau khi đã lập phiếu.</p><?php endif; ?>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Ngày tiếp nhận <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" required value="<?= $warranty['start_date'] ?? date('Y-m-d') ?>" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Hạn bảo hành (Dự kiến) <span class="text-red-500">*</span></label>
                        <!-- Default: 1 năm sau -->
                        <input type="date" name="end_date" id="val_end_date" required value="<?= $warranty['end_date'] ?? date('Y-m-d', strtotime('+1 year')) ?>" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary">
                    </div>
                </div>
                
                <?php if ($isEdit): ?>
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Trạng thái xử lý <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full border-slate-300 rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary bg-slate-50 font-medium">
                        <option value="pending" <?= $warranty['status']=='pending'?'selected':'' ?>>⏳ Chờ tiếp nhận kiểm tra</option>
                        <option value="repairing" <?= $warranty['status']=='repairing'?'selected':'' ?>>🛠️ Đang sửa chữa</option>
                        <option value="done" <?= $warranty['status']=='done'?'selected':'' ?>>✅ Đã sửa xong (Chờ khách lấy)</option>
                        <option value="returned" <?= $warranty['status']=='returned'?'selected':'' ?>>📦 Đã trả khách (Hoàn tất)</option>
                    </select>
                </div>
                <?php endif; ?>
                
                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả lỗi (Khách báo) <span class="text-red-500">*</span></label>
                    <textarea name="issue_description" required rows="3" class="w-full border-slate-300 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary" placeholder="VD: Màn hình bị sọc ngang, thỉnh thoảng tự sập nguồn..."><?= e($warranty['issue_description'] ?? '') ?></textarea>
                </div>
                
                <div class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Ghi chú kỹ thuật (Nội bộ)</label>
                    <textarea name="staff_notes" rows="3" class="w-full border-slate-300 rounded-xl px-4 py-3 focus:ring-primary focus:border-primary bg-amber-50" placeholder="Chỉ nhân viên thấy. VD: Đã thay màn zin, chờ test pin..."><?= e($warranty['staff_notes'] ?? '') ?></textarea>
                </div>
                
                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="warranties.php" class="px-6 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Hủy</a>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-2.5 rounded-xl font-bold shadow-sm transition flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">save</span> <?= $isEdit ? 'Lưu Thay Đổi' : 'Tạo Phiếu' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar / Context -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Vùng hiển thị thông tin Sản phẩm được chọn -->
        <div id="product-preview" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 <?= $isEdit ? '' : 'hidden' ?>">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Thông tin thiết bị</h3>
            <div id="product-preview-content">
                <?php if ($isEdit): ?>
                    <div class="flex items-center gap-4 mb-4">
                        <img src="<?= e($warranty['thumbnail']) ?>" class="w-16 h-16 object-contain rounded border border-slate-100">
                        <div>
                            <div class="font-bold text-slate-800"><?= e($warranty['product_name']) ?></div>
                            <a href="invoice.php?id=<?= $warranty['order_id'] ?>" target="_blank" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition">Mã ĐH: #<?= e($warranty['order_number']) ?></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6">
            <h3 class="font-bold text-blue-800 flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined">lightbulb</span> Mẹo Quản Lý
            </h3>
            <ul class="text-sm text-blue-700 space-y-2 list-disc pl-4">
                <li><strong class="font-bold">IMEI/Serial</strong> là duy nhất cho mỗi máy, hãy nhập chính xác để tra cứu sau này.</li>
                <li>Bạn có thể thay đổi ngày <strong>Hết hạn bảo hành</strong> (Mặc định tự cộng thêm 1 năm từ ngày tiếp nhận).</li>
                <li>Khi trạng thái chuyển sang <strong>Đã trả khách</strong>, hệ thống sẽ lưu vết lịch sử.</li>
            </ul>
        </div>
    </div>
</div>

<?php if (!$isEdit): ?>
<script>
function fetchOrderDetails() {
    const orderNo = document.getElementById('search_order_number').value.trim();
    const resultDiv = document.getElementById('search-result');
    
    if (!orderNo) {
        resultDiv.innerHTML = '<span class="text-red-500 font-medium">Vui lòng nhập mã đơn hàng!</span>';
        resultDiv.classList.remove('hidden');
        return;
    }
    
    resultDiv.innerHTML = '<span class="text-slate-500">Đang tìm kiếm...</span>';
    resultDiv.classList.remove('hidden');
    
    fetch(`<?= SITE_URL ?>/api/get_order_details.php?order_number=${encodeURIComponent(orderNo)}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const info = data.data;
                // Auto fill customer
                document.getElementById('val_order_id').value = info.order_id;
                document.getElementById('val_user_id').value = info.user_id || '';
                document.getElementById('val_customer_name').value = info.customer_name;
                document.getElementById('val_customer_phone').value = info.customer_phone;
                
                // Set default end_date (+1 year from order date as a default assumption)
                const orderDate = new Date(info.order_date);
                orderDate.setFullYear(orderDate.getFullYear() + 1);
                document.getElementById('val_end_date').value = orderDate.toISOString().split('T')[0];
                
                // Show products to select
                let html = '<div class="bg-green-50 text-green-700 p-3 rounded mb-3 border border-green-200">Tìm thấy đơn hàng! Vui lòng chọn 1 sản phẩm để bảo hành:</div>';
                html += '<div class="space-y-2 max-h-[300px] overflow-y-auto">';
                
                info.items.forEach(item => {
                    html += `
                        <label class="flex items-center gap-3 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition">
                            <input type="radio" name="product_selector" value="${item.product_id}" onchange="selectProduct(${item.product_id}, '${item.name.replace(/'/g, "\\'")}', '${item.thumbnail}')" class="text-red-600 focus:ring-red-500">
                            <img src="${item.thumbnail}" class="w-10 h-10 object-contain bg-white rounded border border-slate-100 shrink-0">
                            <div class="flex-1">
                                <div class="font-bold text-slate-800 text-sm">${item.name}</div>
                                <div class="text-xs text-slate-500">Phân loại: ${item.color || ''} ${item.storage || ''} (SL: ${item.quantity})</div>
                            </div>
                        </label>
                    `;
                });
                html += '</div>';
                
                resultDiv.innerHTML = html;
            } else {
                resultDiv.innerHTML = `<span class="text-red-500 font-medium">${data.error}</span>`;
            }
        })
        .catch(e => {
            resultDiv.innerHTML = '<span class="text-red-500 font-medium">Lỗi kết nối máy chủ!</span>';
        });
}

function selectProduct(id, name, thumbnail) {
    document.getElementById('val_product_id').value = id;
    
    // Update preview
    const previewBox = document.getElementById('product-preview');
    const previewContent = document.getElementById('product-preview-content');
    
    previewContent.innerHTML = `
        <div class="flex items-center gap-4">
            <img src="${thumbnail}" class="w-16 h-16 object-contain rounded border border-slate-100">
            <div class="font-bold text-slate-800">${name}</div>
        </div>
    `;
    previewBox.classList.remove('hidden');
}

// Form validation before submit
document.getElementById('warranty-form').addEventListener('submit', function(e) {
    if (!document.getElementById('val_product_id').value) {
        e.preventDefault();
        alert('Vui lòng tra cứu Đơn hàng và chọn 1 Sản phẩm để bảo hành!');
    }
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
