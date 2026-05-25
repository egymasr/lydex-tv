<?php
// admin/users.php - Users Management
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

if (!isset($_SESSION['lydex_admin'])) {
    header('Location: login.php');
    exit;
}

$db = db();

// Get users with pagination
$page = (int)($_GET['page'] ?? 1);
$perPage = 20;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $db->prepare("SELECT * FROM users WHERE xtream_username LIKE ? OR display_name LIKE ? OR email LIKE ? ORDER BY last_login DESC LIMIT ? OFFSET ?");
    $stmt->execute(["%$search%", "%$search%", "%$search%", $perPage, $offset]);
} else {
    $stmt = $db->prepare("SELECT * FROM users ORDER BY last_login DESC LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);
}

$users = $stmt->fetchAll();

$totalUsers = $db->query("SELECT COUNT(*) FROM users" . ($search ? " WHERE xtream_username LIKE '%$search%' OR display_name LIKE '%$search%' OR email LIKE '%$search%'" : ""))->fetchColumn();
$totalPages = ceil($totalUsers / $perPage);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستخدمين — <?= SITE_NAME ?></title>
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
            <a href="users.php" class="flex items-center px-6 py-3 bg-purple-600 text-white"><i class="fas fa-users ml-3"></i> المستخدمين</a>
            <a href="content.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-film ml-3"></i> إدارة المحتوى</a>
            <a href="settings.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-cog ml-3"></i> الإعدادات</a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-gray-700 mt-8"><i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="mr-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold">👥 المستخدمين</h2>
            <p class="text-gray-400">إجمالي: <?= number_format($totalUsers) ?> مستخدم</p>
        </div>

        <!-- Search -->
        <div class="glass rounded-2xl p-4 mb-8">
            <form method="GET" class="flex gap-4">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                           class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500"
                           placeholder="بحث بالاسم أو البريد...">
                </div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 px-6 py-3 rounded-xl transition">
                    <i class="fas fa-search"></i> بحث
                </button>
                <?php if ($search): ?>
                    <a href="users.php" class="glass hover:bg-white/10 px-6 py-3 rounded-xl transition">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Users Table -->
        <div class="glass rounded-2xl overflow-hidden">
            <table class="w-full text-right">
                <thead class="border-b border-gray-700 bg-white/5">
                    <tr class="text-gray-400 text-sm">
                        <th class="py-4 px-6">المستخدم</th>
                        <th class="py-4 px-6">الحالة</th>
                        <th class="py-4 px-6">الاشتراك</th>
                        <th class="py-4 px-6">آخر دخول</th>
                        <th class="py-4 px-6">الشاشات</th>
                        <th class="py-4 px-6">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr class="border-b border-gray-700/50 hover:bg-white/5 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-pink-600 rounded-full flex items-center justify-center font-bold">
                                    <?= strtoupper(substr($user['xtream_username'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="font-medium"><?= htmlspecialchars($user['display_name'] ?? $user['xtream_username']) ?></p>
                                    <p class="text-xs text-gray-400"><?= htmlspecialchars($user['xtream_username']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-xs <?= $user['subscription_status'] === 'active' ? 'bg-green-600/20 text-green-400' : 'bg-red-600/20 text-red-400' ?>">
                                <?= $user['subscription_status'] === 'active' ? '🟢 نشط' : '🔴 ' . $user['subscription_status'] ?>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-sm">
                            <?= $user['exp_date'] ? date('Y-m-d', strtotime($user['exp_date'])) : 'غير محدود' ?>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-400">
                            <?= $user['last_login'] ? date('Y-m-d H:i', strtotime($user['last_login'])) : 'لم يسبق' ?>
                        </td>
                        <td class="py-4 px-6 text-sm">
                            <?= $user['current_connections'] ?> / <?= $user['max_connections'] ?>
                        </td>
                        <td class="py-4 px-6">
                            <button onclick="viewUser(<?= $user['id'] ?>)" class="text-purple-400 hover:text-purple-300 text-sm">
                                <i class="fas fa-eye"></i> عرض
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex justify-center gap-2 mt-8">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                   class="w-10 h-10 rounded-xl flex items-center justify-center <?= $i === $page ? 'bg-purple-600' : 'glass hover:bg-white/10' ?> transition">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>

    <script>
    function viewUser(id) {
        // TODO: Show user details modal
        alert('عرض تفاصيل المستخدم: ' + id);
    }
    </script>
</body>
</html>