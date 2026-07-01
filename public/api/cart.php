<?php
// ============================================================
// api/cart.php — Cart API (trả JSON)
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Models/Cart.php';
require_once __DIR__ . '/../../app/Models/Coupon.php';

header('Content-Type: application/json; charset=utf-8');
$action = $_GET['action'] ?? $_POST['action'] ?? 'get';

try {
    switch ($action) {
        // Lấy giỏ hàng
        case 'get':
            $couponCode = $_SESSION['coupon_code'] ?? null;
            $summary = Cart::getSummary($couponCode);
            jsonResponse([
                'success'  => true,
                'items'    => $summary['items'],
                'count'    => $summary['count'],
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'total'    => $summary['total'],
                'subtotal_fmt' => formatPrice($summary['subtotal']),
                'discount_fmt' => formatPrice($summary['discount']),
                'total_fmt'    => formatPrice($summary['total']),
            ]);
            break;

        // Thêm sản phẩm
        case 'add':
            $productId = (int) ($_POST['product_id'] ?? 0);
            $qty       = max(1, (int) ($_POST['qty'] ?? 1));
            $color     = trim($_POST['color'] ?? '');
            $storage   = trim($_POST['storage'] ?? '');
            $result = Cart::addItem($productId, $qty, $color, $storage);
            jsonResponse($result, $result['success'] ? 200 : 400);
            break;

        // Cập nhật số lượng
        case 'update':
            $itemId = (int) ($_POST['item_id'] ?? 0);
            $qty    = (int) ($_POST['qty'] ?? 1);
            $result = Cart::updateItem($itemId, $qty);
            jsonResponse($result);
            break;

        // Xóa item
        case 'remove':
            $itemId = (int) ($_POST['item_id'] ?? 0);
            $result = Cart::removeItem($itemId);
            jsonResponse($result);
            break;

        // Áp mã giảm giá
        case 'coupon':
            $code     = trim($_POST['code'] ?? '');
            $subtotal = Cart::getSubtotal();
            $userId   = $_SESSION['user_id'] ?? null;
            $items    = Cart::getItems();
            $result   = Coupon::validate($code, $subtotal, $userId, $items);
            if ($result['valid']) {
                $_SESSION['coupon_code'] = strtoupper($code);
                $_SESSION['coupon_discount'] = $result['discount'];
                jsonResponse([
                    'success'      => true,
                    'message'      => $result['message'],
                    'discount'     => $result['discount'],
                    'discount_fmt' => formatPrice($result['discount']),
                    'total_fmt'    => formatPrice(max(0, $subtotal - $result['discount'])),
                ]);
            } else {
                jsonResponse(['success' => false, 'message' => $result['message']], 400);
            }
            break;

        // Xóa coupon
        case 'remove_coupon':
            unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
            jsonResponse(['success' => true]);
            break;

        default:
            jsonResponse(['success' => false, 'message' => 'Action không hợp lệ.'], 400);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
}
