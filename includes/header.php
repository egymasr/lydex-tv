<?php
// includes/header.php
require_once __DIR__ . '/../config/config.php';

session_start();
$isLoggedIn = isset($_SESSION['lydex_user']);
$isAdmin = isset($_SESSION['lydex_admin']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        * { font-family: 'Cairo', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
        .quality-badge { position: absolute; top: 10px; right: 10px; }
        .poster-img { aspect-ratio: 2/3; object-fit: cover; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -2px; right: 0; width: 0; height: 2px; background: #e94560; transition: width 0.3s; }
        .nav-link:hover::after { width: 100%; }
        .loading-skeleton { background: linear-gradient(90deg, #1a1a2e 25%, #16213e 50%, #1a1a2e 75%); background-size: 200% 100%; animation: loading 1.5s infinite; }
        @keyframes loading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    </style>
</head>
<body class="gradient-bg text-white min-h-screen">
    <!-- Navigation -->
    <nav class="fixed top-0 right-0 left-0 z-50 glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-pink-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-play text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">LYDEX TV</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/" class="nav-link text-gray-300 hover:text-white transition">الرئيسية</a>
                    <a href="/pages/movies.php" class="nav-link text-gray-300 hover:text-white transition">أفلام</a>
                    <a href="/pages/series.php" class="nav-link text-gray-300 hover:text-white transition">مسلسلات</a>
                    <a href="/pages/live.php" class="nav-link text-gray-300 hover:text-white transition">بث مباشر</a>
                    <a href="/pages/request.php" class="nav-link text-gray-300 hover:text-white transition">طلب محتوى</a>
                </div>

                <!-- User Actions -->
                <div class="flex items-center gap-4">
                    <?php if ($isLoggedIn): ?>
                        <div class="relative group">
                            <button class="flex items-center gap-2 glass px-4 py-2 rounded-xl hover:bg-white/10 transition">
                                <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center text-sm">
                                    <?= strtoupper(substr($_SESSION['lydex_user']['username'], 0, 1)) ?>
                                </div>
                                <span class="hidden sm:block text-sm"><?= htmlspecialchars($_SESSION['lydex_user']['username']) ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute top-full left-0 mt-2 w-48 glass rounded-xl overflow-hidden hidden group-hover:block">
                                <a href="/pages/profile.php" class="block px-4 py-3 hover:bg-white/10 transition"><i class="fas fa-user ml-2"></i> حسابي</a>
                                <a href="/pages/profile.php?tab=requests" class="block px-4 py-3 hover:bg-white/10 transition"><i class="fas fa-clipboard-list ml-2"></i> طلباتي</a>
                                <a href="/pages/profile.php?tab=favorites" class="block px-4 py-3 hover:bg-white/10 transition"><i class="fas fa-heart ml-2"></i> المفضلة</a>
                                <div class="border-t border-white/10"></div>
                                <button onclick="logout()" class="w-full text-right px-4 py-3 hover:bg-red-600/20 text-red-400 transition"><i class="fas fa-sign-out-alt ml-2"></i> تسجيل الخروج</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/pages/login.php" class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-2 rounded-xl hover:opacity-90 transition font-semibold">
                            تسجيل الدخول
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer for fixed nav -->
    <div class="h-16"></div>

    <script>
    async function logout() {
        const res = await fetch('/api/auth.php?action=logout');
        const data = await res.json();
        if (data.success) {
            window.location.href = '/';
        }
    }
    </script>
