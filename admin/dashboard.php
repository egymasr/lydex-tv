<?php
// admin/dashboard.php - Admin Dashboard
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

// Check admin auth
if (!isset($_SESSION['lydex_admin'])) {
    header('Location: login.php');
    exit;
}

$db = db();

// Statistics
$stats = [
    'total_users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'active_today' => $db->query("SELECT COUNT(DISTINCT user_id) FROM watch_history WHERE DATE(watched_at) = CURDATE()")->fetchColumn(),
    'pending_requests' => $db->query("SELECT COUNT(*) FROM content_requests WHERE status = 'pending'")->fetchColumn(),
    'total_requests' => $db->query("SELECT COUNT(*) FROM content_requests")->fetchColumn(),
    'new_today' => $db->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
    'expired_soon' => $db->query("SELECT COUNT(*) FROM users WHERE exp_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)")->fetchColumn()
];

// Latest requests
$latestRequests = $db->query("
    SELECT r.*, u.xtream_username 
    FROM content_requests r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.created_at DESC 
    LIMIT 10
")->fetchAll();

// Top content
$topContent = $db->query("
    SELECT content_type, content_id, title, COUNT(*) as views 
    FROM watch_history 
    GROUP BY content_type, content_id, title 
    ORDER BY views DESC 
    LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم — <?= SITE_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        .card-hover { transition: all 0.3s; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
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
            <a href="dashboard.php" class="flex items-center px-6 py-3 bg-purple-600 text-white">
                <i class="fas fa-home ml-3"></i> الرئيسية
            </a>
            <a href="requests.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700">
                <i class="fas fa-clipboard-list ml-3"></i> طلبات المحتوى
                <?php if ($stats['pending_requests'] > 0): ?>
                    <span class="mr-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?= $stats['pending_requests'] ?></span>
                <?php endif; ?>
            </a>
            <a href="users.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700">
                <i class="fas fa-users ml-3"></i> المستخدمين
            </a>
            <a href="content.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700">
                <i class="fas fa-film ml-3"></i> إدارة المحتوى
            </a>
            <a href="settings.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700">
                <i class="fas fa-cog ml-3"></i> الإعدادات
            </a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-gray-700 mt-8">
                <i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="mr-64 p-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold">مرحباً، <?= htmlspecialchars($_SESSION['lydex_admin']['name'] ?? $_SESSION['lydex_admin']['username']) ?> 👋</h2>
                <p class="text-gray-400 mt-1"><?= date('Y-m-d l', time()) ?></p>
            </div>
            <div class="flex gap-3">
                <button onclick="syncXtream()" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg flex items-center gap-2 transition">
                    <i class="fas fa-sync-alt"></i> مزامنة Xtream
                </button>
                <button onclick="location.reload()" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg flex items-center gap-2 transition">
                    <i class="fas fa-redo"></i> تحديث
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-purple-600 to-blue-600 rounded-2xl p-6 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-purple-200 text-sm">إجمالي المستخدمين</p>
                        <h3 class="text-4xl font-bold mt-2"><?= number_format($stats['total_users']) ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
                <p class="mt-4 text-sm text-purple-200">
                    <i class="fas fa-arrow-up ml-1"></i> <?= $stats['new_today'] ?> جديد اليوم
                </p>
            </div>

            <div class="bg-gradient-to-br from-green-600 to-teal-600 rounded-2xl p-6 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-green-200 text-sm">نشطين اليوم</p>
                        <h3 class="text-4xl font-bold mt-2"><?= number_format($stats['active_today']) ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="fas fa-signal text-2xl"></i>
                    </div>
                </div>
                <p class="mt-4 text-sm text-green-200">مستخدمين شاهدوا محتوى</p>
            </div>

            <div class="bg-gradient-to-br from-orange-600 to-red-600 rounded-2xl p-6 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-orange-200 text-sm">طلبات معلقة</p>
                        <h3 class="text-4xl font-bold mt-2"><?= number_format($stats['pending_requests']) ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
                <p class="mt-4 text-sm text-orange-200">
                    من <?= $stats['total_requests'] ?> طلب إجمالي
                </p>
            </div>

            <div class="bg-gradient-to-br from-pink-600 to-rose-600 rounded-2xl p-6 card-hover">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-pink-200 text-sm">اشتراكات تنتهي قريباً</p>
                        <h3 class="text-4xl font-bold mt-2"><?= number_format($stats['expired_soon']) ?></h3>
                    </div>
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                </div>
                <p class="mt-4 text-sm text-pink-200">خلال 7 أيام</p>
            </div>
        </div>

        <!-- Latest Requests Table -->
        <div class="glass rounded-2xl p-6 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold"><i class="fas fa-list ml-2"></i> آخر طلبات المحتوى</h3>
                <a href="requests.php" class="text-purple-400 hover:text-purple-300 text-sm">عرض الكل</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="border-b border-gray-700">
                        <tr class="text-gray-400 text-sm">
                            <th class="pb-3 px-4">المستخدم</th>
                            <th class="pb-3 px-4">المحتوى</th>
                            <th class="pb-3 px-4">النوع</th>
                            <th class="pb-3 px-4">التاريخ</th>
                            <th class="pb-3 px-4">الحالة</th>
                            <th class="pb-3 px-4">إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestRequests as $req): ?>
                        <tr class="border-b border-gray-700/50 hover:bg-gray-700/30 transition">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center text-sm">
                                        <?= strtoupper(substr($req['xtream_username'], 0, 1)) ?>
                                    </div>
                                    <?= htmlspecialchars($req['xtream_username']) ?>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <?php if ($req['poster_url']): ?>
                                        <img src="<?= $req['poster_url'] ?>" class="w-10 h-14 object-cover rounded" alt="">
                                    <?php endif; ?>
                                    <div>
                                        <p class="font-medium"><?= htmlspecialchars($req['title']) ?></p>
                                        <p class="text-sm text-gray-400"><?= $req['year'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="<?= $req['content_type'] === 'movie' ? 'bg-blue-600/20 text-blue-400' : 'bg-purple-600/20 text-purple-400' ?> px-3 py-1 rounded-full text-sm">
                                    <?= $req['content_type'] === 'movie' ? '🎬 فيلم' : '📺 مسلسل' ?>
                                </span>
                            </td>
                            <td class="py-4 px-4 text-gray-400 text-sm">
                                <?= date('Y-m-d H:i', strtotime($req['created_at'])) ?>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 rounded-full text-sm <?= 
                                    $req['status'] === 'pending' ? 'bg-yellow-600/20 text-yellow-400' :
                                    ($req['status'] === 'approved' ? 'bg-green-600/20 text-green-400' :
                                    ($req['status'] === 'added' ? 'bg-blue-600/20 text-blue-400' : 'bg-red-600/20 text-red-400'))
                                ?>">
                                    <?= $req['status'] === 'pending' ? '🟡 معلق' : 
                                       ($req['status'] === 'approved' ? '🟢 تمت الموافقة' : 
                                       ($req['status'] === 'added' ? '✅ تمت الإضافة' : '❌ مرفوض')) ?>
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex gap-2">
                                    <button onclick="updateRequest(<?= $req['id'] ?>, 'approved')" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-sm transition" title="موافقة">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="updateRequest(<?= $req['id'] ?>, 'added')" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-sm transition" title="تمت الإضافة">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                    <button onclick="updateRequest(<?= $req['id'] ?>, 'rejected')" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm transition" title="رفض">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Content -->
        <div class="glass rounded-2xl p-6">
            <h3 class="text-xl font-bold mb-6"><i class="fas fa-fire ml-2 text-orange-500"></i> الأكثر مشاهدة</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php foreach (array_slice($topContent, 0, 5) as $content): ?>
                <div class="glass rounded-xl p-4 text-center card-hover">
                    <div class="text-3xl font-bold text-purple-400 mb-2"><?= $content['views'] ?></div>
                    <p class="text-sm text-gray-300 truncate"><?= htmlspecialchars($content['title']) ?></p>
                    <span class="text-xs text-gray-500 mt-1 block"><?= $content['content_type'] === 'movie' ? 'فيلم' : 'مسلسل' ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
    async function updateRequest(id, status) {
        if (!confirm('هل أنت متأكد من تغيير الحالة إلى: ' + status + '؟')) return;

        const note = prompt('ملاحظة للعميل (اختياري):');

        try {
            const res = await fetch('api/update-request.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id, status, note})
            });

            const data = await res.json();

            if (data.success) {
                alert('تم التحديث بنجاح!' + (data.notification_sent ? ' وتم إشعار العميل.' : ''));
                location.reload();
            } else {
                alert('خطأ: ' + data.error);
            }
        } catch (error) {
            alert('خطأ في الاتصال');
        }
    }

    async function syncXtream() {
        const btn = event.target.closest('button');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري المزامنة...';

        try {
            const res = await fetch('api/sync-xtream.php');
            const data = await res.json();
            alert(data.message || 'تمت المزامنة!');
        } catch (error) {
            alert('خطأ في المزامنة');
        } finally {
            btn.innerHTML = '<i class="fas fa-sync-alt"></i> مزامنة Xtream';
        }
    }
    </script>
</body>
</html>