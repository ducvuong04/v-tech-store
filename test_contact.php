<?php
$_SERVER['REQUEST_METHOD']='POST'; 
$_POST=['full_name'=>'Test User', 'email'=>'test@example.com', 'phone'=>'0123456789', 'subject'=>'Tư vấn mua hàng', 'message'=>'Đây là nội dung cần gửi dài hơn 10 ký tự.']; 
include 'public/api/contact_submit.php';
