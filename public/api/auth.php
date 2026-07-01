<?php
// ============================================================
// api/auth.php — Authentication API
// ============================================================
require_once __DIR__ . '/../../app/Core/config.php';
require_once __DIR__ . '/../../app/Core/functions.php';
require_once __DIR__ . '/../../app/Core/auth.php';
require_once __DIR__ . '/../../app/Models/User.php';
require_once __DIR__ . '/../../app/Models/Cart.php';

header('Content-Type: application/json; charset=utf-8');
$action = $_GET['action'] ?? $_POST['action'] ?? 'status';

switch ($action) {
    case 'login':
        $email    = post('email');
        $password = post('password');
        $result   = User::login($email, $password);
        if ($result['success']) {
            // Merge giỏ hàng guest
            Cart::mergeGuestCart($_SESSION['user_id']);
        }
        jsonResponse($result, $result['success'] ? 200 : 401);
        break;

    case 'register':
        $result = User::register([
            'first_name' => post('first_name'),
            'last_name'  => post('last_name'),
            'email'      => post('email'),
            'phone'      => post('phone'),
            'password'   => post('password'),
            'gender'     => post('gender', 'male'),
        ]);
        jsonResponse($result, $result['success'] ? 200 : 400);
        break;

    case 'logout':
        logoutSession();
        jsonResponse(['success' => true, 'redirect' => SITE_URL . '/index.php']);
        break;

    case 'status':
        $user = currentUser();
        jsonResponse([
            'logged_in' => isLoggedIn(),
            'is_admin'  => isAdmin(),
            'is_staff'  => isStaff(),
            'user'      => $user,
            'cart_count'=> Cart::getCount(),
        ]);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Action không hợp lệ.'], 400);
}
