<?php
// admin/content.php - Content Management
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

if (!isset($_SESSION['lydex_admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المحتوى — <?= SITE_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="gradient-bg text-white min-h-screen">
    <!-- Sidebar -->
    <div class="fixed right-0 top-0 h-full w-64 bg-gray-800 border-l border-gray-700 z-50">
        <div class="p-6 text-center border-b border-gray-700">
            <h1 class="text-2xl font-bold text-purple-400">🎬 LYDEX TV</h1>
            <p class="text-sm text-gray-400 mt-1">لوحة التحكم</p>
        </div>
        <nav class="mt-6">
            <a href="dashboard.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-home ml-3"></i> الرئيسية</a>
            <a href="requests.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-clipboard-list ml-3"></i> طلبات المحتوى</a>
            <a href="users.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-users ml-3"></i> المستخدمين</a>
            <a href="content.php" class="flex items-center px-6 py-3 bg-purple-600 text-white"><i class="fas fa-film ml-3"></i> إدارة المحتوى</a>
            <a href="settings.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-cog ml-3"></i> الإعدادات</a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-gray-700 mt-8"><i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="mr-64 p-8">
        <h2 class="text-3xl font-bold mb-8">🎬 إدارة المحتوى</h2>

        <div class="glass rounded-2xl p-8 text-center">
            <i class="fas fa-info-circle text-6xl text-purple-400 mb-4"></i>
            <h3 class="text-xl font-bold mb-2">المحتوى يُدار من لوحة Xtream</h3>
            <p class="text-gray-400 mb-6">يتم جلب المحتوى مباشرة من لوحة Xtream Codes الخاصة بك. لا حاجة للمزامنة اليدوية.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="glass rounded-xl p-6">
                    <i class="fas fa-film text-4xl text-blue-400 mb-3"></i>
                    <h4 class="font-bold">الأفلام</h4>
                    <p class="text-sm text-gray-400 mt-2">يتم جلبها تلقائياً من Xtream</p>
                </div>
                <div class="glass rounded-xl p-6">
                    <i class="fas fa-tv text-4xl text-purple-400 mb-3"></i>
                    <h4 class="font-bold">المسلسلات</h4>
                    <p class="text-sm text-gray-400 mt-2">يتم جلبها تلقائياً من Xtream</p>
                </div>
                <div class="glass rounded-xl p-6">
                    <i class="fas fa-broadcast-tower text-4xl text-green-400 mb-3"></i>
                    <h4 class="font-bold">البث المباشر</h4>
                    <p class="text-sm text-gray-400 mt-2">يتم جلبه تلقائياً من Xtream</p>
                </div>
            </div>

            <div class="mt-8 p-4 bg-yellow-600/10 border border-yellow-600/20 rounded-xl">
                <p class="text-yellow-400"><i class="fas fa-lightbulb ml-2"></i> لإضافة محتوى جديد، أضفه في لوحة Xtream Codes وسيظهر تلقائياً في الموقع.</p>
            </div>
        </div>
    </div>
</body>
</html>