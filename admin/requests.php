<?php
// admin/requests.php - Requests Management
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

if (!isset($_SESSION['lydex_admin'])) {
    header('Location: login.php');
    exit;
}

$db = db();

// Get filter
$statusFilter = $_GET['status'] ?? 'all';
$typeFilter = $_GET['type'] ?? 'all';

// Build query
$query = "SELECT r.*, u.xtream_username, u.email FROM content_requests r JOIN users u ON r.user_id = u.id WHERE 1=1";
$params = [];

if ($statusFilter !== 'all') {
    $query .= " AND r.status = ?";
    $params[] = $statusFilter;
}
if ($typeFilter !== 'all') {
    $query .= " AND r.content_type = ?";
    $params[] = $typeFilter;
}

$query .= " ORDER BY r.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll();

// Count by status
$counts = [
    'all' => $db->query("SELECT COUNT(*) FROM content_requests")->fetchColumn(),
    'pending' => $db->query("SELECT COUNT(*) FROM content_requests WHERE status = 'pending'")->fetchColumn(),
    'approved' => $db->query("SELECT COUNT(*) FROM content_requests WHERE status = 'approved'")->fetchColumn(),
    'added' => $db->query("SELECT COUNT(*) FROM content_requests WHERE status = 'added'")->fetchColumn(),
    'rejected' => $db->query("SELECT COUNT(*) FROM content_requests WHERE status = 'rejected'")->fetchColumn()
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات المحتوى — <?= SITE_NAME ?></title>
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
            <a href="requests.php" class="flex items-center px-6 py-3 bg-purple-600 text-white"><i class="fas fa-clipboard-list ml-3"></i> طلبات المحتوى</a>
            <a href="users.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-users ml-3"></i> المستخدمين</a>
            <a href="content.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-film ml-3"></i> إدارة المحتوى</a>
            <a href="settings.php" class="flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700"><i class="fas fa-cog ml-3"></i> الإعدادات</a>
            <a href="logout.php" class="flex items-center px-6 py-3 text-red-400 hover:bg-gray-700 mt-8"><i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="mr-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold">📋 طلبات المحتوى</h2>
        </div>

        <!-- Filters -->
        <div class="glass rounded-2xl p-6 mb-8">
            <div class="flex flex-wrap gap-4 items-center">
                <div class="flex gap-2">
                    <a href="?status=all&type=<?= $typeFilter ?>" class="px-4 py-2 rounded-xl <?= $statusFilter === 'all' ? 'bg-purple-600' : 'glass hover:bg-white/10' ?> transition">
                        الكل (<?= $counts['all'] ?>)
                    </a>
                    <a href="?status=pending&type=<?= $typeFilter ?>" class="px-4 py-2 rounded-xl <?= $statusFilter === 'pending' ? 'bg-yellow-600' : 'glass hover:bg-white/10' ?> transition">
                        معلق (<?= $counts['pending'] ?>)
                    </a>
                    <a href="?status=approved&type=<?= $typeFilter ?>" class="px-4 py-2 rounded-xl <?= $statusFilter === 'approved' ? 'bg-green-600' : 'glass hover:bg-white/10' ?> transition">
                        موافق (<?= $counts['approved'] ?>)
                    </a>
                    <a href="?status=added&type=<?= $typeFilter ?>" class="px-4 py-2 rounded-xl <?= $statusFilter === 'added' ? 'bg-blue-600' : 'glass hover:bg-white/10' ?> transition">
                        مضاف (<?= $counts['added'] ?>)
                    </a>
                    <a href="?status=rejected&type=<?= $typeFilter ?>" class="px-4 py-2 rounded-xl <?= $statusFilter === 'rejected' ? 'bg-red-600' : 'glass hover:bg-white/10' ?> transition">
                        مرفوض (<?= $counts['rejected'] ?>)
                    </a>
                </div>
                <div class="flex gap-2 mr-auto">
                    <a href="?status=<?= $statusFilter ?>&type=all" class="px-4 py-2 rounded-xl <?= $typeFilter === 'all' ? 'bg-purple-600' : 'glass hover:bg-white/10' ?> transition">الكل</a>
                    <a href="?status=<?= $statusFilter ?>&type=movie" class="px-4 py-2 rounded-xl <?= $typeFilter === 'movie' ? 'bg-blue-600' : 'glass hover:bg-white/10' ?> transition">أفلام</a>
                    <a href="?status=<?= $statusFilter ?>&type=series" class="px-4 py-2 rounded-xl <?= $typeFilter === 'series' ? 'bg-purple-600' : 'glass hover:bg-white/10' ?> transition">مسلسلات</a>
                </div>
            </div>
        </div>

        <!-- Requests Grid -->
        <div class="grid grid-cols-1 gap-4">
            <?php foreach ($requests as $req): ?>
            <div class="glass rounded-2xl p-6 flex flex-col md:flex-row gap-6 items-start">
                <img src="<?= $req['poster_url'] ?? '/assets/images/no-poster.png' ?>" 
                     alt="<?= $req['title'] ?>" 
                     class="w-24 h-36 object-cover rounded-xl flex-shrink-0"
                     onerror="this.src='/assets/images/no-poster.png'">

                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-3 mb-2">
                        <h3 class="text-xl font-bold"><?= htmlspecialchars($req['title']) ?></h3>
                        <span class="text-xs px-2 py-0.5 rounded <?= $req['content_type'] === 'movie' ? 'bg-blue-600/20 text-blue-400' : 'bg-purple-600/20 text-purple-400' ?>">
                            <?= $req['content_type'] === 'movie' ? '🎬 فيلم' : '📺 مسلسل' ?>
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded <?= 
                            $req['status'] === 'pending' ? 'bg-yellow-600/20 text-yellow-400' :
                            ($req['status'] === 'approved' ? 'bg-green-600/20 text-green-400' :
                            ($req['status'] === 'added' ? 'bg-blue-600/20 text-blue-400' : 'bg-red-600/20 text-red-400'))
                        ?>">
                            <?= $req['status'] === 'pending' ? '⏳ معلق' : 
                               ($req['status'] === 'approved' ? '✅ تمت الموافقة' : 
                               ($req['status'] === 'added' ? '🎉 تمت الإضافة' : '❌ مرفوض')) ?>
                        </span>
                    </div>

                    <p class="text-gray-400 text-sm mb-1"><?= htmlspecialchars($req['original_title']) ?></p>
                    <p class="text-gray-500 text-sm mb-3"><?= $req['year'] ?> | TMDB ID: <?= $req['tmdb_id'] ?></p>
                    <p class="text-gray-300 text-sm mb-4 line-clamp-2"><?= htmlspecialchars($req['overview'] ?? '') ?></p>

                    <div class="flex items-center gap-4 text-sm text-gray-400 mb-4">
                        <span><i class="fas fa-user ml-1"></i> <?= htmlspecialchars($req['xtream_username']) ?></span>
                        <span><i class="fas fa-calendar ml-1"></i> <?= date('Y-m-d H:i', strtotime($req['created_at'])) ?></span>
                        <?php if ($req['email']): ?>
                            <span><i class="fas fa-envelope ml-1"></i> <?= $req['email'] ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($req['admin_note']): ?>
                        <div class="bg-white/5 rounded-xl p-3 mb-4">
                            <p class="text-sm text-gray-300"><i class="fas fa-comment ml-1 text-purple-400"></i> <?= htmlspecialchars($req['admin_note']) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="flex gap-2">
                        <button onclick="updateRequest(<?= $req['id'] ?>, 'approved')" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-xl text-sm transition">
                            <i class="fas fa-check ml-1"></i> موافقة
                        </button>
                        <button onclick="updateRequest(<?= $req['id'] ?>, 'added')" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl text-sm transition">
                            <i class="fas fa-plus ml-1"></i> تمت الإضافة
                        </button>
                        <button onclick="updateRequest(<?= $req['id'] ?>, 'rejected')" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-xl text-sm transition">
                            <i class="fas fa-times ml-1"></i> رفض
                        </button>
                        <a href="https://www.themoviedb.org/<?= $req['content_type'] === 'movie' ? 'movie' : 'tv' ?>/<?= $req['tmdb_id'] ?>" target="_blank" class="glass hover:bg-white/10 px-4 py-2 rounded-xl text-sm transition">
                            <i class="fas fa-external-link-alt ml-1"></i> TMDB
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($requests) === 0): ?>
            <div class="text-center py-16">
                <i class="fas fa-inbox text-6xl text-gray-600 mb-4"></i>
                <p class="text-gray-500 text-xl">لا توجد طلبات</p>
            </div>
            <?php endif; ?>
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
                alert('تم التحديث بنجاح!' + (data.notification_sent ? ' وتم إشعار العميل بالبريد.' : ''));
                location.reload();
            } else {
                alert('خطأ: ' + data.error);
            }
        } catch (error) {
            alert('خطأ في الاتصال');
        }
    }
    </script>
</body>
</html>