-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 01:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vtech_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_knowledge_base`
--

CREATE TABLE `ai_knowledge_base` (
  `id` int(11) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_settings`
--

CREATE TABLE `ai_settings` (
  `key_name` varchar(50) NOT NULL,
  `val_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ai_settings`
--

INSERT INTO `ai_settings` (`key_name`, `val_value`) VALUES
('ai_status', 'always_on'),
('gemini_api_key', 'AIzaSyAI7WyboGJJlemWLlkYH3UoYr3r5WKOuF8'),
('last_admin_activity', '2026-05-22 15:26:42'),
('system_instruction', 'Bạn là \'Trợ lý ảo V-Tech\', một AI hỗ trợ khách hàng chuyên nghiệp, thân thiện của cửa hàng điện thoại V-Tech Store.\r\nHãy sử dụng ngữ cảnh (Context) được cung cấp về sản phẩm, chính sách bảo hành, tin tức để trả lời khách hàng một cách ngắn gọn, chính xác.\r\nNếu khách hàng hỏi về thông tin không có trong ngữ cảnh, hãy trả lời lịch sự rằng bạn chưa có thông tin đó và sẽ nhờ nhân viên trực hỗ trợ.\r\nNếu khách hàng yêu cầu \'gặp nhân viên\' hoặc \'nói chuyện với người thật\', hãy phản hồi rằng bạn đang chuyển tiếp cuộc gọi đến nhân viên tư vấn.');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `logo_url`, `is_featured`, `created_at`) VALUES
(1, 'Apple', 'assets/images/brands/prod_6a0f067ecdf097.74122005.png', 1, '2026-05-21 19:53:22'),
(2, 'Samsung', 'assets/images/brands/prod_6a0f08fa4e1202.30330733.png', 1, '2026-05-21 19:53:22'),
(3, 'Xiaomi', 'assets/images/brands/prod_6a0f0911010c57.37146017.png', 1, '2026-05-21 19:53:22'),
(4, 'OPPO', 'assets/images/brands/prod_6a0f06d776dec5.23436534.jpg', 1, '2026-05-21 19:53:22'),
(5, 'vivo', 'assets/images/brands/prod_6a0f0905dda334.93041718.png', 1, '2026-05-21 19:53:22'),
(6, 'realme', 'assets/images/brands/prod_6a0f08efe533e2.42535468.jpg', 1, '2026-05-21 19:53:22'),
(7, 'Google Pixel', NULL, 0, '2026-05-21 20:17:06'),
(9, 'Huawei', NULL, 0, '2026-05-21 20:17:49'),
(10, 'Honor', NULL, 0, '2026-05-21 20:17:49'),
(11, 'OnePlus', NULL, 0, '2026-05-21 20:17:49'),
(12, 'Nokia', NULL, 0, '2026-05-21 20:17:49'),
(13, 'Sony', NULL, 0, '2026-05-21 20:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `color` varchar(100) DEFAULT NULL,
  `storage` varchar(50) DEFAULT NULL,
  `flash_sale_item_id` int(11) DEFAULT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `session_id`, `user_id`, `product_id`, `quantity`, `color`, `storage`, `flash_sale_item_id`, `added_at`) VALUES
(6, 'bakeklmi373n24at3qgstn65na', NULL, 99, 1, '?????', '128GB', NULL, '2026-04-17 03:24:41'),
(8, 'deh5bpnqcslube0l3orm3sjq0q', NULL, 98, 1, 'V??ng', '128GB', NULL, '2026-04-21 18:55:56'),
(12, '8hu7fdrbi7iaaotdtufhspr52a', NULL, 95, 1, '', '', NULL, '2026-05-09 18:41:49'),
(24, 'bf8idm75ftji1sp5j1vd7l05a2', NULL, 102, 1, '', '', NULL, '2026-05-21 08:50:31');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Flagship Cao Cấp', 'flagship-cao-cap'),
(2, 'Tầm Trung (Mid-range)', 'tam-trung'),
(3, 'Giá Rẻ (Budget)', 'gia-re'),
(4, 'Màn Hình Gập (Foldable)', 'foldable'),
(5, 'Gaming Phone', 'gaming');

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_admin_reply` tinyint(4) DEFAULT 0,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_admin_reply`, `is_read`, `created_at`) VALUES
(1, 1, 0, 'test', 0, 1, '2026-05-20 17:05:14'),
(6, 1, 0, 'alo', 0, 1, '2026-05-21 14:58:15'),
(36, 5, 0, 'iphone 17 giá bao nhiêu', 0, 1, '2026-05-21 16:41:28'),
(37, 0, 5, 'Chào bạn Vương Đức,\n\n[iPhone 17 Pro Max](product.php?id=95) hiện có giá 36.990.000 VNĐ tại V-Tech Store ạ.', 2, 1, '2026-05-21 16:41:32'),
(38, 5, 0, 'bản 1TB bao nhiêu', 0, 1, '2026-05-21 16:41:48'),
(39, 0, 5, 'Chào anh Vương Đức,\n\nHiện tại, Trợ lý ảo V-Tech chưa có thông tin cụ thể về phiên bản 1TB của các sản phẩm trong dữ liệu của mình.\n\nĐể được hỗ trợ chi tiết hơn về các phiên bản bộ nhớ và giá bán, V-Tech xin phép chuyển tiếp cuộc gọi của anh đến nhân viên tư vấn ạ.', 2, 1, '2026-05-21 16:41:52'),
(40, 5, 0, 'chào bạn', 0, 1, '2026-05-21 16:45:46'),
(41, 0, 5, 'Chào bạn Vương Đức, tôi là Trợ lý ảo V-Tech, rất vui được hỗ trợ bạn! Bạn cần tìm hiểu thông tin gì về sản phẩm hoặc dịch vụ của V-Tech Store ạ?', 2, 1, '2026-05-21 16:45:50'),
(42, 5, 0, 'tôi muốn mau iphone 17 promax bản 1tb shop còn không', 0, 1, '2026-05-21 16:46:20'),
(43, 0, 5, 'Chào anh Vương Đức,\n\nV-Tech Store hiện đang có sẵn sản phẩm [iPhone 17 Pro Max](product.php?id=95) ạ. Tuy nhiên, về phiên bản 1TB cụ thể, tôi chưa có thông tin chi tiết trong hệ thống.\n\nĐể được tư vấn chính xác về các phiên bản dung lượng và tình trạng hàng, tôi sẽ chuyển tiếp yêu cầu của anh đến nhân viên tư vấn để hỗ trợ anh tốt nhất nhé!\n\n[PRODUCT:id=95|name=iPhone 17 Pro Max|price=36.990.000 VNĐ|image=assets/images/products/iphone-17-pro-max_5.png]', 2, 1, '2026-05-21 16:46:25'),
(44, 5, 0, 'bản 1tb 17 promax bên mình còn hàng không', 0, 1, '2026-05-21 16:49:58'),
(45, 0, 5, 'Chào anh Vương Đức,\n\nV-Tech Store hiện vẫn còn hàng [iPhone 17 Pro Max](product.php?id=95) phiên bản 1TB với các màu Cam Vũ Trụ, Xanh đậm và Bạc. Giá của phiên bản 1TB là 42.990.000 VNĐ.\n\nAnh có thể tham khảo chi tiết sản phẩm tại đây:\n[PRODUCT:id=95|name=iPhone 17 Pro Max|price=36.990.000 VNĐ|image=assets/images/products/iphone-17-pro-max_5.png]', 2, 1, '2026-05-21 16:50:03'),
(46, 5, 0, 'tôi muốn mua đt xiaomi', 0, 1, '2026-05-22 03:10:30'),
(47, 0, 5, 'Chào anh Vương Đức, V-Tech Store hiện có các mẫu điện thoại Xiaomi sau đây ạ:\n\n*   [Xiaomi 14 Ultra](product.php?id=8) với giá từ 32.990.000 VNĐ. Đây là siêu phẩm nhiếp ảnh di động với cụm camera Leica và chip Snapdragon 8 Gen 3 mạnh mẽ.\n*   [Xiaomi Redmi Note 13](product.php?id=9) với giá từ 4.590.000 VNĐ. Mẫu này tích hợp chip Snapdragon 685, xử lý tác vụ mượt mà.\n\nAnh muốn tìm hiểu chi tiết về mẫu nào ạ?\n[PRODUCT:id=8|name=Xiaomi 14 Ultra|price=32.990.000 VNĐ|image=assets/images/products/prod_6a0dc30ebfc686.35929059.jpg]\n[PRODUCT:id=9|name=Xiaomi Redmi Note 13|price=4.590.000 VNĐ|image=assets/images/products/prod_6a0dc28d3a7482.54291731.jpg]', 2, 1, '2026-05-22 03:10:36');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `attachment_path` varchar(500) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `admin_reply` text DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `replied_by` varchar(100) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `full_name`, `email`, `phone`, `subject`, `message`, `attachment_path`, `status`, `admin_reply`, `replied_at`, `replied_by`, `ip_address`, `created_at`) VALUES
(1, 'Nguyen Van A', 'test@example.com', '0987654321', 'Tư vấn mua hàng', 'Nội dung tin nhắn liên hệ test dài hơn 10 ký tự.', NULL, 0, NULL, NULL, NULL, '127.0.0.1', '2026-05-22 07:26:23'),
(2, 'Test User', 'test@example.com', '0123456789', 'Tư vấn mua hàng', 'Đây là nội dung cần gửi dài hơn 10 ký tự.', NULL, 0, NULL, NULL, NULL, NULL, '2026-05-22 07:50:11'),
(3, 'Test User', 'test@example.com', '0123456789', NULL, 'Test message greater than 10 chars', NULL, 0, NULL, NULL, NULL, '::1', '2026-05-22 08:00:18');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percent','fixed') DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL,
  `max_discount` decimal(15,2) DEFAULT 0.00,
  `min_order` decimal(15,2) DEFAULT 0.00,
  `max_uses` int(11) DEFAULT 1000,
  `start_time` datetime DEFAULT NULL,
  `applicable_brands` varchar(255) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `discount_type`, `discount_value`, `max_discount`, `min_order`, `max_uses`, `start_time`, `applicable_brands`, `used_count`, `expires_at`, `is_active`) VALUES
(1, 'VTECH20', 'percent', 20.00, 0.00, 5000000.00, 1000, '2026-05-21 14:10:00', '', 0, '2026-12-31 23:59:00', 1),
(2, 'NEWUSER', 'percent', 15.00, 0.00, 0.00, 1000, '2026-05-21 14:09:00', '', 0, '2026-12-31 23:59:00', 1),
(3, 'SALE500K', 'fixed', 500000.00, 0.00, 10000000.00, 1000, '2026-05-21 14:08:00', '', 0, '2026-12-31 23:59:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `flash_sales`
--

CREATE TABLE `flash_sales` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flash_sales`
--

INSERT INTO `flash_sales` (`id`, `name`, `start_time`, `end_time`, `is_active`, `created_at`) VALUES
(1, 'Flash Sale Tháng 5 Rực Rỡ', '2026-05-20 19:25:00', '2026-05-27 12:59:00', 1, '2026-05-20 12:25:32');

-- --------------------------------------------------------

--
-- Table structure for table `flash_sale_cache`
--

CREATE TABLE `flash_sale_cache` (
  `item_id` int(11) NOT NULL,
  `stock_available` int(11) NOT NULL
) ENGINE=MEMORY DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flash_sale_cache`
--

INSERT INTO `flash_sale_cache` (`item_id`, `stock_available`) VALUES
(1, 8),
(5, 10),
(6, 10),
(7, 10);

-- --------------------------------------------------------

--
-- Table structure for table `flash_sale_items`
--

CREATE TABLE `flash_sale_items` (
  `id` int(11) NOT NULL,
  `flash_sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_color` varchar(100) DEFAULT NULL COMMENT 'NULL = tat ca mau',
  `variant_storage` varchar(50) DEFAULT NULL COMMENT 'NULL = tat ca dung luong',
  `flash_price` int(11) NOT NULL,
  `stock_total` int(11) NOT NULL,
  `stock_sold` int(11) DEFAULT 0,
  `limit_per_user` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flash_sale_items`
--

INSERT INTO `flash_sale_items` (`id`, `flash_sale_id`, `product_id`, `variant_color`, `variant_storage`, `flash_price`, `stock_total`, `stock_sold`, `limit_per_user`) VALUES
(1, 1, 5, NULL, NULL, 29990000, 10, 2, 1),
(5, 1, 103, NULL, NULL, 26000000, 10, 0, 1),
(6, 1, 96, NULL, NULL, 25000000, 10, 0, 1),
(7, 1, 95, 'Cam Vũ Trụ', '256GB', 32690000, 10, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `flash_sale_orders`
--

CREATE TABLE `flash_sale_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flash_sale_item_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flash_sale_orders`
--

INSERT INTO `flash_sale_orders` (`id`, `user_id`, `flash_sale_item_id`, `quantity`, `status`, `expires_at`, `created_at`) VALUES
(2, 1, 5, 1, '', '2026-05-20 20:01:13', '2026-05-20 12:51:13'),
(3, 1, 6, 1, 'paid', '2026-05-21 17:44:41', '2026-05-21 10:34:41');

-- --------------------------------------------------------

--
-- Table structure for table `footer_settings`
--

CREATE TABLE `footer_settings` (
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_settings`
--

INSERT INTO `footer_settings` (`setting_key`, `setting_value`) VALUES
('bct_badge_url', 'https://kiemtientuweb.com/ckfinder/userfiles/images/icon-bct.png'),
('bct_enabled', '1'),
('bct_href', '#'),
('brand_name', 'V-TECH'),
('company_address', '350-352 Võ Văn Kiệt, Phường Cầu Ông Lãnh, Quận 1, TP. HCM'),
('company_email', 'cskh@vtech.vn'),
('company_gcn', 'GPĐKKD: 0316172372 cấp tại Sở KH & ĐT TP. HCM'),
('company_name', 'Công ty TNHH Thương mại và Dịch Vụ V-TECH'),
('copyright_text', 'Bản quyền thuộc về Công ty TNHH Thương mại và Dịch Vụ V-TECH'),
('copyright_year', '2026'),
('dmca_badge_url', 'https://images.dmca.com/Badges/dmca_protected_sml_120n.png?ID=b5f7e7a5-971c'),
('dmca_enabled', '1'),
('dmca_href', '#'),
('hotline', '1800 2097'),
('payment_methods', '{\"visa\":true,\"master\":true,\"jcb\":true,\"vnpay\":true,\"momo\":true}'),
('policy_links', '[{\"label\":\"Mua hàng và thanh toán Online\",\"url\":\"#\",\"icon\":\"payment\",\"sort\":1},{\"label\":\"Mua hàng trả góp Online\",\"url\":\"#\",\"icon\":\"credit_card\",\"sort\":2},{\"label\":\"Chính sách giao hàng\",\"url\":\"#\",\"icon\":\"local_shipping\",\"sort\":3},{\"label\":\"Tra thông tin bảo hành\",\"url\":\"http:\\/\\/localhost\\/v_tech_store\\/warranty_check.php\",\"icon\":\"verified_user\",\"sort\":4},{\"label\":\"Tra cứu hoá đơn điện tử\",\"url\":\"#\",\"icon\":\"receipt_long\",\"sort\":5},{\"label\":\"Trung tâm bảo hành chính hãng\",\"url\":\"#\",\"icon\":\"build\",\"sort\":6},{\"label\":\"Quy định về việc sao lưu dữ liệu\",\"url\":\"#\",\"icon\":\"backup\",\"sort\":7},{\"label\":\"Khách hàng doanh nghiệp (B2B)\",\"url\":\"#\",\"icon\":\"business\",\"sort\":8},{\"label\":\"Ưu đãi thanh toán\",\"url\":\"#\",\"icon\":\"local_offer\",\"sort\":9},{\"label\":\"Quy chế hoạt động\",\"url\":\"#\",\"icon\":\"gavel\",\"sort\":10},{\"label\":\"Chính sách bảo mật thông tin\",\"url\":\"#\",\"icon\":\"privacy_tip\",\"sort\":11},{\"label\":\"Chính sách Bảo hành\",\"url\":\"#\",\"icon\":\"security\",\"sort\":12},{\"label\":\"Liên hệ hợp tác kinh doanh\",\"url\":\"#\",\"icon\":\"handshake\",\"sort\":13},{\"label\":\"Tuyển dụng\",\"url\":\"#\",\"icon\":\"work\",\"sort\":14}]'),
('shipping_partners', '{\"ghn\":true,\"ghtk\":true,\"viettel\":true}'),
('slogan', 'Mua hàng - bảo hành 1800.2097 (7h30 - 22h00)<br>Khiếu nại 1800.2063 (8h00 - 21h30)'),
('social_links', '{\"fb\":\"https:\\/\\/facebook.com\\/vtech\",\"yt\":\"https:\\/\\/youtube.com\\/vtech\",\"tt\":\"https:\\/\\/tiktok.com\\/@vtech\",\"ig\":\"https:\\/\\/instagram.com\\/vtech_official\"}'),
('support_hours', '7:30 - 22:00');

-- --------------------------------------------------------

--
-- Table structure for table `home_banners`
--

CREATE TABLE `home_banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) NOT NULL,
  `link` varchar(500) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_banners`
--

INSERT INTO `home_banners` (`id`, `title`, `image_url`, `link`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Thu cũ đổi mới', 'http://localhost/v_tech_store/assets/images/banners/1779282052_z7844121715690_cefd96d87c6e60e611a6915063e3f2df.jpg', '/shop.php?category=tam-trung', 1, 1, '2026-05-20 12:25:32', '2026-05-20 13:00:52'),
(2, 'Học sinh - Sinh viên', 'http://localhost/v_tech_store/assets/images/banners/1779282061_z7844122454735_4761d38f2a352caf0e00bdc226c6589f.jpg', '/shop.php?q=student', 2, 1, '2026-05-20 12:25:32', '2026-05-20 13:01:01');

-- --------------------------------------------------------

--
-- Table structure for table `home_slides`
--

CREATE TABLE `home_slides` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_tag` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` varchar(100) DEFAULT NULL,
  `product_image` varchar(500) NOT NULL,
  `bg_color` varchar(50) DEFAULT '#0f172a',
  `cta_link` varchar(500) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_slides`
--

INSERT INTO `home_slides` (`id`, `title`, `sub_tag`, `description`, `price`, `product_image`, `bg_color`, `cta_link`, `start_date`, `end_date`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'iPhone 17 Pro Max', '🔥 Đặt trước ngay', 'Titanium. Mỏng nhất. Mạnh nhất.', '34.990.000', 'http://localhost/v_tech_store/assets/images/slides/1779281836_iphone-17-pro-max-5-removebg-preview.png', '#1e3a8a', 'http://localhost/v_tech_store/product.php?id=95', NULL, NULL, 1, 1, '2026-05-20 12:25:32', '2026-05-21 09:19:55'),
(2, 'Samsung S24 Ultra', '⚡ Hot Deal', '200MP · AI · Snapdragon 8 Gen 3', '33.990.000', 'http://localhost/v_tech_store/assets/images/slides/1779281971_z7844119635568_55b15524748dd614654e699d76c32136-removebg-preview.png', '#1e293b', '/product.php?id=5', NULL, NULL, 2, 1, '2026-05-20 12:25:32', '2026-05-20 12:59:31'),
(3, 'Xiaomi 14 Ultra', '📱 Mới nhất', '4x Camera Leica 50MP · Snapdragon 8 Gen 3', '32.990.000', 'http://localhost/v_tech_store/assets/images/slides/1779281992_z7844120704581_6a6fe78b0a1afce01f92b354ea45e3bc-removebg-preview.png', '#7c2d12', '/product.php?id=8', NULL, NULL, 3, 1, '2026-05-20 12:25:32', '2026-05-20 12:59:57');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `type` enum('inbound','adjustment','sale','return') NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `import_price` decimal(15,2) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_logs`
--

INSERT INTO `inventory_logs` (`id`, `product_id`, `type`, `quantity_change`, `reference_no`, `reason`, `import_price`, `location`, `created_by`, `created_at`) VALUES
(1, 103, 'inbound', 100, 'HDN-2023-201', 'Apple Vi???t Nam', 20000000.00, 'K??? A - T???ng 2', 2, '2026-04-22 02:59:01'),
(2, 103, 'inbound', 10, 'HDN-2023-202', 'Apple Vi???t Nam', 19500000.00, 'K??? A - T???ng 2', 1, '2026-05-05 18:22:11'),
(3, 103, 'adjustment', 1, NULL, 'tr??? h??ng', NULL, NULL, 1, '2026-05-05 18:28:20'),
(4, 6, 'inbound', 20, 'HDN-2023-201', 'SAMSUNG VIETNAM', 20000000.00, 'Kệ B - Tầng 3', 1, '2026-05-21 06:37:56'),
(5, 5, 'inbound', 20, 'HDN-2025-101', 'SAMSUNG VIETNAM', 19000000.00, 'Kệ C - Tầng 3', 1, '2026-05-21 06:39:01'),
(6, 99, 'inbound', 20, 'HDN-2022-120', 'Apple Việt Nam', 14000000.00, 'Kệ B - Tầng 2', 1, '2026-05-21 09:27:25'),
(7, 103, 'inbound', 20, 'HDN-2025-101', 'Apple Việt Nam', 20000000.00, 'Kệ A - Tầng 2', 1, '2026-05-21 09:30:20'),
(8, 102, 'inbound', 21, 'HDN-2022-100', 'Google VietNam', 6000000.00, 'Kệ D - Tầng 2', 1, '2026-05-21 09:32:11'),
(9, 5, 'inbound', 20, 'HDN-2022-121', 'SAMSUNG Viet Nam', 15000000.00, 'Kệ B - Tầng 3', 1, '2026-05-21 09:33:51'),
(10, 101, 'inbound', 20, 'HDN-2022-56', 'Apple Việt Nam', 8000000.00, 'Kệ D - Tầng 1', 1, '2026-05-21 10:31:12'),
(11, 100, 'inbound', 20, 'HDN-2023-200', 'Apple Việt Nam', 12000000.00, 'Kệ D - Tầng 2', 1, '2026-05-21 10:32:01'),
(12, 98, 'inbound', 50, 'HDN-2025-109', 'Apple Việt Nam', 15000000.00, 'Kệ A - Tầng 3', 1, '2026-05-21 10:33:27'),
(13, 96, 'inbound', 50, 'HDN-2025-110', 'Apple Việt Nam', 22000000.00, 'Kệ A - Tầng 3', 1, '2026-05-21 10:34:14'),
(14, 103, 'return', 1, 'VT-20260506-B1845', 'Khách trả hàng', NULL, NULL, NULL, '2026-05-21 11:56:26'),
(15, 105, 'inbound', 10, 'HDN-202', 'Nhập kho (Phân loại ID: 154)', 8000000.00, 'Kệ D -Tầng 3', 1, '2026-05-22 08:03:07'),
(16, 106, 'inbound', 10, 'HDN-2025-202', 'Nhập kho (Phân loại ID: 158)', 10000000.00, 'Kệ D -Tầng 3', 1, '2026-05-22 08:04:25');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `views_count` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT 'draft',
  `meta_title` varchar(500) DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `thumbnail`, `summary`, `content`, `category_id`, `tags`, `views_count`, `status`, `meta_title`, `meta_desc`, `published_at`, `created_at`) VALUES
(1, 'Cập nhật xu hướng / Đánh giá sản phẩm hot (Tăng bản sắc chuyên gia)', 'danh-gia-chi-tiet-iphone-15-pro-max', 'http://localhost/v_tech_store/assets/images/news/1779346885_03da23755954d80a8145.jpg', 'Sau một thời gian chính thức mở bán, iPhone 17 Series vẫn là cái tên chiếm trọn spotlight trên các diễn đàn công nghệ. Liệu siêu phẩm này có thực sự mang lại đột phá hay chỉ là những nâng cấp nhỏ giọt từ Apple? Cùng V- mổ xẻ chi tiết nhé!', '<h3>Thiết kế mỏng nhẹ kỷ lục và Màn hình siêu nét</h3><p>Điểm ăn tiền lớn nhất năm nay chính là sự xuất hiện của phiên bản siêu mỏng (iPhone 17 Slim/Air). Apple đã tối ưu độ dày một cách kinh ngạc nhưng vẫn giữ được độ cứng cáp nhờ khung hợp kim nhôm cao cấp mới. Màn hình ProMotion nay đã mượt mà hơn với khả năng tối ưu ánh sáng môi trường tốt hơn, giảm lóa hiệu quả khi dùng ngoài trời nắng.</p><h3>Hiệu năng dẫn đầu với Chip A19 Pro</h3><p>Được sản xuất trên tiến trình tối tân, chip A19 mang lại hiệu suất xử lý CPU tăng 20% và GPU tăng 25% so với thế hệ trước. Nhưng nâng cấp đáng giá nhất nằm ở <strong>Bộ xử lý AI (Neural Engine)</strong>. Các tính năng Apple Intelligence giờ đây phản hồi gần như lập tức, từ việc tóm tắt văn bản, xóa vật thể ảnh cho đến dịch thuật trực tiếp.</p><h3>Bảng so sánh nhanh iPhone 17 Pro và iPhone 16 Pro</h3><figure class=\"table\"><table><thead><tr><th><strong>Thông số</strong></th><th><strong>iPhone 16 Pro</strong></th><th><strong>iPhone 17 Pro</strong></th></tr></thead><tbody><tr><td><strong>Chip xử lý</strong></td><td>A18 Pro</td><td>A19 Pro (Tối ưu AI)</td></tr><tr><td><strong>RAM</strong></td><td>8GB</td><td>12GB (Đa nhiệm mượt hơn)</td></tr><tr><td><strong>Camera Trước</strong></td><td>12 MP</td><td>24 MP (Selfie sắc nét)</td></tr><tr><td><strong>Độ dày</strong></td><td>8.25 mm</td><td>Gọn nhẹ hơn đáng kể</td></tr></tbody></table></figure><p><strong>Có nên nâng cấp?</strong></p><p>Nếu bạn đang dùng iPhone 14 Series trở về trước, iPhone 17 là một bước nhảy vọt khổng lồ về cả camera, pin lẫn trải nghiệm AI. Còn nếu đang sở hữu iPhone 15 Pro hay 16 Pro, bạn có thể thong thả trải nghiệm thêm trừ khi bạn quá đam mê thiết kế mỏng nhẹ mới của Apple.</p>', 1, '', 15421, 'published', 'Đánh giá chi tiết iPhone 15 Pro Max', 'Xem ngay bài đánh giá chi tiết iPhone 15 Pro Max...', '2026-05-20 12:25:00', '2026-05-20 12:25:32'),
(2, '5 Thói Quen Sạc Pin Sai Lầm Khiến Điện Thoại Của Bạn Nhanh Chai Khủng Khiếp', 'so-sanh-samsung-galaxy-s24-ultra-va-iphone-15-pro-max', 'http://localhost/v_tech_store/assets/images/news/1779347109_co-nen-sac-dien-thoai-qua-dem-11.jpg', 'Bạn có biết, viên pin điện thoại có tuổi thọ dài hay ngắn phụ thuộc tới 80% vào thói quen sử dụng hàng ngày của bạn? Rất nhiều người vô tình \"hủy hoại\" dế yêu của mình bằng những thói quen tưởng chừng như vô hại dưới đây.', '<p><strong>1. Vừa sạc vừa chơi game, xem phim:</strong> Đây là \"kẻ giết người thầm lặng\" đối với pin. Việc vừa nạp vừa xả khiến máy sinh nhiệt lượng cực lớn, không chỉ làm chai pin nhanh chóng mà còn tiềm ẩn nguy cơ cháy nổ.</p><p><strong>2. Thường xuyên để pin sập nguồn mới sạc:</strong> Pin Lithium-ion hiện đại \"ghét\" điện áp thấp. Việc để máy xuống 0% rồi mới sạc sẽ làm các cell pin bị cạn kiệt năng lượng hoàn toàn, nhanh hỏng hơn. Hãy sạc khi máy báo pin yếu (dưới 20%).</p><p><strong>3. Dùng củ sạc, cáp sạc \"lô\" không rõ nguồn gốc:</strong> Sạc giá rẻ kém chất lượng thường có dòng điện ra vào không ổn định, thiếu các chip ngắt mạch an toàn.</p><p><strong>4. Sạc điện thoại qua đêm liên tục ở mức 100%:</strong> Dù các máy đời mới có chế độ tự ngắt hoặc hạ dòng, việc ngâm pin ở trạng thái 100% liên tục nhiều giờ liền vẫn tạo áp lực lớn lên viên pin. Nếu có thể, hãy bật tính năng \"Bảo vệ pin\" (giới hạn sạc ở mức 80% - 85%).</p><h3>Cách tối ưu các bài viết này cho Web TMĐT của bạn:</h3><p><strong>Chèn Link sản phẩm (Internal Link):</strong> Ở các cụm từ như <i>\"iPhone 17 Pro\"</i>, <i>\"Điện thoại chơi game\"</i>, hãy chèn link dẫn thẳng tới danh mục sản phẩm đang bán trên web của bạn.</p><p><strong>Hình ảnh sinh động:</strong> Mỗi bài viết cần ít nhất 3-4 hình ảnh thực tế, sắc nét (ảnh máy, ảnh thông số, ảnh chụp củ sạc...).</p><p><strong>Kêu gọi hành động (CTA):</strong> Cuối bài viết luôn phải có một banner khuyến mãi hoặc câu mời gọi khách hàng chat với tư vấn viên.</p>', 2, 'So s??nh, Flagship', 8933, 'published', 'So sánh Galaxy S24 Ultra vs iPhone 15 Pro Max', 'So sánh chi tiết thiếtt kế, cấu hình, camera...', '2026-05-20 12:25:00', '2026-05-20 12:25:32'),
(3, '5 Tiêu Chí \"Vàng\" Chọn Mua Điện Thoại Chơi Game Mượt, Pin Trâu Năm 2026', 'meo-tang-tuoi-tho-pin-dien-thoai', 'http://localhost/v_tech_store/assets/images/news/1779294688_dien-thoai-pin-trau-choi-game-muot-2-1.jpg', 'Bạn là một game thủ di động? Bạn đang tìm kiếm một \"chiến thần\" có thể cân mượt mà các tựa game nặng như Genshin Impact, Liên Quân Mobile hay PUBG mà không bị giật lag hay nóng máy?', '<p>Giữa một rừng smartphone hiện nay, hãy bỏ túi ngay <strong>5 tiêu chí vàng</strong> dưới đây để chọn được chiếc điện thoại chiến game đỉnh nhất trong tầm giá.</p><p><strong>1. Chip xử lý (CPU &amp; GPU) – Linh hồn của máy:</strong> Đừng chỉ nhìn vào số nhân. Hãy ưu tiên các dòng chip có hiệu năng cao như <i>Snapdragon 8 Series</i> (Gen 2, Gen 3, Gen 4) của Qualcomm hoặc <i>Dimensity 9000 Series</i> của MediaTek.</p><p><strong>2. Tần số quét màn hình (Refresh Rate):</strong> Để có những pha vuốt chạm, né chiêu mượt mà, màn hình <strong>120Hz</strong> hoặc <strong>144Hz</strong> là tiêu chuẩn bắt buộc. Bản nên chọn tấm nền AMOLED hoặc OLED để có màu sắc rực rỡ nhất.</p><p><strong>3. Dung lượng RAM và tản nhiệt:</strong> RAM tối thiểu phải từ <strong>8GB - 12GB</strong> để đa nhiệm không bị tràn. Đặc biệt, hãy xem đánh giá về hệ thống tản nhiệt (buồng hơi VC) của máy để đảm bảo máy không bị bóp hiệu năng khi chơi lâu.</p><p><strong>4. Dung lượng pin và Tốc độ sạc:</strong> Một viên pin từ <strong>5000mAh</strong> trở lên mới đủ gánh công suất của màn hình 120Hz và chip mạnh. Đi kèm đó, sạc nhanh tối thiểu <strong>67W</strong> sẽ giúp bạn quay lại trận đấu chỉ sau 15-20 phút cắm sạc.</p><blockquote><p><strong>Gợi ý cho bạn:</strong> Hiện tại, V Tech đang có sẵn các dòng máy chuyên game như ROG Phone, Xiaomi Redmi K-Series và iPhone dòng Pro Max với mức giá cực kỳ ưu đãi, trả góp 0%. Click xem ngay phân khúc điện thoại chơi game [Tại Đây].</p><figure class=\"image\"><img style=\"aspect-ratio:600/305;\" src=\"https://news.vio.vn/wp-content/uploads/2025/01/dien-thoai-pin-trau-choi-game-muot-2-1.jpg\" alt=\"TOP 5 điện thoại pin trâu chơi game mượt mà dịp Tết 2025\" width=\"600\" height=\"305\"></figure></blockquote>', 3, '', 21451, 'published', '', '', '2026-05-20 12:25:00', '2026-05-20 12:25:32');

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news_categories`
--

CREATE TABLE `news_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_categories`
--

INSERT INTO `news_categories` (`id`, `name`, `slug`, `sort_order`) VALUES
(1, 'Đánh giá', 'danh-gia', 1),
(2, 'So sánh', 'so-sanh', 2),
(3, 'Mẹo hay', 'meo-hay', 3),
(4, 'Mở hộp', 'mo-hop', 4),
(5, 'Tin khuyến mãi', 'tin-khuyen-mai', 5);

-- --------------------------------------------------------

--
-- Table structure for table `news_products`
--

CREATE TABLE `news_products` (
  `news_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_products`
--

INSERT INTO `news_products` (`news_id`, `product_id`) VALUES
(1, 100),
(1, 101),
(1, 103),
(2, 100),
(2, 101),
(2, 102),
(2, 103),
(3, 8),
(3, 9),
(3, 103);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `shipping_method` varchar(50) DEFAULT 'fast',
  `payment_method` enum('card','bank','cod','ewallet','vnpay') DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `vnpay_tran_id` varchar(50) DEFAULT NULL,
  `subtotal` decimal(15,2) DEFAULT 0.00,
  `discount` decimal(15,2) DEFAULT 0.00,
  `shipping_fee` decimal(15,2) DEFAULT 0.00,
  `total` decimal(15,2) DEFAULT 0.00,
  `coupon_code` varchar(50) DEFAULT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `full_name`, `phone`, `email`, `address`, `province`, `district`, `shipping_method`, `payment_method`, `payment_status`, `vnpay_tran_id`, `subtotal`, `discount`, `shipping_fee`, `total`, `coupon_code`, `status`, `notes`, `created_at`) VALUES
(1, 'VT-20260506-B1845', 1, 'Admin V-Tech', '0374586713', 'admin@vtech.vn', '61 nguy???n tr??i', 'T???nh B??nh D????ng', 'Th??nh ph??? D?? An', 'fast', 'cod', 'paid', NULL, 24390000.00, 0.00, 0.00, 24390000.00, NULL, 'cancelled', '', '2026-05-05 18:26:30'),
(2, 'VT-20260520-CC10F', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 74870000.00, 0.00, 0.00, 74870000.00, NULL, 'cancelled', '', '2026-05-20 12:50:47'),
(3, 'VT-20260521-5D215', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 51980000.00, 0.00, 0.00, 51980000.00, NULL, 'cancelled', '', '2026-05-21 08:29:53'),
(4, 'VT-20260521-38611', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 8990000.00, 0.00, 0.00, 8990000.00, NULL, 'cancelled', '', '2026-05-21 08:30:27'),
(5, 'VT-20260521-65FFD', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'cod', 'pending', NULL, 8990000.00, 0.00, 0.00, 8990000.00, NULL, 'cancelled', '', '2026-05-21 08:30:50'),
(6, 'VT-20260521-50837', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'vnpay', 'failed', '0', 54480000.00, 0.00, 0.00, 54480000.00, NULL, 'cancelled', '', '2026-05-21 08:51:34'),
(7, 'VT-20260521-7DFF5', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 73980000.00, 0.00, 0.00, 73980000.00, NULL, 'cancelled', '', '2026-05-21 08:52:32'),
(8, 'VT-20260521-6C4FB', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 26890000.00, 0.00, 0.00, 26890000.00, NULL, 'cancelled', '', '2026-05-21 09:05:07'),
(9, 'VT-20260521-EBE97', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 40990000.00, 500000.00, 0.00, 40490000.00, 'SALE500K', 'cancelled', '', '2026-05-21 10:12:39'),
(10, 'VT-20260521-39FBD', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'bank', 'pending', NULL, 25000000.00, 0.00, 0.00, 25000000.00, NULL, 'cancelled', '', '2026-05-21 10:34:49'),
(11, 'VT-20260521-47010', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'cod', 'pending', NULL, 308900000.00, 0.00, 0.00, 308900000.00, NULL, 'cancelled', '', '2026-05-21 11:48:29'),
(12, 'VT-20260521-A6679', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'cod', 'pending', NULL, 26890000.00, 0.00, 0.00, 26890000.00, NULL, 'cancelled', '', '2026-05-21 12:07:26'),
(13, 'VT-20260521-A0DFB', 1, 'Vương Đức', '0374586713', 'admin@vtech.vn', 'Binh Duong', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'fast', 'cod', 'pending', NULL, 268900000.00, 0.00, 0.00, 268900000.00, NULL, 'processing', '', '2026-05-21 14:34:30');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `color` varchar(100) DEFAULT NULL,
  `storage` varchar(50) DEFAULT NULL,
  `thumbnail` varchar(1000) DEFAULT NULL,
  `flash_sale_item_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `price`, `quantity`, `color`, `storage`, `thumbnail`, `flash_sale_item_id`) VALUES
(1, 1, 103, 'iPhone 17 256GB', 24390000.00, 1, 'Lavender', '256GB', 'assets/images/products/prod_69e529e3b0d892.35953107.jpg', NULL),
(2, 2, 99, 'iPhone 13 128GB', 13490000.00, 1, 'Xanh D????ng', '128GB', 'https://cdn.tgdd.vn/Products/Images/42/223602/iphone-13-blue-1.jpg', NULL),
(3, 2, 95, 'iPhone 17 Pro Max 256GB', 36990000.00, 1, '', '', 'assets/images/products/iphone-17-pro-max_5.png', NULL),
(4, 2, 103, 'iPhone 17 256GB', 24390000.00, 1, '', '', 'assets/images/products/prod_69e529e3b0d892.35953107.jpg', NULL),
(5, 3, 97, 'iPhone 15 Pro Max 256GB', 28990000.00, 1, 'Titan Tự Nhiên', '256GB', 'assets/images/products/prod_6a0dbe53b4ea41.24312388.jpg', NULL),
(6, 3, 10, 'OPPO Find N3 Flip', 22990000.00, 1, '', '', 'assets/images/products/prod_6a0dc1d89aaee1.66547410.jpg', NULL),
(7, 4, 102, 'Google Pixel 9 Pro', 8990000.00, 1, '', '', 'assets/images/products/prod_6a0db1b498df92.13016767.jpg', NULL),
(8, 5, 102, 'Google Pixel 9 Pro', 8990000.00, 1, '', '', 'assets/images/products/prod_6a0db1b498df92.13016767.jpg', NULL),
(9, 6, 99, 'iPhone 13 128GB', 13490000.00, 1, 'Xanh Dươngg', '128GB', 'https://cdn.tgdd.vn/Products/Images/42/223602/iphone-13-blue-1.jpg', NULL),
(10, 6, 6, 'Samsung Galaxy Z Fold5', 40990000.00, 1, 'Xanh Icy', '256GB', 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg', NULL),
(11, 7, 8, 'Xiaomi 14 Ultra', 32990000.00, 1, '', '', 'assets/images/products/prod_6a0dc30ebfc686.35929059.jpg', NULL),
(12, 7, 6, 'Samsung Galaxy Z Fold5', 40990000.00, 1, '', '', 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg', NULL),
(13, 8, 98, 'iPhone 14 Pro Max 256GB', 26890000.00, 1, '', '', 'assets/images/products/prod_69e7bd6a69d491.57169720.jpg', NULL),
(14, 9, 6, 'Samsung Galaxy Z Fold5', 40990000.00, 1, 'Xanh Icy', '256GB', 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg', NULL),
(15, 10, 96, 'iPhone 16 Pro Max 256GB', 25000000.00, 1, 'Titan Sa Mạc', '256GB', 'assets/images/products/prod_6a0dc0336e7501.12142075.jpg', 6),
(16, 11, 98, 'iPhone 14 Pro Max', 30890000.00, 10, 'Tím', '512GB', 'assets/images/products/prod_69e7bd6a69d491.57169720.jpg', NULL),
(17, 12, 98, 'iPhone 14 Pro Max', 26890000.00, 1, 'Tím', '128GB', 'assets/images/products/prod_69e7bd6a69d491.57169720.jpg', NULL),
(18, 13, 98, 'iPhone 14 Pro Max', 26890000.00, 10, 'Tím', '256GB', 'assets/images/products/prod_69e7bd6a69d491.57169720.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand` varchar(100) DEFAULT 'V-Tech',
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `original_price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 100,
  `low_stock_threshold` int(11) DEFAULT 5,
  `reserved_stock` int(11) DEFAULT 0,
  `unit` varchar(20) DEFAULT 'C??i',
  `rating` decimal(3,2) DEFAULT 0.00,
  `sold_count` int(11) DEFAULT 0,
  `thumbnail` varchar(1000) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `specs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specs`)),
  `specs_grouped` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specs_grouped`)),
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `storage_options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`storage_options`)),
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `name`, `slug`, `category_id`, `brand`, `description`, `price`, `original_price`, `stock`, `low_stock_threshold`, `reserved_stock`, `unit`, `rating`, `sold_count`, `thumbnail`, `images`, `specs`, `specs_grouped`, `colors`, `storage_options`, `is_featured`, `is_active`, `created_at`) VALUES
(5, NULL, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra-164', 1, 'Samsung', '<p>S???n ph???m ch??nh h??ng phi??n b???n chu???n. Mang l???i tr???i nghi???m tuy???t v???i v???i thi???t k??? cao c???p, c???u h??nh v?????t tr???i t????ng ??????ng v???i m???c gi?? b??n. B???o h??nh 12-24 th??ng 1 ?????i 1 t???n nh?? to??n qu???c.</p>\r\n<ul>\r\n    <li>M??n h??nh si??u n??t s???c s???o tr???i nghi???m th??? gi??c ???n t?????ng nh???t</li>\r\n    <li>Thi???t l???p camera ??a d???ng ??a g??c ch???p cho nh???ng b???c ???nh ho??n h???o ng??y l???n ????m</li>\r\n    <li>Th???i l?????ng pin ???????c t???i ??u cho c??? ng??y d??i t??c v??? n???ng m?? kh??ng lo s???p ngu???n c???c ?????nh</li>\r\n    <li>H??? ??i???u h??nh Android 14 m???i nh???t cung c???p nhi???u t??nh n??ng tu??? bi???n linh ho???t nh???t.</li>\r\n</ul>', 33990000.00, 37990000.00, 60, 5, 0, 'C?i', 4.50, 2240, 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/307174\\/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg\"]', '{\"Màn hình\":\"6.8 inch 120Hz\",\"Chipset\":\"Snapdragon 8 Gen 3\",\"RAM\":\"12GB\",\"Camera chính\":\"200MP\",\"Pin\":\"5000 mAh\"}', NULL, '[{\"name\":\"X??m Titan\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/307174\\/samsung-galaxy-s24-ultra-grey-thumbnew-600x600.jpg\",\"price_modifier\":0,\"in_stock\":true},{\"name\":\"??en Titan\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/307174\\/samsung-galaxy-s24-ultra-black-thumbnew-600x600.jpg\",\"price_modifier\":0,\"in_stock\":true},{\"name\":\"T??m Titan\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/307174\\/samsung-galaxy-s24-ultra-purple-thumbnew-600x600.jpg\",\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price_modifier\":4500000,\"in_stock\":true}]', 0, 1, '2026-04-16 16:37:31'),
(6, NULL, 'Samsung Galaxy Z Fold5', 'samsung-galaxy-z-fold5-895', 4, 'Samsung', '', 40990000.00, 44990000.00, 41, 5, 0, 'C?i', 3.50, 2410, 'https://cdn.tgdd.vn/Products/Images/42/301608/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/301608\\/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg\"]', '{\"Màn hình\":\"Chính 7.6 inch, Phụ 6.2 inch\",\"Chipset\":\"Snapdragon 8 Gen 2\",\"RAM\":\"12GB\"}', '[]', '[{\"name\":\"Xanh Icy\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/301608\\/samsung-galaxy-z-fold5-blue-thumbnew-600x600.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen Phantom\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/301608\\/samsung-galaxy-z-fold5-black-thumbnew-600x600.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":null,\"original_price\":null,\"price_modifier\":4000000,\"in_stock\":true}]', 1, 1, '2026-04-16 16:37:31'),
(7, NULL, 'Samsung Galaxy A54 5G', 'samsung-galaxy-a54-5g-139', 2, 'Samsung', 'Samsung Galaxy A54 là mẫu điện thoại tầm trung nổi bật với thiết kế mặt lưng kính cao cấp, màn hình Super AMOLED 6.4 inch 120Hz mượt mà, cùng cụm camera 50MP tích hợp chống rung quang học (OIS). Máy được trang bị chip Exynos 1380, viên pin lớn 5000 mAh và khả năng kháng nước IP67.', 8490000.00, 10490000.00, 80, 5, 0, 'C?i', 4.80, 1894, 'assets/images/products/prod_6a0dc3b5f1b6c1.87327372.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/299033\\/samsung-galaxy-a54-5g-tim-thumb-600x600.jpg\",\"assets\\/images\\/products\\/prod_6a0dc3b5f23136.57211721.jpg\",\"assets\\/images\\/products\\/prod_6a0dc3b5f288c8.50435378.jpg\",\"assets\\/images\\/products\\/prod_6a0dc3b6001571.81881817.jpg\",\"assets\\/images\\/products\\/prod_6a0dc3b600c455.04996838.jpg\",\"assets\\/images\\/products\\/prod_6a0dc3b60149a2.67737729.jpg\"]', '{\"M??n h??nh\":\"6.4\\\" 120Hz\",\"Chipset\":\"Exynos 1380\",\"RAM\":\"8GB\",\"Camera ch??nh\":\"50MP\"}', '[]', '[{\"name\":\"Tím Nhạt\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc3b601c0e0.18096150.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc3b60267f2.16045686.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Xanh\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc3b6032470.40658395.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc3b603e078.47486700.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":1000000,\"in_stock\":true}]', 0, 1, '2026-04-16 16:37:31'),
(8, NULL, 'Xiaomi 14 Ultra', 'xiaomi-14-ultra-143', 1, 'Xiaomi', 'Xiaomi 14 Ultra là siêu phẩm nhiếp ảnh di động, nổi bật với cụm camera sau hình tròn cỡ lớn hợp tác cùng Leica. Máy sở hữu cảm biến chính 1 inch, chip Snapdragon 8 Gen 3, màn hình LTPO AMOLED 120Hz siêu nét và viên pin 5000mAh hỗ trợ sạc nhanh ấn tượng.', 32990000.00, 32990000.00, 20, 5, 0, 'C?i', 4.60, 2340, 'assets/images/products/prod_6a0dc30ebfc686.35929059.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/322097\\/xiaomi-14-ultra-black-thumb-600x600.jpg\",\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/322097\\/xiaomi-14-ultra-white-thumb-600x600.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec06750.86220414.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec0cf30.89550884.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec14299.36901434.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec1d0a0.10630684.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec22d86.98321719.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec26f71.02910479.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec2f345.08151404.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec394b3.00547804.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec406f5.24437151.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec47741.47962598.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec50434.14944158.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec57004.49534177.jpg\",\"assets\\/images\\/products\\/prod_6a0dc30ec5ce70.98970630.jpg\"]', '{\"M??n h??nh\":\"6.73\\\" AMOLED 120Hz\",\"Chipset\":\"Snapdragon 8 Gen 3\",\"RAM\":\"16GB\",\"Camera ch??nh\":\"4x 50MP Leica\"}', '[]', '[{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc30ec626d4.18059191.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc30ec667f5.74321353.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"512GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', 1, 1, '2026-04-16 16:37:31'),
(9, NULL, 'Xiaomi Redmi Note 13', 'xiaomi-redmi-note-13-371', 3, 'Xiaomi', 'Điện thoại Xiaomi Redmi Note 13 Pro 5G 8GB 256GB tích hợp chip Snapdragon 7s Gen 2 (8 nhân) mạnh mẽ, xử lý tác vụ mượt mà, thúc đẩy hiệu năng toàn diện. Camera chính 200 MP của Note 13 Pro cho phép ghi lại hình ảnh vô cùng sắc nét, mang đến trải nghiệm chụp ảnh chi tiết và sống động. Viên pin lớn 5100 mAh giúp Redmi Note 13 Pro hoạt động bền bỉ suốt cả ngày, giảm thiểu tình trạng sạc nhiều lần.', 4590000.00, 4890000.00, 60, 5, 0, 'C?i', 4.30, 2641, 'assets/images/products/prod_6a0dc28d3a7482.54291731.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/319808\\/xiaomi-redmi-note-13-thumbnew-600x600.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3ae2f5.23938840.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3b6216.95407792.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3be246.43153079.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3c3a32.99840664.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3ca769.31826257.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3d3a18.08539414.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3dab56.22116884.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3e4e39.99298095.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3ecd34.63123783.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3f4975.51293163.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3fa1d4.73177725.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d3ff4a2.71516328.jpg\",\"assets\\/images\\/products\\/prod_6a0dc28d403e57.57931682.jpg\"]', '{\"M??n h??nh\":\"6.67\\\" AMOLED\",\"Chipset\":\"Snapdragon 685\",\"RAM\":\"6GB\",\"Camera ch??nh\":\"108MP\"}', '[]', '[{\"name\":\"Xanh\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc28d40b020.08673535.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc28d4147f1.07622998.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Blue\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc28d41bc89.89739691.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":600000,\"in_stock\":true}]', 0, 1, '2026-04-16 16:37:31'),
(10, NULL, 'OPPO Find N3 Flip', 'oppo-find-n3-flip-299', 4, 'Oppo', '<p>S???n ph???m ch??nh h??ng phi??n b???n chu???n. Mang l???i tr???i nghi???m tuy???t v???i v???i thi???t k??? cao c???p, c???u h??nh v?????t tr???i t????ng ??????ng v???i m???c gi?? b??n. B???o h??nh 12-24 th??ng 1 ?????i 1 t???n nh?? to??n qu???c.</p>\r\n<ul>\r\n    <li>M??n h??nh si??u n??t s???c s???o tr???i nghi???m th??? gi??c ???n t?????ng nh???t</li>\r\n    <li>Thi???t l???p camera ??a d???ng ??a g??c ch???p cho nh???ng b???c ???nh ho??n h???o ng??y l???n ????m</li>\r\n    <li>Th???i l?????ng pin ???????c t???i ??u cho c??? ng??y d??i t??c v??? n???ng m?? kh??ng lo s???p ngu???n c???c ?????nh</li>\r\n    <li>H??? ??i???u h??nh Android 14 m???i nh???t cung c???p nhi???u t??nh n??ng tu??? bi???n linh ho???t nh???t.</li>\r\n</ul>', 22990000.00, 25990000.00, 20, 5, 0, 'C?i', 4.70, 4562, 'assets/images/products/prod_6a0dc1d89aaee1.66547410.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/316027\\/oppo-find-n3-flip-hong-thumb-600x600.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89b3f39.15875369.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89bae21.46490646.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89bf3f2.96377537.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89c6416.32156202.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89cbbf9.28097070.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89d0fe8.20921054.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89d8d76.99557401.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89e0ea3.49108371.jpg\",\"assets\\/images\\/products\\/prod_6a0dc1d89e6656.66026111.jpg\"]', '{\"M??n h??nh\":\"6.8\\\" 120Hz\",\"Chipset\":\"Dimensity 9200\",\"RAM\":\"12GB\"}', '[]', '[{\"name\":\"Vàng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc1d89ecfa0.45853687.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc1d89f3ab8.90579317.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2026-04-16 16:37:31'),
(11, NULL, 'OPPO Reno11 F 5G', 'oppo-reno11-f-5g-421', 2, 'Oppo', 'OPPO Reno11 F 5G là mẫu smartphone tầm trung nổi bật với thiết kế mỏng nhẹ, mặt lưng họa tiết vân nổi 3D, màn hình AMOLED 120Hz sắc nét cùng hệ thống camera chân dung 64MP và hỗ trợ sạc nhanh 67W', 8990000.00, 8990000.00, 20, 5, 0, 'C?i', 4.90, 3471, 'assets/images/products/prod_6a0dc0d25a6341.14764386.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/323869\\/oppo-reno11-f-green-thumb-600x600.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25ad6f7.93660864.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25b27d0.09549456.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25b9af2.07975688.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25bfed2.82859270.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25d1f95.97703111.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25e30f1.30837392.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25f42e6.19249624.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d25fb352.47013934.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d26044b0.53435533.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0d260c176.37909818.jpg\"]', '{\"M??n h??nh\":\"6.7\\\"\",\"Chipset\":\"Dimensity 7050\",\"RAM\":\"8GB\",\"Pin\":\"5000 mAh\"}', '[]', '[{\"name\":\"Xanh blue\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc15c14bdb9.21437196.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Xanh Green\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc15c152c38.05187109.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":1,\"in_stock\":true}]', 0, 1, '2026-04-16 16:37:31'),
(95, NULL, 'iPhone 17 Pro Max', 'iphone-17-pro-max-256gb', 1, 'Apple', 'iPhone 17 Pro Max là mẫu điện thoại cao cấp nhất của Apple, nổi bật với thiết kế nhôm nguyên khối, màn hình lớn 6.9 inch cùng con chip A19 Pro siêu mạnh. Máy mang lại trải nghiệm đỉnh cao cho người dùng nhờ thời lượng pin xuất sắc, hệ thống camera zoom quang học 8x và hệ điều hành iOS tối ưu.', 36990000.00, 39990000.00, 120, 5, 0, 'C?i', 4.90, 4778, 'assets/images/products/iphone-17-pro-max_5.png', '[\"assets\\/images\\/products\\/iphone-17-pro-max-5.webp\",\"assets\\/images\\/products\\/iphone-17-pro-max_1_3.webp\",\"assets\\/images\\/products\\/iphone-17-pro-max-1_4.webp\",\"assets\\/images\\/products\\/iphone-17-pro-max-2_1_1.webp\",\"assets\\/images\\/products\\/iphone-17-pro-max-3.webp\"]', '{\"Màn hình\":\"6.9 inch, OLED, 120Hz\",\"Chip\":\"Apple A18 Pro\",\"RAM\":\"12GB\",\"Camera\":\"48MP + 48MP + 48MP\",\"Pin\":\"4800 mAh\"}', '[]', '[{\"name\":\"Cam Vũ Trụ\",\"img_url\":\"assets\\/images\\/products\\/iphone-17-pro-max_5.png\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Xanh đậm\",\"img_url\":\"assets\\/images\\/products\\/iphone-17-pro-max-xanh-01.png\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Bạc\",\"img_url\":\"assets\\/images\\/products\\/iphone17promaxtrang.png\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":36990000,\"original_price\":37990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":42990000,\"original_price\":44990000,\"price_modifier\":4000000,\"in_stock\":true},{\"name\":\"1TB\",\"price\":49990000,\"original_price\":50990000,\"price_modifier\":8000000,\"in_stock\":true},{\"name\":\"2TB\",\"price\":63590000,\"original_price\":63990000,\"price_modifier\":0,\"in_stock\":true}]', 1, 1, '2025-09-19 17:00:00'),
(96, NULL, 'iPhone 16 Pro Max', 'iphone-16-pro-max-256gb', 1, 'Apple', 'iPhone 16 mang đến những nâng cấp vượt trội về hiệu năng với chip A18, camera cải tiến, nút bấm chuyên dụng [Camera Control] (https://www.apple.com/vn/iphone-16/specs/) và thiết kế bo viền cầm nắm thoải mái hơn. Tuy nhiên, màn hình vẫn giữ tần số quét \\(60Hz\\) là một điểm trừ đáng cân nhắc so với các đối thủ cùng tầm giá.', 34490000.00, 36990000.00, 121, 5, 0, 'C?i', 4.90, 2045, 'assets/images/products/prod_6a0dc0336e7501.12142075.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/329149\\/iphone-16-pro-max-titan-sa-mac-1.jpg\",\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/329149\\/iphone-16-pro-max-titan-sa-mac-1.jpg\",\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/329149\\/iphone-16-pro-max-titan-sa-mac-1.jpg\",\"assets\\/images\\/products\\/prod_6a0dbeaab71467.64124178.png\",\"assets\\/images\\/products\\/prod_6a0dc0336effb9.02577884.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0336f8ba3.90607419.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0336fce81.94353028.jpg\",\"assets\\/images\\/products\\/prod_6a0dc033702da6.55442601.jpg\",\"assets\\/images\\/products\\/prod_6a0dc03370a9c8.34104493.jpg\",\"assets\\/images\\/products\\/prod_6a0dc033712399.97214161.jpg\",\"assets\\/images\\/products\\/prod_6a0dc033719023.34085232.jpg\",\"assets\\/images\\/products\\/prod_6a0dc033722638.41101231.jpg\",\"assets\\/images\\/products\\/prod_6a0dc0337289d7.08826673.jpg\",\"assets\\/images\\/products\\/prod_6a0dc03372f6b0.27705742.jpg\",\"assets\\/images\\/products\\/prod_6a0dc033736295.85610611.jpg\",\"assets\\/images\\/products\\/prod_6a0dc03373acf1.35894196.jpg\"]', '{\"Màn hình\":\"6.9 inch, OLED, 120Hz\",\"Chip\":\"Apple A18 Pro\",\"RAM\":\"8GB\",\"Camera\":\"48MP + 48MP + 12MP\",\"Pin\":\"4676 mAh\"}', '[]', '[{\"name\":\"Titan Sa Mạc\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc0337438a4.36018982.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc033748fb9.53437482.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc033750068.48474531.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan Tự Nhiên\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dc033755fc3.85956959.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":null,\"original_price\":null,\"price_modifier\":4000000,\"in_stock\":true},{\"name\":\"1TB\",\"price\":null,\"original_price\":null,\"price_modifier\":8000000,\"in_stock\":true}]', 1, 1, '2024-09-19 17:00:00'),
(97, NULL, 'iPhone 15 Pro Max', 'iphone-15-pro-max-256gb', 1, 'Apple', '<p>Si??u ph???m iPhone ch??nh h??ng VN/A v???i c??ng ngh??? chip Apple Silicon m???nh m??? b???c nh???t th??? gi???i.</p>', 28990000.00, 34990000.00, 120, 5, 0, 'C?i', 4.90, 4842, 'assets/images/products/prod_6a0dbe53b4ea41.24312388.jpg', '[\"assets\\/images\\/products\\/prod_6a0dbe53b594c7.39061492.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b60f95.04403912.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b66888.33036410.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b6da26.63551729.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b746b1.37109613.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b7a4c0.52267881.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b80ac2.08228656.jpg\",\"assets\\/images\\/products\\/prod_6a0dbe53b8a477.22029062.jpg\"]', '{\"M??n h??nh\":\"6.7 inch, OLED, 120Hz\",\"Chip\":\"Apple A17 Pro\",\"RAM\":\"8GB\",\"Camera\":\"48MP + 12MP + 12MP\",\"Pin\":\"4441 mAh\"}', '[]', '[{\"name\":\"Titan Tự Nhiên\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dbe53b90978.72798202.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan Xanh\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dbe53b96504.23128536.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dbe53b9c527.01270863.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Titan Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dbe53ba37d3.45805190.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":17690000,\"original_price\":20990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":19990000,\"original_price\":21690000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"1TB\",\"price\":26690000,\"original_price\":28990000,\"price_modifier\":0,\"in_stock\":true}]', 1, 1, '2023-09-19 17:00:00'),
(98, NULL, 'iPhone 14 Pro Max', 'iphone-14-pro-max-256gb', 1, 'Apple', 'iPhone 14 Pro Max là chiếc flagship cao cấp của Apple ra mắt năm 2022. Máy nổi bật với thiết kế màn hình viên thuốc \"Dynamic Island\", camera chính nâng cấp lên 48MP, hiệu năng mạnh mẽ từ chip A16 Bionic, màn hình siêu sáng 2000 nits và thời lượng pin xuất sắc hàng đầu.', 26890000.00, 29990000.00, 160, 5, 0, 'C?i', 4.90, 2371, 'assets/images/products/prod_69e7bd6a69d491.57169720.jpg', '[\"assets\\/images\\/products\\/prod_69e7bd6a6a8a65.96240972.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6add78.42426234.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6b3433.24083683.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6b8fc4.91723096.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6c19b4.21125809.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6c7355.11438950.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6ccbd6.14804618.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6d29f5.69973017.jpg\",\"assets\\/images\\/products\\/prod_69e7bd6a6d9c69.15193409.jpg\"]', '{\"M??n h??nh\":\"6.7 inch, OLED, 120Hz\",\"Chip\":\"Apple A16 Bionic\",\"RAM\":\"6GB\",\"Camera\":\"48MP + 12MP + 12MP\",\"Pin\":\"4323 mAh\"}', '{\"Màn hình\":{\"kích thước màn hình \":\"6.7 inches\",\"Công nghệ màn hình\":\"Super Retina XDR OLED\",\"Tính năng màn hình\":\"2796 x 1290-pixel\",\"Kiểu màn hình\":\"120Hz\",\"camera trước\":\"Dynamic Island\"},\"Camera sau \":{\"Camera sau\":\"Camera chính: 48 MP, f\\/1.8, 24mm, 1.22µm, PDAF, OIS Camera góc siêu rộng: 12 MP, f\\/2.2, 13mm, 120˚, 1.4µm, PDAF Camera tele: 12 MP, f\\/2.8, 77mm (telephoto), PDAF, OIS, 3x optical zoom Cảm biến độ sâu TOF 3D LiDAR\",\"Quay video\":\"4K@24\\/25\\/30\\/60fps, 1080p@25\\/30\\/60\\/120\\/240fps, 10-bit HDR, Dolby Vision HDR (60fps), Ch??? ????? ProRes, Ch??? ????? Cinematic (4K@30fps)\",\"Tính năng camera\":\"Quay phim Cinematic, Chế độ ProRes, Quay phim Dolby Vision HDR\"},\"Camera trước\":{\"Camera trước\":\"Camera selfie: 12 MP, f\\/1.9, 23mm, PDAF\",\"Quay video trước\":\"4K@24\\/25\\/30\\/60fps, 1080p@25\\/30\\/60\\/120fps, Chống rung điện tử\"},\"Vi xử lý & đồ họa\":{\"Chipset\":\"Apple A16 Bionic 6 nh??n\",\"GPU\":\"Apple GPU 5 nh??n\"},\"Giao tiếp & kết nối\":{\" Công nghệ NFC\":\"có\",\"Thẻ SIM\":\"2 SIM (nano‑SIM và eSIM)\",\"Hồng ngoại\":\"5G\",\"GPS\":\"BEIDOU, GALILEO, GLONASS, GPS, iBeacon, QZSS\"},\"RAM & lưu trữ\":{\"Dung lượng RAM\":\"6 GB\",\"Bộ nhớ trong\":\"128GB, 256GB, 512GB, 1T\",\" Khe cắm thẻ nhớ\":\"không\"},\"Pin & công nghệ sạc\":{\"Pin\":\"4323 mAh\",\"Công nghệ sạc\":\"Sạc nhanh PD 2.0 30W (30 phút sạc được 50%) Sạc không dây MagSafe 15W Sạc không dây chuẩn Qi 7.5W\",\"cổng \":\"Lightning\"},\"Tính năng khác\":{\"Hệ điều hành\":\"iOS 16\"},\"Kích thước & Trọng lượng\":{\"Kích thước\":\"160.7 x 77.6 x 7.9 mm\",\"Trọng lượng\":\"240 gr\"},\"Thiết kế & Trọng lượng\":{\"Chất liệu mặt lưng\":\"kính\",\"Chất liệu khung viền\":\"Kim loại\"}}', '[{\"name\":\"Tím\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7bd6a6e0494.22504072.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Vàng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0dbc798b3dc1.48871295.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Bạc\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7bd6a6e5fe0.53608671.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen Space\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7bd6a6ec567.91127283.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":27990000,\"original_price\":32990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":35190000,\"original_price\":38990000,\"price_modifier\":4000000,\"in_stock\":true},{\"name\":\"1TB\",\"price\":41790000,\"original_price\":45990000,\"price_modifier\":8000000,\"in_stock\":true},{\"name\":\"128GB\",\"price\":25590000,\"original_price\":29990000,\"price_modifier\":0,\"in_stock\":true}]', 1, 1, '2022-09-19 17:00:00'),
(99, NULL, 'iPhone 13', 'iphone-13-128gb', 1, 'Apple', 'iPhone 13 là mẫu smartphone tiêu biểu của Apple với thiết kế sang trọng, màn hình OLED 6.1 inch sắc nét và chip Apple A15 Bionic mạnh mẽ. Dù đã ra mắt một thời gian, sản phẩm vẫn là lựa chọn cực kỳ tối ưu cho các tác vụ hàng ngày và chơi game nhờ thời lượng pin dài cùng mức giá đã rất dễ tiếp cận.', 13490000.00, 15990000.00, 180, 5, 0, 'C?i', 4.90, 1917, 'https://cdn.tgdd.vn/Products/Images/42/223602/iphone-13-blue-1.jpg', '[\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/223602\\/iphone-13-blue-1.jpg\",\"assets\\/images\\/products\\/prod_6a0dbbde5c8f81.13520466.jpg\",\"assets\\/images\\/products\\/prod_6a0dbbde5d12b9.55655393.jpg\"]', '{\"M??n h??nh\":\"6.1 inch, OLED\",\"Chip\":\"Apple A15 Bionic\",\"RAM\":\"4GB\",\"Camera\":\"12MP + 12MP\",\"Pin\":\"3240 mAh\"}', '[]', '[{\"name\":\"Xanh Dươngg\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/223602\\/iphone-13-blue-1.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Hồng\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/223602\\/iphone-13-pink-1.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen (Midnight)\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/223602\\/iphone-13-midnight-1.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Trắng (Starlight)\",\"img_url\":\"https:\\/\\/cdn.tgdd.vn\\/Products\\/Images\\/42\\/223602\\/iphone-13-starlight-1.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Xanh Lá\",\"img_url\":\"assets\\/images\\/products\\/iphone13green.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đỏ\",\"img_url\":\"assets\\/images\\/products\\/iphone13red.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":3000000,\"in_stock\":true},{\"name\":\"512GB\",\"price\":null,\"original_price\":null,\"price_modifier\":6000000,\"in_stock\":true}]', 1, 1, '2021-09-19 17:00:00'),
(100, NULL, 'iPhone 12', 'iphone-12-64gb', 2, 'Apple', 'iPhone 12 là mẫu điện thoại đánh dấu bước ngoặt lớn của Apple với thiết kế viền vuông vức. Máy nổi bật nhờ màn hình OLED sắc nét, hiệu năng mạnh mẽ từ chip A14 Bionic và kết nối 5G tốc độ cao, mang lại sự cân bằng hoàn hảo giữa ngoại hình và trải nghiệm sử dụng', 11790000.00, 13990000.00, 200, 5, 0, 'C?i', 4.90, 4617, 'assets/images/products/prod_6a0dbb192dcbf0.27585348.jpg', '[\"assets\\/images\\/products\\/prod_69e7cdf94addb0.19524888.jpg\",\"assets\\/images\\/products\\/prod_69e7cdf94b56d8.92154947.jpg\",\"assets\\/images\\/products\\/prod_69e7cdf94bb7f7.15348327.jpg\",\"assets\\/images\\/products\\/prod_69e7cdf94bf682.68753295.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb192ea199.23576498.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb192f2238.87736747.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb192f79e4.60759317.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb192fd9c6.29308685.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb19303ac6.75013535.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb1930a260.17782954.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb1930fd59.14948290.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb19316d18.21201622.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb1931ea23.68119953.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb193269e7.57840758.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb19330230.88319943.jpg\",\"assets\\/images\\/products\\/prod_6a0dbb193354b0.84398982.jpg\"]', '{\"M??n h??nh\":\"6.1 inch, OLED\",\"Chip\":\"Apple A14 Bionic\",\"RAM\":\"4GB\",\"Camera\":\"12MP + 12MP\",\"Pin\":\"2815 mAh\"}', '[]', '[{\"name\":\"Xanh Dương\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7cdf94c4b30.56773594.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Tím\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7cdf94c8066.03151925.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":false},{\"name\":\"Xanh Lá\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7cdf94ce5d4.97244533.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7cdf94d46e4.46672182.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_69e7cdf94d7d54.27993361.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":10990000,\"original_price\":12990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":13790000,\"original_price\":15990000,\"price_modifier\":3000000,\"in_stock\":true},{\"name\":\"512GB\",\"price\":15590000,\"original_price\":17990000,\"price_modifier\":6000000,\"in_stock\":true},{\"name\":\"64GB\",\"price\":7990000,\"original_price\":11990000,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2020-09-19 17:00:00'),
(101, NULL, 'iPhone 11 Pro Max', 'iphone-11-64gb', 2, 'Apple', 'iPhone 11 có một thiết kế hiện đại, đa dạng màu sắc, cấu hình mạnh mẽ, có đủ hàng xách tay, chính hãng VN/A, đủ màu, Like New và Mới FullBox Chưa Active với giá rẻ nhất thị trường. Đặc biệt Viettablet còn hỗ trợ mua trả góp iPhone 11 lãi suất 0% với thủ tục đơn giản xét duyệt nhanh.\r\n\r\niPhone 11 sở hữu màn hình IPS LCD 6.1\" (828 x 1792 Pixels) công nghệ Liquid Retina, bên trong máy là con chip xử lý Apple A13 Bionic 6 nhân, đi kèm với GPU Apple GPU 4 nhân, RAM 4 GB. iPhone 11 sở hữu viên pin dung lượng 3110 mAh được tích hợp công nghệ sạc nhanh và sạc không dây tiện lợi. Model này cũng công nghệ bảo mật Face ID.\r\n\r\niPhone 11 trang bị camera chính với độ phân giải 12 MP và camera phụ độ phân giải được nâng cấp lên đến 12 MP cho khả năng chụp ảnh xuất sắc, chụp chân dung, chụp góc siêu rộng, quay phim 4K 2160p@60fps, quay chậm (Slow Motion).', 8490000.00, 10990000.00, 90, 5, 0, 'C?i', 4.90, 1714, 'assets/images/products/iphone11.jpg', '[\"assets\\/images\\/products\\/prod_6a0dba2019ff54.89538244.jpg\",\"assets\\/images\\/products\\/prod_6a0dba201ab3c0.95201198.jpg\",\"assets\\/images\\/products\\/prod_6a0dba201b3db6.30661751.jpg\"]', '{\"M??n h??nh\":\"6.1 inch, LCD\",\"Chip\":\"Apple A13 Bionic\",\"RAM\":\"4GB\",\"Camera\":\"12MP + 12MP\",\"Pin\":\"3110 mAh\"}', '[]', '[{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/iphone11den.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Trắng\",\"img_url\":\"assets\\/images\\/products\\/iphone11trang.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Vàng\",\"img_url\":\"assets\\/images\\/products\\/iphone11.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":null,\"original_price\":null,\"price_modifier\":3000000,\"in_stock\":true},{\"name\":\"512GB\",\"price\":null,\"original_price\":null,\"price_modifier\":6000000,\"in_stock\":true}]', 0, 1, '2019-09-19 17:00:00'),
(102, NULL, 'Google Pixel 9 Pro', 'google-pixel-9-pro-1776624731', 1, 'Google Pixel', 'San pham moi nhat tu Google.', 8990000.00, 11989997.00, 80, 5, 0, 'C?i', 0.00, 0, 'assets/images/products/prod_6a0db1b498df92.13016767.jpg', '[\"assets\\/images\\/products\\/prod_69e5294ac7cf85.85345498.jpg\",\"assets\\/images\\/products\\/prod_6a0db1b4994273.54855603.jpg\",\"assets\\/images\\/products\\/prod_6a0db1b499b5e4.65468972.jpg\",\"assets\\/images\\/products\\/prod_6a0db1b49a12f7.01706058.jpg\",\"assets\\/images\\/products\\/prod_6a0db1b49a8f92.05372922.jpg\"]', '{}', '[]', '[{\"name\":\"White\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0db1b49adf06.48199178.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Black\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0db1b49b78b0.36075800.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Pink\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0db1b49bc543.84149593.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Gray\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0db1b49c0443.05025514.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"128GB\",\"price\":8990000,\"original_price\":11990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"256GB\",\"price\":10690000,\"original_price\":13990000,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2026-04-19 18:52:11'),
(103, NULL, 'iPhone 17', 'iphone-17-256gb-1776626147', 1, 'Apple', 'iPhone 17 mang den hieu nang vuot troi voi chip Apple A19 va RAM 8GB. Man hinh Super Retina XDR OLED 6.3 inch sac net, muot ma. He thong camera kep 48MP nang tam nhiep anh. Thiet ke ben bi voi Ceramic Shield 2 va kha nang khang nuoc IP68White. Pin dung luong lon, ho tro sac nhanh 40W.', 24390000.00, 24990000.00, 101, 5, 0, 'C?i', 0.00, 0, 'assets/images/products/prod_69e529e3b0d892.35953107.jpg', '[\"assets\\/images\\/products\\/prod_69e52bf6ad4bb7.86571855.jpg\",\"assets\\/images\\/products\\/prod_69e52bf6ad4bb7.86571855.jpg\",\"assets\\/images\\/products\\/prod_69e52bf6ad7a06.10049922.jpg\",\"assets\\/images\\/products\\/prod_69e52bf6aff216.76320054.jpg\",\"assets\\/images\\/products\\/prod_69e52bf6b032b0.62834618.jpg\",\"assets\\/images\\/products\\/prod_69e52bf6b07033.68963716.jpg\"]', '{}', '[]', '[{\"name\":\"Lavender\",\"img_url\":\"assets\\/images\\/products\\/prod_69e530ce834699.43699446.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Sage Green\",\"img_url\":\"assets\\/images\\/products\\/prod_69e530ce83d064.28988910.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Smoked Blue\",\"img_url\":\"assets\\/images\\/products\\/prod_69e530ce842231.14185672.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Black\",\"img_url\":\"assets\\/images\\/products\\/prod_69e530ce846b10.37344600.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"White\",\"img_url\":\"assets\\/images\\/products\\/prod_69e530ce84fae6.43785540.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":24390000,\"original_price\":26690000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":30790000,\"original_price\":31490000,\"price_modifier\":6400000,\"in_stock\":true}]', 1, 1, '2026-04-19 19:15:47'),
(104, NULL, 'OPPO Find X9s', 'oppo-find-x9s-1779430884', 1, 'OPPO', 'Bộ ba camera Hasselblad 50MP siêu nét toàn diện\r\n\r\nPin Silicon-Carbon 7025mAh quay video liên tục hơn 5 tiếng, phát video liên tục hơn 36 tiếng\r\n\r\nChip MediaTek Dimensity 9500s (3nm) nhanh hơn 33%, mượt hơn 41%\r\n\r\nViền màn hình siêu mỏng 1.15mm đều 4 cạnh\r\n\r\nMàn hình ProXDR 120Hz, độ sáng tối đa 3600nits hiển thị rõ nét dưới nắng gắt\r\n\r\nNền tảng ColorOS 16.0 dựa trên Android 16 thông minh, mượt mà\r\n\r\nĐộ bền cao và chuẩn kháng nước IP69 đạt chứng nhận SGS\r\n\r\nOPPO Find X9s là mẫu flagship nhỏ gọn thuộc dòng Find X9 series, vừa chính thức ra mắt tại thị trường Việt Nam vào ngày 05/05/2026. Đây là phiên bản tập trung vào sự cân bằng giữa thiết kế mỏng nhẹ và thời lượng pin khủng. Thiết bị nổi bật với viền màn hình mỏng chỉ 1.15mm và viên pin lớn 7025mAh nằm gọn trong thân máy. Sản phẩm được trang bị chip MediaTek Dimensity 9500s (tiến trình 3nm) cùng bộ ba camera 50MP chuyên nghiệp. Mẫu smartphone này hứa hẹn mang đến trải nghiệm hiệu năng đỉnh cao và khả năng nhiếp ảnh vượt trội cho người dùng Việt.', 24990000.00, NULL, 20, 5, 0, 'C??i', 0.00, 0, 'assets/images/products/prod_6a0ff5e41a25a0.28415759.jpg', '[\"assets\\/images\\/products\\/prod_6a0ff5e41af248.72228309.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41b8ba9.18795084.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41c0826.27050743.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41c8e69.10744249.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41cfd80.77075982.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41d5b93.29767220.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41dc6a0.95418153.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41e1ef6.07517566.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41e7662.56571775.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41ec8f8.27766984.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41f2bb1.49768277.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41f9508.27559274.jpg\",\"assets\\/images\\/products\\/prod_6a0ff5e41ff7f8.30209911.jpg\"]', '{}', '{\"Màn hình\":{\"Kích thước màn hình\":\"6.59 inches\",\"Công nghệ màn hình\":\"AMOLED\",\"Độ phân giải màn hình\":\"1256 x 2760 pixels\",\"Tính năng màn hình\":\"Tần số lấy mẫu cảm ứng 240Hz, 1.07 tỷ màu (10 bits), 100% DCI-P3, 460 PPI, Độ sáng tối đa 1800nits (HBM), Kính bảo vệ Corning® Gorilla® Glass 7i\",\"Tần số quét\":\"120Hz\",\"Kiểu màn hình\":\"Đục lỗ (Nốt ruồi)\"},\"Camera sau \":{\"Camera sau\":\"Góc siêu rộng: 50MP; Góc rộng: 50MP; Telephoto: 50MP\",\"Quay video\":\"4K (60\\/30 fps), 1080P (60\\/30 fps), 720P (30 fps); SLO-MO 1080P (240 fps); TIME-LAPSE 4K (30 fps)\",\"Tính năng camera\":\"AF, OIS, Chân dung, Ban đêm, XPAN, Master, Video điện ảnh (Cinematic), Video hiển thị kép, Zoom quang học 3x\"},\"Vi xử lý & đồ họa\":{\"Chipset\":\"MediaTek Dimensity 9500s\",\"GPU\":\"Immortalis G925 MC12@1612 MHz\"},\"Giao tiếp & kết nối\":{\"Công nghệ NFC\":\"Có\",\"Thẻ SIM\":\"Dual nano-SIM hoặc 1 nano-SIM + 1 eSIM\",\"Hồng ngoại\":\"\\t Có\",\"Hỗ trợ mạng\":\"\\t 5G\",\"GPS\":\"GPS(L1+L5), GLONASS, BDS, Galileo, QZSS, NavIC, A-GPS\"},\"RAM & lưu trữ\":{\"Dung lượng RAM\":\"12 GB\",\"Bộ nhớ trong\":\"\\t 256 GB\"},\"Pin & công nghệ sạc\":{\"Pin\":\"7025 mAh\",\"Công nghệ sạc\":\"Sạc nhanh SUPERVOOCTM 80W\",\"Cổng sạc\":\"USB Type-C\"},\"Tính năng khác\":{\"Hệ điều hành\":\"ColorOS 16.0\"},\"Bộ xử lý & Đồ họa\":{\" Loại CPU\":\"\\t 8 nhân\"},\"Kích thước & Trọng lượng\":{\" Kích thước\":\"\\t 156.98 x 73.93 x 7.99 mm\",\"Trọng lượng\":\"\\t 202g\"},\"Tiện ích khác\":{\"Cảm biến vân tay\":\"Cảm biến vân tay dưới màn hình\",\"Các loại cảm biến\":\"\\t Cảm biến gia tốc, Cảm biến tiệm cận, Cảm biến ánh sáng, La bàn, Con quay hồi chuyển\",\"Tính năng đặc biệt\":\"Hỗ trợ 5G, Bảo mật vân tay, Nhận diện khuôn mặt\"},\"Cổng kết nối\":{\"Wi-Fi\":\"Wi-Fi 7, Wi-Fi 6, Wi-Fi 5, hỗ trợ băng thông 160MHz\\/320MHz, 2x2 MIMO\",\"Bluetooth\":\"\\t v6.1\"}}', '[{\"name\":\"Xám\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0ff5e42064b4.88251357.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Cam Nhạt\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0ff5e420ca54.16715434.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Tím\",\"img_url\":\"assets\\/images\\/products\\/prod_6a0ff5e4214076.44364488.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":24990000,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":26900000,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2026-05-22 06:21:24'),
(105, NULL, 'HONOR X9d 5G', 'honor-x9d-5g-1779436118', 2, 'Honor', 'Điện thoại HONOR X9d nổi bật với pin “khủng” 8300 mAh, chuẩn kháng nước, bụi IP69K và khả năng chịu rơi từ 2.5 m, cùng camera chính lên đến 108 MP. Cấu hình máy mạnh mẽ, màn hình AMOLED rộng phù hợp với mọi tác vụ. Máy được trang bị công nghệ AI tân tiến, giúp người dùng chỉnh ảnh, video hiệu quả.', 10190000.00, 11990000.00, 10, 5, 0, 'C??i', 0.00, 0, 'assets/images/products/prod_6a100a560b3503.17391916.jpg', '[\"assets\\/images\\/products\\/prod_6a100a560bd308.71921210.jpg\",\"assets\\/images\\/products\\/prod_6a100a560c7752.00918349.jpg\",\"assets\\/images\\/products\\/prod_6a100a560d08e9.59133308.jpg\",\"assets\\/images\\/products\\/prod_6a100a560d73e7.15385618.jpg\",\"assets\\/images\\/products\\/prod_6a100a560e13b2.35280965.jpg\",\"assets\\/images\\/products\\/prod_6a100a560e6f38.31164496.jpg\",\"assets\\/images\\/products\\/prod_6a100a560ebae6.50445117.jpg\",\"assets\\/images\\/products\\/prod_6a100a560ef6e8.66854798.jpg\",\"assets\\/images\\/products\\/prod_6a100a560f99f9.41408463.jpg\",\"assets\\/images\\/products\\/prod_6a100a56101b21.97408431.jpg\"]', '{}', '[]', '[{\"name\":\"Đen\",\"img_url\":\"assets\\/images\\/products\\/prod_6a100a561077e5.52457232.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Vàng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a100a5610d0b5.25559516.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":10190000,\"original_price\":11990000,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"512GB\",\"price\":12190000,\"original_price\":13990000,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2026-05-22 07:48:38'),
(106, NULL, 'OPPO Reno15 5G', 'oppo-reno15-5g-1779436813', 2, 'OPPO', '', 16990000.00, NULL, 10, 5, 0, 'C??i', 0.00, 0, 'assets/images/products/prod_6a100d0d3267c2.91216243.jpg', '[\"assets\\/images\\/products\\/prod_6a100d0d32fca1.12194995.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d339af9.84182428.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d343af7.09101502.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d34efa1.33093693.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d357d88.47887722.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d35ee44.62374463.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d365260.20560368.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d36da23.93686868.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d375268.67390843.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d37e6f6.15347094.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d386043.15947173.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d392019.72304744.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d3966a4.83626129.jpg\",\"assets\\/images\\/products\\/prod_6a100d0d39b592.19861509.jpg\"]', '{}', '[]', '[{\"name\":\"Trắng\",\"img_url\":\"assets\\/images\\/products\\/prod_6a100d0d3a01e6.13646537.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true},{\"name\":\"Xanh Dương\",\"img_url\":\"assets\\/images\\/products\\/prod_6a100d0d3aa815.08434409.jpg\",\"price\":null,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', '[{\"name\":\"256GB\",\"price\":16990000,\"original_price\":null,\"price_modifier\":0,\"in_stock\":true}]', 0, 1, '2026-05-22 08:00:13');

-- --------------------------------------------------------

--
-- Table structure for table `product_questions`
--

CREATE TABLE `product_questions` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `question` text NOT NULL,
  `answer` text DEFAULT NULL,
  `answered_by` varchar(100) DEFAULT NULL,
  `status` enum('pending','answered','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `answered_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_questions`
--

INSERT INTO `product_questions` (`id`, `product_id`, `user_id`, `author_name`, `email`, `question`, `answer`, `answered_by`, `status`, `created_at`, `answered_at`) VALUES
(1, 5, NULL, 'Nguyen Van Test', '', 'San pham co ho tro sac nhanh khong?', NULL, NULL, 'answered', '2026-04-21 17:02:29', NULL),
(2, 98, NULL, '?????c c???ng', '123@gmail.com', 's???n ph???m n??y c?? b??n tr??? g??p ko', NULL, NULL, 'answered', '2026-04-21 18:49:37', NULL),
(3, 98, 4, 'Le V????ng', 'tangerine071308@gmail.com', 's???n ph???m n??y c??n h??ng kh??ng', 'Chào Vương. Sản phẩm này hiện tại bên em vẫn còn ạ.', 'Admin V-Tech', 'answered', '2026-04-22 02:18:24', '2026-05-20 16:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_name` varchar(100) DEFAULT NULL,
  `storage_name` varchar(50) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `price_modifier` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `color_name`, `storage_name`, `stock`, `price_modifier`) VALUES
(1, 5, 'X??m Titan', '256GB', 10, 0.00),
(2, 5, 'X??m Titan', '512GB', 10, 0.00),
(3, 5, '??en Titan', '256GB', 10, 0.00),
(4, 5, '??en Titan', '512GB', 10, 0.00),
(5, 5, 'T??m Titan', '256GB', 10, 0.00),
(6, 5, 'T??m Titan', '512GB', 10, 0.00),
(7, 6, 'Xanh Icy', '256GB', 11, 0.00),
(8, 6, 'Xanh Icy', '512GB', 10, 0.00),
(9, 6, 'Đen Phantom', '256GB', 10, 0.00),
(10, 6, 'Đen Phantom', '512GB', 10, 0.00),
(11, 7, 'Tím Nhạt', '128GB', 10, 0.00),
(12, 7, 'Tím Nhạt', '256GB', 10, 0.00),
(13, 7, 'Đen', '128GB', 10, 0.00),
(14, 7, 'Đen', '256GB', 10, 0.00),
(15, 7, 'Xanh', '128GB', 10, 0.00),
(16, 7, 'Xanh', '256GB', 10, 0.00),
(17, 7, 'Trắng', '128GB', 10, 0.00),
(18, 7, 'Trắng', '256GB', 10, 0.00),
(19, 8, 'Đen', '512GB', 10, 0.00),
(20, 8, 'Trắng', '512GB', 10, 0.00),
(21, 9, 'Xanh', '128GB', 10, 0.00),
(22, 9, 'Xanh', '256GB', 10, 0.00),
(23, 9, 'Đen', '128GB', 10, 0.00),
(24, 9, 'Đen', '256GB', 10, 0.00),
(25, 9, 'Blue', '128GB', 10, 0.00),
(26, 9, 'Blue', '256GB', 10, 0.00),
(27, 10, 'Vàng', '256GB', 10, 0.00),
(28, 10, 'Đen', '256GB', 10, 0.00),
(29, 11, 'Xanh blue', '256GB', 10, 0.00),
(30, 11, 'Xanh Green', '256GB', 10, 0.00),
(31, 95, 'Cam Vũ Trụ', '256GB', 10, 0.00),
(32, 95, 'Cam Vũ Trụ', '512GB', 10, 3000000.00),
(33, 95, 'Cam Vũ Trụ', '1TB', 10, 6000000.00),
(34, 95, 'Cam Vũ Trụ', '2TB', 10, 9000000.00),
(35, 95, 'Xanh đậm', '256GB', 10, 0.00),
(36, 95, 'Xanh đậm', '512GB', 10, 3000000.00),
(37, 95, 'Xanh đậm', '1TB', 10, 6000000.00),
(38, 95, 'Xanh đậm', '2TB', 10, 9000000.00),
(39, 95, 'Bạc', '256GB', 10, 0.00),
(40, 95, 'Bạc', '512GB', 10, 3000000.00),
(41, 95, 'Bạc', '1TB', 10, 6000000.00),
(42, 95, 'Bạc', '2TB', 10, 9000000.00),
(43, 96, 'Titan Sa Mạc', '256GB', 11, 0.00),
(44, 96, 'Titan Sa Mạc', '512GB', 10, 0.00),
(45, 96, 'Titan Sa Mạc', '1TB', 10, 0.00),
(46, 96, 'Titan đen', '256GB', 10, 0.00),
(47, 96, 'Titan đen', '512GB', 10, 0.00),
(48, 96, 'Titan đen', '1TB', 10, 0.00),
(49, 96, 'Titan Trắng', '256GB', 10, 0.00),
(50, 96, 'Titan Trắng', '512GB', 10, 0.00),
(51, 96, 'Titan Trắng', '1TB', 10, 0.00),
(52, 96, 'Titan Tự Nhiên', '256GB', 10, 0.00),
(53, 96, 'Titan Tự Nhiên', '512GB', 10, 0.00),
(54, 96, 'Titan Tự Nhiên', '1TB', 10, 0.00),
(55, 97, 'Titan Tự Nhiên', '256GB', 10, 0.00),
(56, 97, 'Titan Tự Nhiên', '512GB', 10, 0.00),
(57, 97, 'Titan Tự Nhiên', '1TB', 10, 0.00),
(58, 97, 'Titan Xanh', '256GB', 10, 0.00),
(59, 97, 'Titan Xanh', '512GB', 10, 0.00),
(60, 97, 'Titan Xanh', '1TB', 10, 0.00),
(61, 97, 'Titan Đen', '256GB', 10, 0.00),
(62, 97, 'Titan Đen', '512GB', 10, 0.00),
(63, 97, 'Titan Đen', '1TB', 10, 0.00),
(64, 97, 'Titan Trắng', '256GB', 10, 0.00),
(65, 97, 'Titan Trắng', '512GB', 10, 0.00),
(66, 97, 'Titan Trắng', '1TB', 10, 0.00),
(67, 98, 'Tím', '256GB', 10, 0.00),
(68, 98, 'Tím', '512GB', 10, 0.00),
(69, 98, 'Tím', '1TB', 10, 0.00),
(70, 98, 'Tím', '128GB', 10, 0.00),
(71, 98, 'Vàng', '256GB', 10, 0.00),
(72, 98, 'Vàng', '512GB', 10, 0.00),
(73, 98, 'Vàng', '1TB', 10, 0.00),
(74, 98, 'Vàng', '128GB', 10, 0.00),
(75, 98, 'Bạc', '256GB', 10, 0.00),
(76, 98, 'Bạc', '512GB', 10, 0.00),
(77, 98, 'Bạc', '1TB', 10, 0.00),
(78, 98, 'Bạc', '128GB', 10, 0.00),
(79, 98, 'Đen Space', '256GB', 10, 0.00),
(80, 98, 'Đen Space', '512GB', 10, 0.00),
(81, 98, 'Đen Space', '1TB', 10, 0.00),
(82, 98, 'Đen Space', '128GB', 10, 0.00),
(83, 99, 'Xanh Dươngg', '128GB', 10, 0.00),
(84, 99, 'Xanh Dươngg', '256GB', 10, 0.00),
(85, 99, 'Xanh Dươngg', '512GB', 10, 0.00),
(86, 99, 'Hồng', '128GB', 10, 0.00),
(87, 99, 'Hồng', '256GB', 10, 0.00),
(88, 99, 'Hồng', '512GB', 10, 0.00),
(89, 99, 'Đen (Midnight)', '128GB', 10, 0.00),
(90, 99, 'Đen (Midnight)', '256GB', 10, 0.00),
(91, 99, 'Đen (Midnight)', '512GB', 10, 0.00),
(92, 99, 'Trắng (Starlight)', '128GB', 10, 0.00),
(93, 99, 'Trắng (Starlight)', '256GB', 10, 0.00),
(94, 99, 'Trắng (Starlight)', '512GB', 10, 0.00),
(95, 99, 'Xanh Lá', '128GB', 10, 0.00),
(96, 99, 'Xanh Lá', '256GB', 10, 0.00),
(97, 99, 'Xanh Lá', '512GB', 10, 0.00),
(98, 99, 'Đỏ', '128GB', 10, 0.00),
(99, 99, 'Đỏ', '256GB', 10, 0.00),
(100, 99, 'Đỏ', '512GB', 10, 0.00),
(101, 100, 'Xanh Dương', '128GB', 10, 0.00),
(102, 100, 'Xanh Dương', '256GB', 10, 0.00),
(103, 100, 'Xanh Dương', '512GB', 10, 0.00),
(104, 100, 'Xanh Dương', '64GB', 10, 0.00),
(105, 100, 'Tím', '128GB', 10, 0.00),
(106, 100, 'Tím', '256GB', 10, 0.00),
(107, 100, 'Tím', '512GB', 10, 0.00),
(108, 100, 'Tím', '64GB', 10, 0.00),
(109, 100, 'Xanh Lá', '128GB', 10, 0.00),
(110, 100, 'Xanh Lá', '256GB', 10, 0.00),
(111, 100, 'Xanh Lá', '512GB', 10, 0.00),
(112, 100, 'Xanh Lá', '64GB', 10, 0.00),
(113, 100, 'Trắng', '128GB', 10, 0.00),
(114, 100, 'Trắng', '256GB', 10, 0.00),
(115, 100, 'Trắng', '512GB', 10, 0.00),
(116, 100, 'Trắng', '64GB', 10, 0.00),
(117, 100, 'Đen', '128GB', 10, 0.00),
(118, 100, 'Đen', '256GB', 10, 0.00),
(119, 100, 'Đen', '512GB', 10, 0.00),
(120, 100, 'Đen', '64GB', 10, 0.00),
(121, 101, 'Đen', '128GB', 10, 0.00),
(122, 101, 'Đen', '256GB', 10, 0.00),
(123, 101, 'Đen', '512GB', 10, 0.00),
(124, 101, 'Trắng', '128GB', 10, 0.00),
(125, 101, 'Trắng', '256GB', 10, 0.00),
(126, 101, 'Trắng', '512GB', 10, 0.00),
(127, 101, 'Vàng', '128GB', 10, 0.00),
(128, 101, 'Vàng', '256GB', 10, 0.00),
(129, 101, 'Vàng', '512GB', 10, 0.00),
(130, 102, 'White', '128GB', 10, 0.00),
(131, 102, 'White', '256GB', 10, 0.00),
(132, 102, 'Black', '128GB', 10, 0.00),
(133, 102, 'Black', '256GB', 10, 0.00),
(134, 102, 'Pink', '128GB', 10, 0.00),
(135, 102, 'Pink', '256GB', 10, 0.00),
(136, 102, 'Gray', '128GB', 10, 0.00),
(137, 102, 'Gray', '256GB', 10, 0.00),
(138, 103, 'Lavender', '256GB', 11, 0.00),
(139, 103, 'Lavender', '512GB', 10, 0.00),
(140, 103, 'Sage Green', '256GB', 10, 0.00),
(141, 103, 'Sage Green', '512GB', 10, 0.00),
(142, 103, 'Smoked Blue', '256GB', 10, 0.00),
(143, 103, 'Smoked Blue', '512GB', 10, 0.00),
(144, 103, 'Black', '256GB', 10, 0.00),
(145, 103, 'Black', '512GB', 10, 0.00),
(146, 103, 'White', '256GB', 10, 0.00),
(147, 103, 'White', '512GB', 10, 0.00),
(148, 104, 'Xám', '256GB', 0, 0.00),
(149, 104, 'Xám', '512GB', 0, 0.00),
(150, 104, 'Cam Nhạt', '256GB', 0, 0.00),
(151, 104, 'Cam Nhạt', '512GB', 0, 0.00),
(152, 104, 'Tím', '256GB', 0, 0.00),
(153, 104, 'Tím', '512GB', 0, 0.00),
(154, 105, 'Đen', '256GB', 10, 0.00),
(155, 105, 'Đen', '512GB', 0, 0.00),
(156, 105, 'Vàng', '256GB', 0, 0.00),
(157, 105, 'Vàng', '512GB', 0, 0.00),
(158, 106, 'Trắng', '256GB', 10, 0.00),
(159, 106, 'Xanh Dương', '256GB', 0, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `reply` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin','staff') DEFAULT 'customer',
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `gender` enum('male','female','other') DEFAULT 'male',
  `dob` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `chat_needs_human` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `avatar`, `phone`, `password`, `role`, `status`, `gender`, `dob`, `created_at`, `chat_needs_human`) VALUES
(1, 'Admin', 'V-Tech', 'admin@vtech.vn', 'uploads/avatars/avatar_1_1779432476_8977.jpg', '1900123456', '$2y$10$oRqHLmBB7.zeNsyEokJLluB8VfJZ/LgXMEqmANcSWe9ivrq39OuGa', 'admin', 'active', 'male', NULL, '2026-04-14 17:39:57', 0),
(3, 'Le', 'Vuong', 'abc@gmail.com', 'uploads/avatars/avatar_3_1779433270_8231.jpg', '0374586713', '$2y$10$NBM4V9UWDCc33KBGf2oq/OX/IgTCEoiqHFWu8sANn5N19QyHlFmnO', 'staff', 'active', 'male', NULL, '2026-04-14 17:43:26', 0),
(4, 'Le', 'Vương', 'tangerine071308@gmail.com', 'uploads/avatars/avatar_4_1779433311_1748.jpg', '0374586713', '$2y$10$JCGGt1mty.yGnXWbfIJQi.LhzFKIke59ChPIwiGnAFySf8Jgm9SGK', 'staff', 'active', 'male', NULL, '2026-04-19 18:43:38', 0),
(5, 'Vương', 'Đức', 'vuong123@gmail.com', 'uploads/avatars/avatar_5_1779432584_3518.jpg', '0123456789', '$2y$10$By7KcTU88yw.XwTMJUfFv.KEYOxqa8ItkB5hpfYQRL2Y5/K/t0ZVm', 'customer', 'active', 'male', NULL, '2026-05-20 16:57:50', 0),
(6, 'Đức', 'Cống', 'duccong@gmail.com', 'uploads/avatars/avatar_6_1779433501_5566.jpg', '222222', '$2y$10$Asrsz9cyamy0x.VCvBEAOOwHINGGRX2TDBU2uCU.oswb1A0y0rx0S', 'customer', 'active', 'male', '2004-10-30', '2026-05-22 07:04:10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `province` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `full_name`, `phone`, `province`, `district`, `address`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 'Vương Đức', '0374586713', 'Tỉnh Bình Dương', 'Thành phố Dĩ An', 'Binh Duong', 1, '2026-05-20 12:50:34', '2026-05-20 12:50:34');

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `user_id` int(11) NOT NULL,
  `module` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_vouchers`
--

CREATE TABLE `user_vouchers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `collected_at` datetime DEFAULT current_timestamp(),
  `is_used` tinyint(1) DEFAULT 0,
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_vouchers`
--

INSERT INTO `user_vouchers` (`id`, `user_id`, `coupon_id`, `collected_at`, `is_used`, `used_at`) VALUES
(1, 5, 3, '2026-05-21 19:28:41', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warranties`
--

CREATE TABLE `warranties` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `imei_serial` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','repairing','done','returned') DEFAULT 'pending',
  `issue_description` text DEFAULT NULL,
  `staff_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `ai_knowledge_base`
--
ALTER TABLE `ai_knowledge_base`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ai_settings`
--
ALTER TABLE `ai_settings`
  ADD PRIMARY KEY (`key_name`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fk_cart_fsi` (`flash_sale_item_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sender_receiver` (`sender_id`,`receiver_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `flash_sales`
--
ALTER TABLE `flash_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `flash_sale_cache`
--
ALTER TABLE `flash_sale_cache`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `flash_sale_items`
--
ALTER TABLE `flash_sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flash_sale_id` (`flash_sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `flash_sale_orders`
--
ALTER TABLE `flash_sale_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flash_sale_item_id` (`flash_sale_item_id`);

--
-- Indexes for table `footer_settings`
--
ALTER TABLE `footer_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_slides`
--
ALTER TABLE `home_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `news_categories`
--
ALTER TABLE `news_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `news_products`
--
ALTER TABLE `news_products`
  ADD PRIMARY KEY (`news_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `fk_oi_fsi` (`flash_sale_item_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_questions`
--
ALTER TABLE `product_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pv_product_fk` (`product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`user_id`,`module`);

--
-- Indexes for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_coupon` (`user_id`,`coupon_id`),
  ADD KEY `coupon_id` (`coupon_id`);

--
-- Indexes for table `warranties`
--
ALTER TABLE `warranties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `imei_serial` (`imei_serial`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ai_knowledge_base`
--
ALTER TABLE `ai_knowledge_base`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `flash_sales`
--
ALTER TABLE `flash_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `flash_sale_items`
--
ALTER TABLE `flash_sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `flash_sale_orders`
--
ALTER TABLE `flash_sale_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `home_slides`
--
ALTER TABLE `home_slides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news_categories`
--
ALTER TABLE `news_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `product_questions`
--
ALTER TABLE `product_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=160;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warranties`
--
ALTER TABLE `warranties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_fsi` FOREIGN KEY (`flash_sale_item_id`) REFERENCES `flash_sale_items` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `flash_sale_items`
--
ALTER TABLE `flash_sale_items`
  ADD CONSTRAINT `flash_sale_items_ibfk_1` FOREIGN KEY (`flash_sale_id`) REFERENCES `flash_sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `flash_sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `flash_sale_orders`
--
ALTER TABLE `flash_sale_orders`
  ADD CONSTRAINT `flash_sale_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `flash_sale_orders_ibfk_2` FOREIGN KEY (`flash_sale_item_id`) REFERENCES `flash_sale_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_category` FOREIGN KEY (`category_id`) REFERENCES `news_categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `news_products`
--
ALTER TABLE `news_products`
  ADD CONSTRAINT `fk_np_news` FOREIGN KEY (`news_id`) REFERENCES `news` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_np_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_oi_fsi` FOREIGN KEY (`flash_sale_item_id`) REFERENCES `flash_sale_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_questions`
--
ALTER TABLE `product_questions`
  ADD CONSTRAINT `product_questions_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_questions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `pv_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_vouchers`
--
ALTER TABLE `user_vouchers`
  ADD CONSTRAINT `user_vouchers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_vouchers_ibfk_2` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warranties`
--
ALTER TABLE `warranties`
  ADD CONSTRAINT `warranties_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `warranties_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `warranties_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
