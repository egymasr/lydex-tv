<?php
// admin/settings.php - Site Settings
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

if (!isset($_SESSION['lydex_admin'])) {
    header('Location: login.php');
    exit;
}

$db = db();
$settings = $db->query("SELECT * FROM site_settings ORDER BY id")->fetchAll();

// Update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $settingKey = substr($key, 8);
            $stmt = $db->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->execute([$value, $settingKey]);
        }
    }
    header('Location: settings.php?updated=1');
    exit;
}

$updated = isset($_GET['updated']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات — <?= SITE_NAME ?></title>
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
            <a href="content.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-film ml-3"></i> إدارة المحتوى</a>
            <a href="settings.php" class="flex items-center px-6 py-3 bg-purple-600 text-white"><i class="fas fa-cog ml-3"></i> الإعدادات</a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-gray-700 mt-8"><i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="mr-64 p-8">
        <h2 class="text-3xl font-bold mb-8">⚙️ الإعدادات</h2>

        <?php if ($updated): ?>
        <div class="mb-6 p-4 bg-green-600/20 border border-green-600/30 rounded-xl text-green-400">
            <i class="fas fa-check-circle ml-2"></i> تم حفظ الإعدادات بنجاح!
        </div>
        <?php endif; ?>

        <form method="POST" class="glass rounded-2xl p-8">
            <div class="space-y-6">
                <?php foreach ($settings as $setting): ?>
                <div>
                    <label class="block font-medium mb-2"><?= htmlspecialchars($setting['description']) ?></label>
                    <input type="text" name="setting_<?= $setting['setting_key'] ?>" value="<?= htmlspecialchars($setting['setting_value']) ?>"
                           class="w-full bg-white/5 border border-white/10 rounded-xl py-3 px-4 text-white focus:outline-none focus:border-purple-500 transition">
                    <p class="text-xs text-gray-500 mt-1">المفتاح: <?= $setting['setting_key'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10">
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-3 rounded-xl font-bold hover:opacity-90 transition">
                    <i class="fas fa-save ml-2"></i> حفظ الإعدادات
                </button>
            </div>
        </form>

        <div class="glass rounded-2xl p-8 mt-8">
            <h3 class="text-xl font-bold mb-4">🔧 إعدادات الموقع (config.php)</h3>
            <p class="text-gray-400 mb-4">لتعديل الإعدادات الأساسية (Xtream URL, TMDB API Key, إلخ)، عدل ملف <code>config/config.php</code></p>

            <div class="bg-black/30 rounded-xl p-4 font-mono text-sm text-gray-300 overflow-x-auto">
                <p>// الملف: config/config.php</p>
                <p>define('XTREAM_URL', '<?= XTREAM_URL ?>');</p>
                <p>define('TMDB_API_KEY', '<?= substr(TMDB_API_KEY, 0, 10) ?>...');</p>
                <p>define('SITE_NAME', '<?= SITE_NAME ?>');</p>
            </div>
        </div>
    </div>
</body>
</html>