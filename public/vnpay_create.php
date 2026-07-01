<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Order.php';

$orderNumber = get('order_number');
if (!$orderNumber) {
    die("Thiếu mã đơn hàng");
}

$order = Order::getByNumber($orderNumber);
if (!$order) {
    die("Đơn hàng không tồn tại");
}

if ($order['payment_method'] !== 'vnpay') {
    die("Đơn hàng này không sử dụng phương thức thanh toán VNPay");
}

if ($order['payment_status'] === 'paid') {
    redirect('order-success.php?number=' . urlencode($orderNumber));
}

// Tham số VNPay
$vnp_TmnCode = VNPAY_TMN_CODE;
$vnp_HashSecret = VNPAY_HASH_SECRET;
$vnp_Url = VNPAY_URL;
$vnp_Returnurl = VNPAY_RETURN_URL;

$vnp_TxnRef = $orderNumber; // Mã đơn hàng
$vnp_OrderInfo = "Thanh toan don hang V-Tech: " . $orderNumber;
$vnp_OrderType = 'billpayment';
$vnp_Amount = $order['total'] * 100; // Số tiền thanh toán VNPay yêu cầu nhân 100
$vnp_Locale = 'vn';
$vnp_BankCode = '';
$vnp_IpAddr = $_SERVER['REMOTE_ADDR'] === '::1' ? '127.0.0.1' : $_SERVER['REMOTE_ADDR'];
// Thời gian tạo
$vnp_CreateDate = date('YmdHis');

$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => $vnp_CreateDate,
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef
);

// Sắp xếp mảng theo key
ksort($inputData);

$query = "";
$i = 0;
$hashdata = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

$vnp_Url = $vnp_Url . "?" . $query;
if (isset($vnp_HashSecret)) {
    $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
}

// Chuyển hướng sang VNPay
header('Location: ' . $vnp_Url);
die();
