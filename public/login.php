<?php
// ============================================================
// login.php — Đăng nhập
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Cart.php';

// Nếu đã login → redirect trang chủ
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$next   = get('next', SITE_URL . '/index.php');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = post('email');
    $password = post('password');

    if (empty($email) || empty($password)) {
        $errors[] = 'Vui lòng nhập đầy đủ email và mật khẩu.';
    } else {
        $result = User::login($email, $password);
        if ($result['success']) {
            Cart::mergeGuestCart($_SESSION['user_id']);
            redirect($next ?: SITE_URL . '/index.php');
        } else {
            $errors[] = $result['message'];
        }
    }
}

$pageTitle = 'Đăng Nhập | V-Tech';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= $pageTitle ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1,h2,h3 { font-family: 'Be Vietnam Pro', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; vertical-align: middle; }
    </style>
</head>
<body class="min-h-screen flex bg-slate-50">

<!-- Left Brand Panel -->
<div class="hidden lg:flex w-5/12 bg-[#031f41] text-white flex-col justify-between p-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] rounded-full border-[60px] border-white/20"></div>
        <div class="absolute -bottom-48 -right-48 w-[700px] h-[700px] rounded-full border-[80px] border-white/10"></div>
    </div>
    <div class="relative z-10">
        <a href="<?= SITE_URL ?>/index.php" class="text-3xl font-black tracking-tighter">V-TECH</a>
    </div>
    <div class="relative z-10 space-y-8 max-w-sm">
        <?php foreach ([
            ['icon' => 'verified_user', 'title' => 'Bảo mật tuyệt đối', 'desc' => 'Dữ liệu của bạn được mã hóa và bảo vệ an toàn.'],
            ['icon' => 'local_shipping', 'title' => 'Giao hàng toàn quốc', 'desc' => 'Theo dõi đơn hàng realtime, tận nơi trong 24h.'],
            ['icon' => 'card_giftcard', 'title' => 'Ưu đãi thành viên', 'desc' => 'Giảm giá độc quyền và quà tặng cho mọi đơn hàng.'],
        ] as $feat): ?>
        <div class="flex items-start gap-4">
            <div class="p-2.5 rounded-xl bg-white/10 flex-shrink-0">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;"><?= $feat['icon'] ?></span>
            </div>
            <div>
                <h3 class="font-bold text-lg"><?= $feat['title'] ?></h3>
                <p class="text-slate-400 text-sm mt-1"><?= $feat['desc'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <p class="relative z-10 text-slate-500 text-sm italic">"Hơn 500,000 khách hàng đã tin tưởng V-Tech"</p>
</div>

<!-- Right Login Form -->
<div class="flex-1 flex flex-col items-center justify-center py-12 px-6 md:px-16">
    <div class="w-full max-w-md">
        <!-- Mobile Logo -->
        <a href="<?= SITE_URL ?>/index.php" class="lg:hidden block text-2xl font-black text-[#031f41] mb-10">V-TECH</a>

        <h2 class="text-4xl font-black text-[#031f41] tracking-tight">Chào mừng trở lại!</h2>
        <p class="text-slate-500 mt-2 font-medium">Đăng nhập để tiếp tục mua sắm.</p>

        <?php if (!empty($errors)): ?>
        <div class="mt-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">
            <?= implode('<br>', array_map('e', $errors)) ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="mt-10 space-y-5">
            <input type="hidden" name="next" value="<?= e($next) ?>"/>
            <div class="space-y-1.5">
                <label class="text-xs font-black uppercase tracking-wider text-slate-500">Email *</label>
                <input name="email" type="email" required value="<?= e(post('email')) ?>"
                       class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#2b6485] transition-all"
                       placeholder="your@email.com"/>
            </div>
            <div class="space-y-1.5">
                <label class="text-xs font-black uppercase tracking-wider text-slate-500">Mật khẩu *</label>
                <div class="relative">
                    <input id="pw" name="password" type="password" required
                           class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#2b6485] transition-all pr-12"
                           placeholder="••••••••"/>
                    <button type="button" onclick="document.getElementById('pw').type = document.getElementById('pw').type === 'password' ? 'text' : 'password'"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <span class="material-symbols-outlined text-lg">visibility</span>
                    </button>
                </div>
            </div>
            <div class="flex justify-end">
                <a href="#" class="text-sm text-[#2b6485] font-bold hover:underline">Quên mật khẩu?</a>
            </div>
            <button type="submit"
                    class="w-full py-4 bg-gradient-to-r from-[#031f41] to-[#1d3557] hover:from-[#1d3557] hover:to-[#031f41] text-white font-black rounded-full text-lg transition-all shadow-lg">
                Đăng nhập
                <span class="material-symbols-outlined ml-2" style="font-variation-settings:'FILL' 1;">arrow_forward</span>
            </button>
        </form>

        <p class="mt-10 text-center text-sm text-slate-500">
            Chưa có tài khoản?
            <a href="<?= SITE_URL ?>/register.php" class="text-[#e63946] font-black hover:underline ml-1">Đăng ký miễn phí</a>
        </p>

        <!-- Demo accounts info -->
        <div class="mt-6 bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-xs">
            <strong>Tài khoản Demo:</strong><br>
            Admin: admin@vtech.vn / password<br>
            User: user@example.com / password
        </div>
    </div>
</div>
</body>
</html>
