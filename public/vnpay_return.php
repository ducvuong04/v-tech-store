<?php
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/Order.php';

$vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}

unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, VNPAY_HASH_SECRET);
$orderNumber = $inputData['vnp_TxnRef'] ?? '';
$vnp_ResponseCode = $inputData['vnp_ResponseCode'] ?? '';
$vnp_TransactionNo = $inputData['vnp_TransactionNo'] ?? '';

if ($secureHash === $vnp_SecureHash) {
    if ($vnp_ResponseCode == '00') {
        // Thanh toán thành công
        Order::updatePaymentStatus($orderNumber, 'paid', $vnp_TransactionNo);
        redirect('order-success.php?number=' . urlencode($orderNumber) . '&vnpay_status=success');
    } else {
        // Thanh toán thất bại hoặc bị hủy
        Order::updatePaymentStatus($orderNumber, 'failed', $vnp_TransactionNo);
        redirect('order-success.php?number=' . urlencode($orderNumber) . '&vnpay_status=failed');
    }
} else {
    // Chữ ký không hợp lệ
    die("Sai chữ ký bảo mật (Invalid Signature)!");
}
