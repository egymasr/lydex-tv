<?php
// admin/login.php - Admin Login
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

// Redirect if already logged in as admin
if (isset($_SESSION['lydex_admin'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = db();
    $stmt = $db->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = TRUE");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['lydex_admin'] = [
            'id' => $admin['id'],
            'username' => $admin['username'],
            'name' => $admin['full_name'],
            'role' => $admin['role'],
            'login_time' => time()
        ];

        // Update last login
        $stmt = $db->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$admin['id']]);

        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - تسجيل الدخول</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        * { font-family: 'Cairo', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="gradient-bg text-white min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-4">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shield-alt text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold">LYDEX TV</h1>
            <p class="text-gray-400 mt-2">لوحة تحكم الإدارة</p>
        </div>

        <div class="glass rounded-3xl p-8">
            <?php if ($error): ?>
                <div class="mb-6 p-4 bg-red-600/20 border border-red-600/30 rounded-xl text-red-400 text-sm text-center">
                    <i class="fas fa-exclamation-circle ml-2"></i><?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">اسم المستخدم</label>
                    <div class="relative">
                        <i class="fas fa-user absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="username" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 transition"
                               placeholder="اسم المستخدم">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">كلمة المرور</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 transition"
                               placeholder="كلمة المرور">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-4 rounded-xl font-bold text-lg hover:opacity-90 transition">
                    <i class="fas fa-sign-in-alt ml-2"></i> دخول لوحة التحكم
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                <p>الدخول للمدراء فقط</p>
                <a href="/" class="text-purple-400 hover:text-purple-300 mt-2 inline-block">العودة للموقع</a>
            </div>
        </div>
    </div>
</body>
</html>