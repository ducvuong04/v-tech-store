<?php
session_start();
$_SESSION['user_id'] = 1;
session_write_close(); // save session to file

$ch = curl_init('http://localhost/v_tech_store/public/api/cancel_order.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, ['order_id' => 5]);
curl_setopt($ch, CURLOPT_COOKIE, 'vtech_session=' . session_id());
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP CODE: $httpcode\n";
echo "RESPONSE: $response\n";
