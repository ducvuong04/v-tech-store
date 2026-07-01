<?php
// api/dashboard_stats.php
require_once __DIR__ . '/../../app/Core/db.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Core/functions.php';

header('Content-Type: application/json');

// Only allow admin or staff
if (!isAdmin() && !isStaff()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    // 1. Calculate Stats and Growth based on Range
    $range = $_GET['range'] ?? '30d';

    if ($range === '7d') {
        $currStart = date('Y-m-d 00:00:00', strtotime('-6 days'));
        $currEnd = date('Y-m-d 23:59:59');
        $lastStart = date('Y-m-d 00:00:00', strtotime('-13 days'));
        $lastEnd = date('Y-m-d 23:59:59', strtotime('-7 days'));
        $groupBy = 'day';
    } elseif ($range === '3m') {
        $currStart = date('Y-m-d 00:00:00', strtotime('-89 days'));
        $currEnd = date('Y-m-d 23:59:59');
        $lastStart = date('Y-m-d 00:00:00', strtotime('-179 days'));
        $lastEnd = date('Y-m-d 23:59:59', strtotime('-90 days'));
        $groupBy = 'day';
    } elseif ($range === '1y') {
        $currStart = date('Y-m-01 00:00:00', strtotime('-11 months'));
        $currEnd = date('Y-m-t 23:59:59');
        $lastStart = date('Y-m-01 00:00:00', strtotime('-23 months'));
        $lastEnd = date('Y-m-t 23:59:59', strtotime('-12 months'));
        $groupBy = 'month';
    } else {
        // default 30d
        $currStart = date('Y-m-d 00:00:00', strtotime('-29 days'));
        $currEnd = date('Y-m-d 23:59:59');
        $lastStart = date('Y-m-d 00:00:00', strtotime('-59 days'));
        $lastEnd = date('Y-m-d 23:59:59', strtotime('-30 days'));
        $groupBy = 'day';
    }

    // Users
    $currUsers = DB::queryOne('SELECT COUNT(*) as c FROM users WHERE created_at BETWEEN ? AND ?', [$currStart, $currEnd])['c'] ?? 0;
    $lastUsers = DB::queryOne('SELECT COUNT(*) as c FROM users WHERE created_at BETWEEN ? AND ?', [$lastStart, $lastEnd])['c'] ?? 0;
    $usersGrowth = $lastUsers > 0 ? round((($currUsers - $lastUsers) / $lastUsers) * 100, 1) : ($currUsers > 0 ? 100 : 0);

    // Orders
    $currOrders = DB::queryOne('SELECT COUNT(*) as c FROM orders WHERE created_at BETWEEN ? AND ?', [$currStart, $currEnd])['c'] ?? 0;
    $lastOrders = DB::queryOne('SELECT COUNT(*) as c FROM orders WHERE created_at BETWEEN ? AND ?', [$lastStart, $lastEnd])['c'] ?? 0;
    $ordersGrowth = $lastOrders > 0 ? round((($currOrders - $lastOrders) / $lastOrders) * 100, 1) : ($currOrders > 0 ? 100 : 0);

    // Revenue
    $currRevenue = DB::queryOne("SELECT SUM(total) as s FROM orders WHERE status = 'delivered' AND created_at BETWEEN ? AND ?", [$currStart, $currEnd])['s'] ?? 0;
    $lastRevenue = DB::queryOne("SELECT SUM(total) as s FROM orders WHERE status = 'delivered' AND created_at BETWEEN ? AND ?", [$lastStart, $lastEnd])['s'] ?? 0;
    $revenueGrowth = $lastRevenue > 0 ? round((($currRevenue - $lastRevenue) / $lastRevenue) * 100, 1) : ($currRevenue > 0 ? 100 : 0);

    // Gross Profit = Revenue - Cost of Goods Sold
    // Lấy giá nhập trung bình mới nhất của mỗi sản phẩm từ inventory_logs (loại inbound)
    // Sau đó tính: Lợi nhuận = Tổng (giá bán - giá nhập) * số lượng bán, cho các đơn đã giao trong kỳ
    $currCostRows = DB::query(
        "SELECT oi.product_id, SUM(oi.price * oi.quantity) as revenue_contrib, SUM(oi.quantity) as qty_sold
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE o.status = 'delivered' AND o.created_at BETWEEN ? AND ?
         GROUP BY oi.product_id",
        [$currStart, $currEnd]
    );

    $currCost = 0;
    foreach ($currCostRows as $row) {
        // Lấy giá nhập trung bình gần nhất (inbound) cho sản phẩm này
        $avgImport = DB::queryOne(
            "SELECT AVG(import_price) as avg_price FROM inventory_logs
             WHERE product_id = ? AND type = 'inbound' AND import_price IS NOT NULL AND import_price > 0",
            [$row['product_id']]
        )['avg_price'] ?? 0;
        $currCost += $avgImport * $row['qty_sold'];
    }
    $currProfit = $currRevenue - $currCost;

    // Kỳ trước
    $lastCostRows = DB::query(
        "SELECT oi.product_id, SUM(oi.quantity) as qty_sold
         FROM order_items oi
         JOIN orders o ON oi.order_id = o.id
         WHERE o.status = 'delivered' AND o.created_at BETWEEN ? AND ?
         GROUP BY oi.product_id",
        [$lastStart, $lastEnd]
    );
    $lastCost = 0;
    foreach ($lastCostRows as $row) {
        $avgImport = DB::queryOne(
            "SELECT AVG(import_price) as avg_price FROM inventory_logs
             WHERE product_id = ? AND type = 'inbound' AND import_price IS NOT NULL AND import_price > 0",
            [$row['product_id']]
        )['avg_price'] ?? 0;
        $lastCost += $avgImport * $row['qty_sold'];
    }
    $lastProfit = $lastRevenue - $lastCost;
    $profitGrowth = $lastProfit > 0 ? round((($currProfit - $lastProfit) / $lastProfit) * 100, 1) : ($currProfit > 0 ? 100 : 0);

    // Margin %
    $profitMargin = $currRevenue > 0 ? round(($currProfit / $currRevenue) * 100, 1) : 0;

    // Pending Orders (always total current state)
    $pendingOrders = DB::queryOne("SELECT COUNT(*) as c FROM orders WHERE status = 'pending'")['c'] ?? 0;

    // Active Products (always total current state)
    $activeProducts = DB::queryOne("SELECT COUNT(*) as c FROM products WHERE is_active = 1")['c'] ?? 0;

    $stats = [
        'users' => ['total' => $currUsers, 'growth' => $usersGrowth],
        'orders' => ['total' => $currOrders, 'growth' => $ordersGrowth],
        'revenue' => ['total' => $currRevenue, 'growth' => $revenueGrowth, 'formatted' => formatPrice($currRevenue)],
        'profit' => ['total' => $currProfit, 'growth' => $profitGrowth, 'formatted' => formatPrice($currProfit), 'margin' => $profitMargin],
        'products' => ['total' => $activeProducts],
        'pending' => ['total' => $pendingOrders]
    ];

    // 2. Chart Data
    $chartData = ['labels' => [], 'data' => []];

    if ($groupBy === 'day') {
        $chartRows = DB::query(
            "SELECT DATE(created_at) as date, SUM(total) as revenue 
             FROM orders 
             WHERE status = 'delivered' AND created_at BETWEEN ? AND ?
             GROUP BY DATE(created_at) ORDER BY date ASC",
            [$currStart, $currEnd]
        );
        
        $revenuesByDay = [];
        foreach ($chartRows as $row) {
            $revenuesByDay[$row['date']] = (float)$row['revenue'];
        }

        $start = new DateTime(substr($currStart, 0, 10));
        $end = new DateTime(substr($currEnd, 0, 10));
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end->modify('+1 day'));
        
        foreach ($period as $dt) {
            $dateStr = $dt->format('Y-m-d');
            $chartData['labels'][] = $dt->format('d/m');
            $chartData['data'][] = $revenuesByDay[$dateStr] ?? 0;
        }
    } else { // month
        $chartRows = DB::query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as revenue 
             FROM orders 
             WHERE status = 'delivered' AND created_at BETWEEN ? AND ?
             GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month ASC",
            [$currStart, $currEnd]
        );
        
        $revenuesByMonth = [];
        foreach ($chartRows as $row) {
            $revenuesByMonth[$row['month']] = (float)$row['revenue'];
        }

        $start = new DateTime(substr($currStart, 0, 10));
        $start->modify('first day of this month');
        $end = new DateTime(substr($currEnd, 0, 10));
        $end->modify('last day of this month');
        $interval = new DateInterval('P1M');
        $period = new DatePeriod($start, $interval, $end->modify('+1 day'));
        
        foreach ($period as $dt) {
            $monthStr = $dt->format('Y-m');
            $chartData['labels'][] = $dt->format('m/Y');
            $chartData['data'][] = $revenuesByMonth[$monthStr] ?? 0;
        }
    }

    // 3. Low Stock Alert — cảnh báo cả biến thể riêng lẻ hết hàng + sản phẩm gần hết
    // Lấy các biến thể hết hàng (stock = 0)
    $lowStockVariants = DB::query(
        "SELECT p.id, p.name, p.thumbnail, p.low_stock_threshold,
                pv.color_name, pv.storage_name, pv.stock as variant_stock,
                COALESCE(SUM(pv2.stock), 0) as total_stock,
                'variant_out' as alert_type
         FROM product_variants pv
         JOIN products p ON pv.product_id = p.id
         LEFT JOIN product_variants pv2 ON pv2.product_id = p.id
         WHERE p.is_active = 1 AND pv.stock = 0
         GROUP BY p.id, p.name, p.thumbnail, p.low_stock_threshold, pv.id, pv.color_name, pv.storage_name, pv.stock
         ORDER BY pv.stock ASC
         LIMIT 10"
    );

    // Lấy sản phẩm có tổng tồn kho <= ngưỡng (không trùng với trên)
    $excludeIds = array_values(array_unique(array_column($lowStockVariants, 'id')));

    // Tránh lỗi "Invalid parameter number" khi $excludeIds rỗng
    if (count($excludeIds) > 0) {
        $placeholders = implode(',', array_fill(0, count($excludeIds), '?'));
        $lowStockWhereExtra = "AND p.id NOT IN ($placeholders)";
        $lowStockParams     = $excludeIds;
    } else {
        $lowStockWhereExtra = '';
        $lowStockParams     = [];
    }

    $lowStockProducts = DB::query(
        "SELECT p.id, p.name, p.thumbnail, p.low_stock_threshold, NULL as color_name, NULL as storage_name,
                COALESCE(SUM(pv.stock), p.stock) as variant_stock,
                COALESCE(SUM(pv.stock), p.stock) as total_stock,
                'product_low' as alert_type
         FROM products p
         LEFT JOIN product_variants pv ON pv.product_id = p.id
         WHERE p.is_active = 1 $lowStockWhereExtra
         GROUP BY p.id, p.name, p.thumbnail, p.low_stock_threshold, p.stock
         HAVING variant_stock <= p.low_stock_threshold
         ORDER BY variant_stock ASC LIMIT 10",
        $lowStockParams
    );


    $lowStockProducts = array_merge($lowStockVariants, $lowStockProducts);

    // 4. Recent Orders
    $recentOrders = DB::query(
        "SELECT o.*, u.first_name, u.last_name 
         FROM orders o 
         LEFT JOIN users u ON o.user_id = u.id 
         ORDER BY o.created_at DESC LIMIT 6"
    );
    
    // Format orders for JSON
    require_once __DIR__ . '/../../app/Models/Order.php';
    foreach ($recentOrders as &$o) {
        $badge = Order::statusBadge($o['status']);
        $o['badge_color'] = $badge['color'];
        $o['badge_label'] = $badge['label'];
        $o['formatted_total'] = formatPrice($o['total']);
        $o['customer_name'] = trim($o['first_name'] . ' ' . $o['last_name']);
        if (empty($o['customer_name'])) {
            $o['customer_name'] = $o['full_name'];
        }
        $o['date_str'] = date('d/m/Y H:i', strtotime($o['created_at']));
    }

    echo json_encode([
        'success' => true,
        'stats' => $stats,
        'chart' => $chartData,
        'lowStock' => $lowStockProducts,
        'recentOrders' => $recentOrders
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
