<?php
// app/Core/mail.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

function sendOrderEmail(array $order) {
    if (empty($order['email'])) {
        return false;
    }

    $to = $order['email'];
    $subject = "=?UTF-8?B?".base64_encode("Xác nhận đơn hàng #" . $order['order_number'] . " từ V-Tech Store")."?=";

    // Build HTML Content
    $html = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
        <h2 style='color: #dc2626; text-align: center;'>Cảm ơn bạn đã đặt hàng!</h2>
        <p>Xin chào <strong>" . e($order['full_name']) . "</strong>,</p>
        <p>V-Tech Store đã nhận được đơn đặt hàng <strong>#" . $order['order_number'] . "</strong> của bạn. Đơn hàng đang được xử lý.</p>
        
        <table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
            <thead>
                <tr style='background: #f8fafc; border-bottom: 2px solid #cbd5e1;'>
                    <th style='padding: 10px; text-align: left;'>Sản phẩm</th>
                    <th style='padding: 10px; text-align: center;'>SL</th>
                    <th style='padding: 10px; text-align: right;'>Thành tiền</th>
                </tr>
            </thead>
            <tbody>";
            
    foreach ($order['items'] as $item) {
        $html .= "
                <tr style='border-bottom: 1px solid #f1f5f9;'>
                    <td style='padding: 10px;'>" . e($item['name']) . "</td>
                    <td style='padding: 10px; text-align: center;'>" . $item['quantity'] . "</td>
                    <td style='padding: 10px; text-align: right;'>" . formatPrice($item['price'] * $item['quantity']) . "</td>
                </tr>";
    }

    $html .= "
            </tbody>
        </table>

        <div style='text-align: right; margin-top: 20px; font-size: 16px;'>
            <p><strong>Tổng thanh toán: <span style='color: #dc2626; font-size: 20px;'>" . formatPrice($order['total']) . "</span></strong></p>
        </div>

        <div style='text-align: center; margin-top: 30px;'>
            <a href='" . SITE_URL . "/public/invoice.php?number=" . $order['order_number'] . "' style='background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;'>Xem Hóa Đơn Chi Tiết</a>
        </div>
        
        <p style='color: #64748b; font-size: 12px; text-align: center; margin-top: 30px;'>Đây là email tự động, vui lòng không trả lời. Xin cảm ơn!</p>
    </div>
    ";

    // Setup headers
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: V-Tech Store <no-reply@vtech.vn>\r\n";

    // XAMPP Localhost logging mechanism for testing (Ghi ra file log để dễ xem trên localhost)
    $cacheDir = __DIR__ . '/../../cache/emails';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }
    $logFile = $cacheDir . '/order_' . $order['order_number'] . '.html';
    @file_put_contents($logFile, $html);

    // Send email (suppress errors if configured improperly on localhost)
    $sent = @mail($to, $subject, $html, $headers);

    return $sent;
}
