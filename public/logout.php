<?php
require_once __DIR__ . '/../app/Core/auth.php';
logoutSession();
redirect('index.php');
