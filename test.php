<?php
require_once 'app/Core/db.php';
require_once 'app/Models/Order.php';
try {
   Order::updateStatus(1, 'cancelled');
} catch (Throwable $e) {
   echo $e->getMessage();
}

