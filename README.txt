================================================================================
            V-TECH STORE — HỆ THỐNG BÁN LẺ THIẾT BỊ CÔNG NGHỆ TRỰC TUYẾN
================================================================================

 Tên dự án   : V-Tech Store
 Phiên bản   : 1.0.0
 Ngôn ngữ    : PHP (thuần, không framework)
 Cơ sở dữ   : MySQL (MariaDB via XAMPP)
 Máy chủ     : Apache (XAMPP localhost)
 Tác giả     : Nhóm phát triển V-Tech
 Năm         : 2026

================================================================================
 I. TỔNG QUAN DỰ ÁN
================================================================================

V-Tech Store là một hệ thống thương mại điện tử hoàn chỉnh chuyên bán lẻ các
thiết bị công nghệ (điện thoại, laptop, phụ kiện…). Dự án được xây dựng bằng
PHP thuần theo kiến trúc phân lớp (MVC-like), tích hợp đầy đủ các tính năng
của một sàn thương mại điện tử hiện đại, bao gồm quản lý kho theo biến thể,
thanh toán online qua VNPAY, chatbot AI hỗ trợ 24/7 và bảng điều khiển quản
trị thông minh với phân tích dữ liệu thời gian thực.

================================================================================
 II. TÍNH NĂNG CHÍNH
================================================================================

 [A] GIAO DIỆN KHÁCH HÀNG (Frontend)
 ─────────────────────────────────────
  • Trang chủ       : Banner slider động, sản phẩm nổi bật, Flash Sale đếm ngược
  • Cửa hàng        : Lọc theo hãng, danh mục, giá; sắp xếp đa tiêu chí; phân trang
  • Chi tiết SP     : Chọn biến thể (Màu / Dung lượng), xem tồn kho theo SKU,
                      đánh giá sao, hỏi-đáp Q&A, so sánh sản phẩm
  • Giỏ hàng        : Thêm/sửa/xóa; áp mã giảm giá (voucher); hiển thị real-time
  • Thanh toán      : COD + VNPAY QR Code; nhập địa chỉ giao hàng; xác nhận đơn
  • Đơn hàng        : Theo dõi trạng thái; xem chi tiết; in hóa đơn; hủy đơn
  • Tài khoản       : Đăng ký / Đăng nhập; cập nhật hồ sơ, avatar; quản lý địa chỉ
  • Kiểm tra BH     : Tra cứu bảo hành theo số serial
  • Tin tức         : Blog công nghệ theo danh mục
  • Liên hệ         : Form gửi yêu cầu; admin trả lời trực tiếp
  • Chatbot AI      : Hỗ trợ 24/7 – tư vấn sản phẩm, tra đơn hàng, FAQ tự động

 [B] HỆ THỐNG QUẢN TRỊ (Admin Panel)
 ──────────────────────────────────────
  • Dashboard       : Thống kê doanh thu, đơn hàng, người dùng; biểu đồ Chart.js;
                      polling AJAX tự động cập nhật; cảnh báo tồn kho thấp
  • Sản phẩm        : CRUD đầy đủ; quản lý biến thể (màu + dung lượng + giá + ảnh)
  • Kho hàng        : Nhập kho; điều chỉnh tồn kho; xem lịch sử biến động; đặt ngưỡng
  • Đơn hàng        : Xem danh sách; cập nhật trạng thái; in hóa đơn; lọc theo ngày
  • Flash Sale      : Tạo/sửa chương trình KM theo biến thể cụ thể; tự động hoàn nguyên giá
  • Voucher         : Tạo/quản lý mã giảm giá; cài điều kiện (giá trị tối thiểu, hạn dùng)
  • Người dùng      : Quản lý tài khoản; phân quyền (Admin / Staff / Customer)
  • Bảo hành        : Tạo phiếu bảo hành; tra cứu theo serial; cập nhật trạng thái
  • Tin tức         : Viết/sửa bài blog; quản lý danh mục tin
  • Banner / Slide  : Upload và sắp xếp ảnh slider trang chủ
  • Thương hiệu     : Quản lý hãng sản xuất
  • Liên hệ         : Xem yêu cầu; trả lời qua email; đánh dấu đã xử lý
  • Chat Admin      : Giao diện trả lời chat trực tiếp với khách hàng
  • Thống kê XK     : Xuất báo cáo doanh thu (CSV/Print)
  • Cài đặt Footer  : Quản lý thông tin chân trang (địa chỉ, mạng xã hội, v.v.)

 [C] TÍCH HỢP BÊN NGOÀI
 ─────────────────────────
  • VNPAY           : Thanh toán QR Code; xử lý IPN callback; đối soát tự động
  • VietQR          : Webhook nhận thông báo thanh toán chuyển khoản
  • AI Chatbot      : Tích hợp mô hình ngôn ngữ để trả lời tự động
  • PHPMailer       : Gửi email xác nhận đơn hàng, trả lời liên hệ

================================================================================
 III. KIẾN TRÚC HỆ THỐNG
================================================================================

 v_tech_store/
 ├── app/
 │   ├── Core/                  # Lớp nền tảng hệ thống
 │   │   ├── auth.php           # Xác thực & quản lý phiên (Session)
 │   │   ├── config.php         # Cấu hình hệ thống (DB, VNPAY, Mail…)
 │   │   ├── db.php             # Lớp kết nối & truy vấn cơ sở dữ liệu (PDO)
 │   │   ├── functions.php      # Hàm tiện ích dùng chung toàn hệ thống
 │   │   └── mail.php           # Lớp gửi email (PHPMailer wrapper)
 │   │
 │   └── Models/                # Lớp Model – xử lý logic nghiệp vụ & CSDL
 │       ├── Product.php        # Sản phẩm, biến thể, tìm kiếm, lọc
 │       ├── User.php           # Người dùng, xác thực, hồ sơ
 │       ├── Order.php          # Đơn hàng, trạng thái, lịch sử
 │       ├── Cart.php           # Giỏ hàng (session-based)
 │       ├── Inventory.php      # Quản lý tồn kho theo biến thể
 │       ├── FlashSale.php      # Flash Sale theo SKU, đếm ngược
 │       ├── Coupon.php         # Mã giảm giá, điều kiện áp dụng
 │       ├── AIChatbot.php      # Logic chatbot AI + lưu lịch sử chat
 │       ├── Warranty.php       # Phiếu bảo hành, tra cứu serial
 │       ├── News.php           # Tin tức, blog, danh mục
 │       ├── Banner.php         # Banner quảng cáo
 │       ├── Slide.php          # Slider trang chủ
 │       ├── Brand.php          # Thương hiệu sản phẩm
 │       ├── Footer.php         # Cài đặt footer
 │       ├── UserAddress.php    # Địa chỉ giao hàng của khách
 │       └── NewsCategory.php   # Danh mục tin tức
 │
 ├── public/                    # Thư mục gốc web (Document Root)
 │   ├── index.php              # Trang chủ
 │   ├── shop.php               # Danh sách sản phẩm, lọc, tìm kiếm
 │   ├── product.php            # Chi tiết sản phẩm, biến thể, đánh giá
 │   ├── cart.php               # Giỏ hàng
 │   ├── checkout.php           # Thanh toán (COD / VNPAY)
 │   ├── order-detail.php       # Chi tiết đơn hàng
 │   ├── order-success.php      # Xác nhận đặt hàng thành công
 │   ├── invoice.php            # In hóa đơn
 │   ├── profile.php            # Trang cá nhân người dùng
 │   ├── login.php              # Đăng nhập
 │   ├── register.php           # Đăng ký tài khoản
 │   ├── warranty_check.php     # Tra cứu bảo hành
 │   ├── compare.php            # So sánh sản phẩm
 │   ├── contact.php            # Liên hệ
 │   ├── news.php               # Danh sách tin tức
 │   ├── news_detail.php        # Chi tiết bài viết
 │   ├── vnpay_create.php       # Khởi tạo giao dịch VNPAY
 │   ├── vnpay_return.php       # Xử lý kết quả thanh toán VNPAY
 │   │
 │   ├── admin/                 # Khu vực quản trị (yêu cầu đăng nhập Admin)
 │   │   ├── index.php          # Dashboard tổng quan
 │   │   ├── products.php       # Quản lý sản phẩm
 │   │   ├── orders.php         # Quản lý đơn hàng
 │   │   ├── users.php          # Quản lý người dùng
 │   │   ├── inventory.php      # Quản lý kho hàng
 │   │   ├── flash_sales.php    # Chương trình Flash Sale
 │   │   ├── vouchers.php       # Mã giảm giá
 │   │   ├── warranties.php     # Phiếu bảo hành
 │   │   ├── news.php           # Quản lý tin tức
 │   │   ├── contacts.php       # Xử lý yêu cầu liên hệ
 │   │   ├── admin_chat.php     # Chat trực tiếp với khách
 │   │   ├── ai_chatbot.php     # Quản lý chatbot AI
 │   │   ├── slides.php         # Quản lý slider
 │   │   ├── brands.php         # Quản lý thương hiệu
 │   │   ├── footer_settings.php# Cài đặt footer
 │   │   └── export_stats.php   # Xuất báo cáo thống kê
 │   │
 │   ├── api/                   # REST API nội bộ (JSON responses)
 │   │   ├── cart.php           # API giỏ hàng
 │   │   ├── auth.php           # API xác thực
 │   │   ├── search.php         # API tìm kiếm
 │   │   ├── review.php         # API đánh giá sản phẩm
 │   │   ├── ai_processor.php   # API xử lý câu hỏi AI
 │   │   ├── chat_send.php      # API gửi tin nhắn
 │   │   ├── chat_fetch.php     # API lấy tin nhắn mới
 │   │   ├── dashboard_stats.php# API thống kê dashboard (AJAX)
 │   │   ├── get_product_variants.php # API lấy biến thể sản phẩm
 │   │   ├── cancel_order.php   # API hủy đơn hàng
 │   │   ├── contact_submit.php # API gửi form liên hệ
 │   │   ├── upload_avatar.php  # API upload ảnh đại diện
 │   │   ├── collect_voucher.php# API nhận/áp voucher
 │   │   └── webhook_vietqr.php # Webhook nhận thanh toán VietQR
 │   │
 │   └── assets/                # Tài nguyên tĩnh (CSS, JS, images, fonts)
 │
 └── database/
     ├── vtech_store.sql        # File SQL khởi tạo toàn bộ CSDL
     ├── seed_real_data.php     # Script tạo dữ liệu mẫu
     └── migrate_*.php          # Các script migration nâng cấp CSDL

================================================================================
 IV. CƠ SỞ DỮ LIỆU (MySQL)
================================================================================

 Tên CSDL: vtech_store

 Các bảng chính:
 ┌──────────────────────┬────────────────────────────────────────────────────┐
 │ Bảng                 │ Mô tả                                              │
 ├──────────────────────┼────────────────────────────────────────────────────┤
 │ users                │ Tài khoản người dùng, phân quyền                  │
 │ user_addresses       │ Địa chỉ giao hàng (hỗ trợ nhiều địa chỉ/user)    │
 │ products             │ Sản phẩm chính (tên, mô tả, danh mục, hãng)       │
 │ product_variants     │ Biến thể sản phẩm (màu sắc, dung lượng, giá, ảnh) │
 │ inventory            │ Tồn kho theo từng biến thể (SKU)                  │
 │ inventory_logs       │ Lịch sử biến động tồn kho                         │
 │ orders               │ Đơn hàng chính                                     │
 │ order_items          │ Chi tiết sản phẩm trong đơn hàng                   │
 │ cart_items           │ Giỏ hàng (lưu DB cho user đã đăng nhập)           │
 │ flash_sales          │ Chương trình Flash Sale                             │
 │ flash_sale_items     │ Sản phẩm/biến thể áp dụng Flash Sale              │
 │ coupons              │ Mã giảm giá (voucher)                              │
 │ user_coupons         │ Voucher đã nhận/đã dùng theo user                 │
 │ reviews              │ Đánh giá sản phẩm của khách hàng                  │
 │ product_questions    │ Câu hỏi Q&A về sản phẩm                           │
 │ warranties           │ Phiếu bảo hành                                     │
 │ chat_messages        │ Lịch sử chat giữa khách và admin                  │
 │ ai_chat_history      │ Lịch sử hội thoại với chatbot AI                  │
 │ contacts             │ Yêu cầu liên hệ từ khách hàng                     │
 │ news                 │ Bài viết blog/tin tức                              │
 │ news_categories      │ Danh mục tin tức                                   │
 │ banners              │ Banner quảng cáo                                   │
 │ slides               │ Ảnh slider trang chủ                               │
 │ brands               │ Thương hiệu sản phẩm                              │
 │ categories           │ Danh mục sản phẩm                                 │
 │ footer_settings      │ Cài đặt thông tin chân trang                      │
 │ newsletter_emails    │ Danh sách email đăng ký nhận bản tin              │
 │ vnpay_transactions   │ Lịch sử giao dịch VNPAY                           │
 └──────────────────────┴────────────────────────────────────────────────────┘

================================================================================
 V. YÊU CẦU HỆ THỐNG
================================================================================

 Môi trường phát triển:
  • XAMPP 8.x trở lên (Apache + MySQL + PHP)
  • PHP >= 7.4 (khuyến nghị PHP 8.x)
  • MySQL 5.7 / MariaDB 10.4 trở lên
  • Trình duyệt hiện đại (Chrome, Firefox, Edge)

 Thư viện & công cụ sử dụng:
  • PHPMailer         — Gửi email
  • Chart.js          — Biểu đồ thống kê dashboard
  • Font Awesome      — Bộ icon
  • Google Fonts      — Typography (Be Vietnam Pro)
  • VNPAY SDK (PHP)  — Tích hợp cổng thanh toán

================================================================================
 VI. HƯỚNG DẪN CÀI ĐẶT
================================================================================

 Bước 1: Sao chép mã nguồn
 ──────────────────────────
   Đặt toàn bộ thư mục dự án vào:
     C:\xampp\htdocs\v_tech_store\

 Bước 2: Tạo cơ sở dữ liệu
 ──────────────────────────
   1. Mở phpMyAdmin: http://localhost/phpmyadmin
   2. Tạo database mới tên: vtech_store
   3. Import file: database/vtech_store.sql
   4. (Tùy chọn) Chạy seed data: http://localhost/v_tech_store/database/seed_real_data.php

 Bước 3: Cấu hình hệ thống
 ──────────────────────────
   Mở file: app/Core/config.php
   Chỉnh sửa các thông số:

     // Cấu hình Database
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'vtech_store');

     // Cấu hình Email (PHPMailer)
     define('MAIL_HOST',     'smtp.gmail.com');
     define('MAIL_USER',     'your_email@gmail.com');
     define('MAIL_PASSWORD', 'your_app_password');

     // Cấu hình VNPAY
     define('VNPAY_TMN_CODE',    'YOUR_TMN_CODE');
     define('VNPAY_HASH_SECRET', 'YOUR_HASH_SECRET');

 Bước 4: Khởi động
 ──────────────────
   1. Bật XAMPP: Apache + MySQL
   2. Truy cập: http://localhost/v_tech_store/public/

 Bước 5: Đăng nhập quản trị
 ────────────────────────────
   URL Admin : http://localhost/v_tech_store/public/admin/
   Tài khoản : admin@vtech.com
   Mật khẩu  : (xem trong file seed_real_data.php hoặc tạo mới)

================================================================================
 VII. PHÂN QUYỀN HỆ THỐNG
================================================================================

 ┌────────────┬────────────────────────────────────────────────────────────┐
 │ Vai trò    │ Quyền hạn                                                  │
 ├────────────┼────────────────────────────────────────────────────────────┤
 │ Admin      │ Toàn quyền — quản lý tất cả chức năng hệ thống            │
 │ Staff      │ Quản lý đơn hàng, kho, sản phẩm (không có phân quyền)     │
 │ Customer   │ Mua hàng, xem đơn, chat, đánh giá, tra cứu bảo hành       │
 └────────────┴────────────────────────────────────────────────────────────┘

================================================================================
 VIII. LUỒNG NGHIỆP VỤ CHÍNH
================================================================================

 Luồng mua hàng:
   Trang chủ → Xem sản phẩm → Chọn biến thể → Thêm giỏ hàng →
   Áp voucher → Chọn địa chỉ → Chọn thanh toán (COD/VNPAY) →
   Xác nhận đơn → Nhận email xác nhận → Theo dõi trạng thái

 Luồng thanh toán VNPAY:
   Checkout → Tạo URL thanh toán (vnpay_create.php) →
   Chuyển hướng VNPAY → Khách quét QR → VNPAY gọi IPN →
   Hệ thống xác nhận → Cập nhật trạng thái đơn hàng

 Luồng Flash Sale:
   Admin tạo Flash Sale → Chọn biến thể cụ thể + giảm giá →
   Hệ thống tự động hiển thị giá KM + đếm ngược →
   Khi hết thời gian → Giá tự động hoàn nguyên

================================================================================
 IX. GHI CHÚ PHÁT TRIỂN
================================================================================

  • Dự án chạy thuần PHP, không sử dụng framework (Laravel/Symfony)
  • Session được dùng để lưu giỏ hàng tạm cho khách chưa đăng nhập
  • Tất cả truy vấn CSDL dùng PDO Prepared Statements (chống SQL Injection)
  • Password được mã hóa bằng password_hash() / password_verify()
  • API nội bộ trả về JSON, giao tiếp qua AJAX (jQuery/Fetch)
  • Hình ảnh upload được lưu trong: public/uploads/

================================================================================
 X. THÔNG TIN LIÊN HỆ
================================================================================

  Dự án     : V-Tech Store
  Mục đích  : Đồ án học phần / Dự án tốt nghiệp
  Môn học   : Lập trình Web / Thương mại điện tử
  Năm học   : 2025 – 2026

================================================================================
                         © 2026 V-Tech Store. All rights reserved.
================================================================================
