<?php
require_once __DIR__ . '/../../app/Core/db.php';
$pageTitle = 'Tổng Quan | Admin Dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<!-- BỘ LỌC THỜI GIAN -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Tổng quan hiệu suất</h1>
        <p class="text-sm text-slate-500">Phân tích doanh thu, đơn hàng và sản phẩm theo thời gian.</p>
    </div>
    <div class="flex items-center gap-3 overflow-x-auto">
        <div class="bg-slate-50 p-1 rounded-xl border border-slate-200 flex gap-1 shrink-0">
            <button onclick="setDashboardRange('7d', this)" class="range-btn px-4 py-1.5 text-sm font-bold rounded-lg text-slate-500 hover:text-slate-800 transition">7 ngày</button>
            <button onclick="setDashboardRange('30d', this)" class="range-btn active px-4 py-1.5 text-sm font-bold rounded-lg bg-white shadow-sm border border-slate-200 text-slate-800 transition">30 ngày</button>
            <button onclick="setDashboardRange('3m', this)" class="range-btn px-4 py-1.5 text-sm font-bold rounded-lg text-slate-500 hover:text-slate-800 transition">3 tháng</button>
            <button onclick="setDashboardRange('1y', this)" class="range-btn px-4 py-1.5 text-sm font-bold rounded-lg text-slate-500 hover:text-slate-800 transition">1 năm</button>
        </div>
        <button onclick="exportCSV()" class="px-4 py-1.5 shrink-0 bg-green-50 text-green-700 border border-green-200 font-bold rounded-xl text-sm flex items-center gap-2 hover:bg-green-100 transition">
            <span class="material-symbols-outlined text-[18px]">download</span> Xuất CSV
        </button>
    </div>
</div>

<!-- 1. THẺ THỐNG KÊ (TOP CARDS) -->
<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8" id="stats-container">
    <!-- Nội dung sẽ được AJAX điền vào đây -->
    <div class="col-span-full text-center py-8 text-slate-500">
        <span class="material-symbols-outlined animate-spin text-4xl mb-2">autorenew</span>
        <p>Đang tải dữ liệu...</p>
    </div>
</div>

<!-- 2. BIỂU ĐỒ & CẢNH BÁO TỒN KHO -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Biểu đồ doanh thu -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col h-full">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800">Biểu đồ doanh thu</h2>
        </div>
        <div class="flex-1 w-full relative" style="min-height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
    
    <!-- Cảnh báo tồn kho -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col h-full">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-orange-500">warning</span>
                Sắp hết hàng
            </h2>
        </div>
        <div class="overflow-y-auto flex-1 pr-2" id="low-stock-container" style="max-height: 300px;">
            <p class="text-slate-500 text-sm text-center py-4">Đang tải...</p>
        </div>
    </div>
</div>

<!-- 3. ĐƠN HÀNG GẦN ĐÂY -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-slate-800">Đơn hàng mới nhất</h2>
        <a href="orders.php" class="text-sm font-medium text-red-600 hover:underline">Xem tất cả</a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium rounded-l-lg">Mã ĐH</th>
                    <th class="px-4 py-3 font-medium">Khách hàng</th>
                    <th class="px-4 py-3 font-medium">Tổng tiền</th>
                    <th class="px-4 py-3 font-medium">Trạng thái</th>
                    <th class="px-4 py-3 font-medium">Ngày đặt</th>
                    <th class="px-4 py-3 font-medium rounded-r-lg text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100" id="recent-orders-container">
                <tr><td colspan="6" class="text-center py-8 text-slate-500">Đang tải...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let revenueChart = null;

function renderStats(stats) {
    const container = document.getElementById('stats-container');
    
    // Hàm tạo HTML cho thẻ % tăng trưởng
    const growthHtml = (growth) => {
        if (growth > 0) {
            return `<div class="flex items-center gap-1 text-xs font-bold text-green-600 mt-2 bg-green-50 px-2 py-1 rounded-full inline-flex"><span class="material-symbols-outlined text-[14px]">trending_up</span> +${growth}%</div>`;
        } else if (growth < 0) {
            return `<div class="flex items-center gap-1 text-xs font-bold text-red-600 mt-2 bg-red-50 px-2 py-1 rounded-full inline-flex"><span class="material-symbols-outlined text-[14px]">trending_down</span> ${growth}%</div>`;
        } else {
            return `<div class="flex items-center gap-1 text-xs font-bold text-slate-500 mt-2 bg-slate-50 px-2 py-1 rounded-full inline-flex"><span class="material-symbols-outlined text-[14px]">trending_flat</span> 0%</div>`;
        }
    };

    container.innerHTML = `
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Đơn chờ duyệt</p>
                    <h3 class="text-2xl font-black text-slate-800">${stats.pending.total}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                    <span class="material-symbols-outlined">hourglass_empty</span>
                </div>
            </div>
            ${stats.pending.total > 0 ? `<p class="text-xs text-orange-600 font-medium mt-2">Cần xử lý ngay</p>` : `<p class="text-xs text-slate-400 mt-2">Tuyệt vời, không có đơn tồn</p>`}
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Khách hàng</p>
                    <h3 class="text-2xl font-black text-slate-800">${stats.users.total}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <span class="material-symbols-outlined">person</span>
                </div>
            </div>
            ${growthHtml(stats.users.growth)}
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Đơn hàng</p>
                    <h3 class="text-2xl font-black text-slate-800">${stats.orders.total}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <span class="material-symbols-outlined">shopping_bag</span>
                </div>
            </div>
            ${growthHtml(stats.orders.growth)}
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Doanh thu (Đã giao)</p>
                    <h3 class="text-xl font-black text-green-600 truncate" title="${stats.revenue.formatted}">${stats.revenue.formatted}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">payments</span>
                </div>
            </div>
            ${growthHtml(stats.revenue.growth)}
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Lợi nhuận gộp</p>
                    <h3 class="text-xl font-black truncate ${stats.profit.total >= 0 ? 'text-emerald-600' : 'text-red-600'}" title="${stats.profit.formatted}">${stats.profit.formatted}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl ${stats.profit.total >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'} flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">trending_up</span>
                </div>
            </div>
            <div class="flex items-center gap-2 mt-2 flex-wrap">
                ${growthHtml(stats.profit.growth)}
                <span class="text-xs font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-full">Biên: ${stats.profit.margin}%</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-sm font-medium text-slate-500 mb-1">Máy đang bán</p>
                    <h3 class="text-2xl font-black text-slate-800">${stats.products.total}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <span class="material-symbols-outlined">devices</span>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-2">Đang hiển thị trên web</p>
        </div>
    `;
}

function renderChart(chartData) {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Hủy chart cũ nếu có để vẽ lại (dành cho tự động cập nhật)
    if (revenueChart) {
        revenueChart.destroy();
    }

    // Gradient background for the line chart
    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(227, 28, 37, 0.2)'); // Red with opacity
    gradient.addColorStop(1, 'rgba(227, 28, 37, 0)');

    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Doanh thu',
                data: chartData.data,
                borderColor: '#e31c25', // V-Tech Red
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#e31c25',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 5,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.raw || 0;
                            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: '#94a3b8', font: { size: 10 } }
                },
                y: {
                    grid: { borderDash: [5, 5], color: '#f1f5f9', drawBorder: false },
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 10 },
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000) + 'Tr';
                            } else if (value >= 1000) {
                                return (value / 1000) + 'K';
                            }
                            return value;
                        }
                    }
                }
            }
        }
    });
}

function renderLowStock(products) {
    const container = document.getElementById('low-stock-container');
    if (products.length === 0) {
        container.innerHTML = `<div class="flex flex-col items-center justify-center h-full text-slate-400 py-8"><span class="material-symbols-outlined text-4xl mb-2 opacity-50">check_circle</span><p class="text-sm">Không có cảnh báo tồn kho</p></div>`;
        return;
    }

    let html = `<ul class="divide-y divide-slate-100">`;
    products.forEach(p => {
        const stock = p.variant_stock ?? p.stock ?? 0;
        const isOut = stock == 0;
        const isVariant = p.alert_type === 'variant_out';

        const badgeClass = isOut ? 'text-red-600 bg-red-50 border border-red-200' : 'text-orange-600 bg-orange-50 border border-orange-200';
        const badgeText = isOut ? 'Hết hàng' : `Còn ${stock}`;

        // Nhãn phụ
        let subLabel = '';
        if (isVariant && (p.color_name || p.storage_name)) {
            const parts = [p.color_name, p.storage_name].filter(Boolean).join(' / ');
            subLabel = `<span class="inline-flex items-center gap-1 text-[10px] font-bold text-white bg-slate-500 px-1.5 py-0.5 rounded mr-1">${parts}</span>`;
        }

        html += `
            <li class="py-3 flex justify-between items-center group">
                <div class="flex items-center gap-3 overflow-hidden">
                    <img src="${p.thumbnail ? '<?= SITE_URL ?>/' + p.thumbnail : '<?= SITE_URL ?>/assets/images/no-image.png'}" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shrink-0" alt="Product">
                    <div class="truncate">
                        <a href="product_edit.php?id=${p.id}" class="text-sm font-bold text-slate-800 hover:text-primary transition truncate block" title="${p.name}">${p.name}</a>
                        <p class="text-xs text-slate-500 flex items-center flex-wrap gap-1 mt-0.5">${subLabel}${isVariant ? 'Biến thể hết hàng' : 'Ngưỡng: ' + p.low_stock_threshold}</p>
                    </div>
                </div>
                <div class="pl-2 shrink-0">
                    <span class="px-2 py-1 rounded-md text-xs font-bold ${badgeClass}">${badgeText}</span>
                </div>
            </li>
        `;
    });
    html += `</ul>`;
    container.innerHTML = html;
}

function renderRecentOrders(orders) {
    const container = document.getElementById('recent-orders-container');
    if (orders.length === 0) {
        container.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-slate-500">Chưa có đơn hàng nào</td></tr>`;
        return;
    }

    let html = '';
    orders.forEach(o => {
        // Màu xám/đỏ nhạt cho trạng thái Hủy
        if (o.status === 'cancelled') {
            o.badge_color = 'slate'; 
        }

        html += `
            <tr class="hover:bg-slate-50/50 group transition">
                <td class="px-4 py-3 font-bold text-slate-800">#${o.order_number}</td>
                <td class="px-4 py-3 font-medium text-slate-700">${o.customer_name}</td>
                <td class="px-4 py-3 font-bold text-red-600">${o.formatted_total}</td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-${o.badge_color}-100 text-${o.badge_color}-700 border border-${o.badge_color}-200/50">
                        ${o.badge_label}
                    </span>
                </td>
                <td class="px-4 py-3 text-slate-500 text-xs">${o.date_str}</td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="orders.php?status=${o.status}" class="w-7 h-7 rounded bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition" title="Xem danh sách">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                        </a>
                        <a href="invoice.php?id=${o.id}" target="_blank" class="w-7 h-7 rounded bg-slate-100 text-slate-600 flex items-center justify-center hover:bg-slate-800 hover:text-white transition" title="In hóa đơn">
                            <span class="material-symbols-outlined text-[16px]">print</span>
                        </a>
                    </div>
                </td>
            </tr>
        `;
    });
    container.innerHTML = html;
}

let currentRange = '30d';

function setDashboardRange(range, btnElement) {
    currentRange = range;
    
    // Update active class
    document.querySelectorAll('.range-btn').forEach(btn => {
        btn.classList.remove('active', 'bg-white', 'shadow-sm', 'border', 'border-slate-200', 'text-slate-800');
        btn.classList.add('text-slate-500', 'hover:text-slate-800');
    });
    
    btnElement.classList.add('active', 'bg-white', 'shadow-sm', 'border', 'border-slate-200', 'text-slate-800');
    btnElement.classList.remove('text-slate-500', 'hover:text-slate-800');
    
    fetchDashboardData();
}

async function exportCSV() {
    try {
        const btn = document.querySelector('button[onclick="exportCSV()"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = `<span class="material-symbols-outlined animate-spin text-[18px]">autorenew</span> Đang xử lý...`;
        btn.disabled = true;

        const response = await fetch(`export_stats.php?range=${currentRange}`);
        const blob = await response.blob();
        
        // Tạo URL từ blob và ép trình duyệt tải xuống với tên chuẩn
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        
        // Tạo tên file an toàn
        const dateStr = new Date().toISOString().slice(0, 10).replace(/-/g, '');
        a.download = `thong_ke_don_hang_${currentRange}_${dateStr}.csv`;
        
        document.body.appendChild(a);
        a.click();
        
        // Dọn dẹp
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        btn.innerHTML = originalText;
        btn.disabled = false;
    } catch (e) {
        console.error('Lỗi tải file', e);
        alert('Có lỗi xảy ra khi xuất file!');
    }
}

async function fetchDashboardData() {
    try {
        const container = document.getElementById('stats-container');
        container.innerHTML = `<div class="col-span-full text-center py-8 text-slate-500">
            <span class="material-symbols-outlined animate-spin text-4xl mb-2">autorenew</span>
            <p>Đang tải dữ liệu...</p>
        </div>`;

        const res = await fetch(`<?= SITE_URL ?>/api/dashboard_stats.php?range=${currentRange}`);
        const data = await res.json();
        
        if (data.success) {
            renderStats(data.stats);
            renderChart(data.chart);
            renderLowStock(data.lowStock);
            renderRecentOrders(data.recentOrders);
        } else {
            console.error('Lỗi API Dashboard:', data.message);
        }
    } catch (e) {
        console.error('Lỗi khi fetch dữ liệu Dashboard', e);
    }
}

// Khởi chạy khi load trang
document.addEventListener('DOMContentLoaded', () => {
    fetchDashboardData();
    // Tự động load lại mỗi 5 phút (300.000 ms)
    setInterval(fetchDashboardData, 300000);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
