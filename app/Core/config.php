<?php
// ============================================================
// includes/config.php — Cấu hình toàn bộ ứng dụng
// ============================================================

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'vtech_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Force UTF-8 character encoding for HTTP Headers
ini_set('default_charset', 'utf-8');
header('Content-Type: text/html; charset=utf-8');

// Site
define('SITE_URL', 'http://localhost/v_tech_store');
define('SITE_NAME', 'V-Tech Store');

// Flash sale countdown (ISO format)
define('FLASH_SALE_END', '2026-12-31 23:59:59');

// Pagination
define('PRODUCTS_PER_PAGE', 9);

// Session
define('SESSION_NAME', 'vtech_session');

// Upload
define('UPLOAD_DIR', __DIR__ . '/../../public/assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// VNPay Config
define('VNPAY_TMN_CODE', 'E5JKB3YF');
define('VNPAY_HASH_SECRET', 'SY36W82NLYLYVSOOPJLYN4GJWXZZX3HF');
define('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
define('VNPAY_RETURN_URL', SITE_URL . '/vnpay_return.php');

// VietQR Config
define('VIETQR_BANK_ID', 'MB');
define('VIETQR_ACCOUNT_NO', '88887138888');
define('VIETQR_ACCOUNT_NAME', 'LE DUC VUONG');
define('VIETQR_MEMO_PREFIX', 'VTECH');

// Error display (tắt trên production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
