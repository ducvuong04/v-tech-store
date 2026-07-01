<?php
session_start();
$_SESSION['user_id']=1;
$_SERVER['REQUEST_METHOD']='POST';
$_POST['order_id']=5;
require 'public/api/cancel_order.php';

