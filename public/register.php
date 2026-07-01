<?php
// ============================================================
// register.php — Đăng ký tài khoản
// ============================================================
require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/functions.php';
require_once __DIR__ . '/../app/Core/auth.php';
require_once __DIR__ . '/../app/Models/User.php';

if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim(post('first_name'));
    $lastName  = trim(post('last_name'));
    $email     = trim(post('email'));
    $phone     = trim(post('phone'));
    $password  = post('password');
    $confirm   = post('confirm_password');
    $gender    = post('gender', 'male');

    if (!$firstName || !$lastName) $errors[] = 'Vui lòng nhập họ và tên.';
    if (!isValidEmail($email))     $errors[] = 'Email không hợp lệ.';
    if (strlen($password) < 6)     $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    if ($password !== $confirm)    $errors[] = 'Mật khẩu xác nhận không khớp.';

    if (empty($errors)) {
        $result = User::register([
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
            'phone'      => $phone,
            'password'   => $password,
            'gender'     => $gender,
        ]);
        if ($result['success']) {
            setFlash('success', 'Đăng ký thành công! Hãy đăng nhập để tiếp tục.');
            redirect(SITE_URL . '/login.php');
        } else {
            $errors[] = $result['message'];
        }
    }
}

$pageTitle = 'Đăng Ký | V-Tech';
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
<div class="hidden lg:flex w-5/12 bg-[#92001c] text-white flex-col justify-between p-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute -top-32 -left-32 w-[600px] h-[600px] rounded-full border-[60px] border-white/20"></div>
        <div class="absolute -bottom-48 -right-48 w-[700px] h-[700px] rounded-full border-[80px] border-white/10"></div>
    </div>
    <div class="relative z-10">
        <a href="<?= SITE_URL ?>/index.php" class="text-3xl font-black tracking-tighter">V-TECH</a>
    </div>
    <div class="relative z-10 space-y-8 max-w-sm">
        <?php foreach ([
            ['icon' => 'card_giftcard', 'title' => 'Ưu đãi thành viên exclusive', 'desc' => 'Đặc quyền giảm giá và quà tặng dành riêng cho bạn.'],
            ['icon' => 'local_shipping', 'title' => 'Theo dõi đơn hàng realtime', 'desc' => 'Cập nhật vị trí kiện hàng chính xác từng phút.'],
            ['icon' => 'notifications_active', 'title' => 'Nhận thông báo flash sale', 'desc' => 'Không bao giờ bỏ lỡ các deal công nghệ hot nhất.'],
        ] as $feat): ?>
        <div class="flex items-start gap-4">
            <div class="p-2.5 rounded-xl bg-white/10 flex-shrink-0">
                <span class="material-symbols-outlined"><?= $feat['icon'] ?></span>
            </div>
            <div>
                <h3 class="font-bold text-lg"><?= $feat['title'] ?></h3>
                <p class="text-red-300 text-sm mt-1"><?= $feat['desc'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <p class="relative z-10 text-red-400 text-sm italic">"Hơn 500,000 khách hàng đã tin tưởng V-Tech"</p>
</div>

<!-- Right Register Form -->
<div class="flex-1 flex flex-col items-center justify-start py-12 px-6 md:px-16 overflow-y-auto">
    <div class="w-full max-w-xl">
        <a href="<?= SITE_URL ?>/index.php" class="lg:hidden block text-2xl font-black text-[#031f41] mb-10">V-TECH</a>

        <h2 class="text-4xl font-black text-[#031f41] tracking-tight">Tạo tài khoản mới</h2>
        <p class="text-slate-500 mt-2 font-medium">Chỉ mất 30 giây để bắt đầu!</p>

        <?php if (!empty($errors)): ?>
        <div class="mt-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium space-y-1">
            <?php foreach ($errors as $err): ?><div>• <?= e($err) ?></div><?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="mt-10 space-y-5">
            <!-- Name -->
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-black uppercase tracking-wider text-slate-500">Họ *</label>
                    <input name="first_name" required value="<?= e(post('first_name')) ?>"
                           class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                           placeholder="Nguyễn"/>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-black uppercase tracking-wider text-slate-500">Tên *</label>
                    <input name="last_name" required value="<?= e(post('last_name')) ?>"
                           class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                           placeholder="Văn A"/>
                </div>
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label class="text-xs font-black uppercase tracking-wider text-slate-500">Email *</label>
                <input name="email" type="email" required value="<?= e(post('email')) ?>"
                       class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                       placeholder="email@example.com"/>
            </div>

            <!-- Phone -->
            <div class="space-y-1.5">
                <label class="text-xs font-black uppercase tracking-wider text-slate-500">Số điện thoại</label>
                <div class="flex gap-2">
                    <div class="bg-slate-200 px-4 rounded-xl flex items-center font-bold text-sm text-slate-600">+84</div>
                    <input name="phone" type="tel" value="<?= e(post('phone')) ?>"
                           class="flex-1 bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                           placeholder="0xxxxxxxxx"/>
                </div>
            </div>

            <!-- Passwords -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-black uppercase tracking-wider text-slate-500">Mật khẩu *</label>
                    <input name="password" type="password" required
                           class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                           placeholder="Tối thiểu 6 ký tự"/>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-black uppercase tracking-wider text-slate-500">Xác nhận *</label>
                    <input name="confirm_password" type="password" required
                           class="w-full bg-slate-100 border-none rounded-xl px-5 py-3.5 text-sm focus:ring-2 focus:ring-[#92001c] transition-all"
                           placeholder="Nhập lại mật khẩu"/>
                </div>
            </div>

            <!-- Gender -->
            <div class="space-y-2">
                <label class="text-xs font-black uppercase tracking-wider text-slate-500">Giới tính</label>
                <div class="flex gap-6">
                    <?php foreach (['male' => 'Nam', 'female' => 'Nữ', 'other' => 'Khác'] as $val => $label): ?>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="gender" value="<?= $val ?>" <?= post('gender','male') === $val ? 'checked' : '' ?>
                               class="text-[#92001c] focus:ring-0"/>
                        <span class="text-sm font-medium"><?= $label ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Terms -->
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" required class="mt-1 rounded focus:ring-0 w-4 h-4 text-[#92001c]"/>
                <span class="text-xs text-slate-500 leading-relaxed">
                    Tôi đồng ý với <a href="#" class="text-[#92001c] font-bold hover:underline">Điều khoản dịch vụ</a>
                    và <a href="#" class="text-[#92001c] font-bold hover:underline">Chính sách bảo mật</a> của V-Tech.
                </span>
            </label>

            <button type="submit"
                    class="w-full py-4 bg-gradient-to-r from-[#92001c] to-[#700013] hover:opacity-90 text-white font-black rounded-full text-lg transition-all shadow-lg">
                Tạo tài khoản
                <span class="material-symbols-outlined ml-2">arrow_forward</span>
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            Đã có tài khoản?
            <a href="<?= SITE_URL ?>/login.php" class="text-[#031f41] font-black hover:underline ml-1">Đăng nhập ngay</a>
        </p>
    </div>
</div>
</body>
</html>
