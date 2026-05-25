<?php
// pages/profile.php - User Profile Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}

$db = db();
$userId = $_SESSION['lydex_user']['id'];

// Get user info
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$userInfo = $stmt->fetch();

// Get watch history
$stmt = $db->prepare("SELECT * FROM watch_history WHERE user_id = ? ORDER BY watched_at DESC LIMIT 20");
$stmt->execute([$userId]);
$watchHistory = $stmt->fetchAll();

// Get favorites
$stmt = $db->prepare("SELECT * FROM favorites WHERE user_id = ? ORDER BY added_at DESC");
$stmt->execute([$userId]);
$favorites = $stmt->fetchAll();

// Get requests
$stmt = $db->prepare("SELECT * FROM content_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$requests = $stmt->fetchAll();

// Get notifications
$stmt = $db->prepare("SELECT * FROM user_notifications WHERE user_id = ? AND is_read = FALSE ORDER BY created_at DESC");
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();

$activeTab = $_GET['tab'] ?? 'overview';
?>

<section class="max-w-7xl mx-auto px-4 py-8">
    <!-- Profile Header -->
    <div class="glass rounded-3xl p-8 mb-8">
        <div class="flex flex-col md:flex-row items-center gap-6">
            <div class="w-24 h-24 bg-gradient-to-br from-purple-600 to-pink-600 rounded-3xl flex items-center justify-center text-4xl font-bold">
                <?= strtoupper(substr($userInfo['xtream_username'], 0, 1)) ?>
            </div>
            <div class="flex-1 text-center md:text-right">
                <h1 class="text-3xl font-bold"><?= htmlspecialchars($userInfo['display_name'] ?? $userInfo['xtream_username']) ?></h1>
                <p class="text-gray-400"><?= htmlspecialchars($userInfo['xtream_username']) ?></p>
                <div class="flex items-center gap-3 mt-3 justify-center md:justify-start flex-wrap">
                    <span class="bg-green-600/20 text-green-400 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-check-circle ml-1"></i> <?= $userInfo['subscription_status'] === 'active' ? 'اشتراك نشط' : 'غير نشط' ?>
                    </span>
                    <span class="bg-purple-600/20 text-purple-400 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-calendar ml-1"></i> ينتهي: <?= $userInfo['exp_date'] ? date('Y-m-d', strtotime($userInfo['exp_date'])) : 'غير محدود' ?>
                    </span>
                    <span class="bg-blue-600/20 text-blue-400 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-tv ml-1"></i> <?= $userInfo['max_connections'] ?> شاشة
                    </span>
                </div>
            </div>
            <div class="flex gap-3">
                <div class="text-center glass rounded-2xl p-4">
                    <div class="text-2xl font-bold text-purple-400"><?= count($watchHistory) ?></div>
                    <div class="text-xs text-gray-400">مشاهدة</div>
                </div>
                <div class="text-center glass rounded-2xl p-4">
                    <div class="text-2xl font-bold text-pink-400"><?= count($favorites) ?></div>
                    <div class="text-xs text-gray-400">مفضل</div>
                </div>
                <div class="text-center glass rounded-2xl p-4">
                    <div class="text-2xl font-bold text-yellow-400"><?= count($requests) ?></div>
                    <div class="text-xs text-gray-400">طلبات</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 mb-8 overflow-x-auto scrollbar-hide">
        <a href="?tab=overview" class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap <?= $activeTab === 'overview' ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10' ?>">
            <i class="fas fa-chart-pie ml-2"></i> نظرة عامة
        </a>
        <a href="?tab=history" class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap <?= $activeTab === 'history' ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10' ?>">
            <i class="fas fa-history ml-2"></i> سجل المشاهدة
        </a>
        <a href="?tab=favorites" class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap <?= $activeTab === 'favorites' ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10' ?>">
            <i class="fas fa-heart ml-2"></i> المفضلة
        </a>
        <a href="?tab=requests" class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap <?= $activeTab === 'requests' ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10' ?>">
            <i class="fas fa-clipboard-list ml-2"></i> طلباتي
        </a>
        <a href="?tab=notifications" class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap <?= $activeTab === 'notifications' ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10' ?>">
            <i class="fas fa-bell ml-2"></i> الإشعارات
            <?php if (count($notifications) > 0): ?>
                <span class="mr-2 bg-red-500 text-xs px-2 py-0.5 rounded-full"><?= count($notifications) ?></span>
            <?php endif; ?>
        </a>
    </div>

    <!-- Tab Content -->
    <div class="glass rounded-3xl p-8">
        <?php if ($activeTab === 'overview'): ?>
            <!-- Overview -->
            <h2 class="text-2xl font-bold mb-6">📊 نظرة عامة</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="glass rounded-2xl p-6">
                    <h3 class="font-bold mb-4">🕐 آخر المشاهدات</h3>
                    <?php if (count($watchHistory) > 0): ?>
                        <div class="space-y-3">
                            <?php foreach (array_slice($watchHistory, 0, 5) as $item): ?>
                                <div class="flex items-center gap-3">
                                    <img src="<?= $item['poster_url'] ?? '/assets/images/no-poster.png' ?>" class="w-12 h-16 object-cover rounded-lg" alt="">
                                    <div class="flex-1">
                                        <p class="font-medium text-sm"><?= htmlspecialchars($item['title']) ?></p>
                                        <p class="text-xs text-gray-400"><?= date('Y-m-d H:i', strtotime($item['watched_at'])) ?></p>
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        <?= floor($item['progress_seconds'] / 60) ?>د
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">لا توجد مشاهدات حتى الآن</p>
                    <?php endif; ?>
                </div>

                <div class="glass rounded-2xl p-6">
                    <h3 class="font-bold mb-4">📋 آخر الطلبات</h3>
                    <?php if (count($requests) > 0): ?>
                        <div class="space-y-3">
                            <?php foreach (array_slice($requests, 0, 5) as $req): ?>
                                <div class="flex items-center gap-3">
                                    <img src="<?= $req['poster_url'] ?? '/assets/images/no-poster.png' ?>" class="w-12 h-16 object-cover rounded-lg" alt="">
                                    <div class="flex-1">
                                        <p class="font-medium text-sm"><?= htmlspecialchars($req['title']) ?></p>
                                        <span class="text-xs px-2 py-0.5 rounded <?= 
                                            $req['status'] === 'pending' ? 'bg-yellow-600/20 text-yellow-400' :
                                            ($req['status'] === 'approved' ? 'bg-green-600/20 text-green-400' :
                                            ($req['status'] === 'added' ? 'bg-blue-600/20 text-blue-400' : 'bg-red-600/20 text-red-400'))
                                        ?>">
                                            <?= $req['status'] === 'pending' ? '⏳ معلق' : 
                                               ($req['status'] === 'approved' ? '✅ موافق' : 
                                               ($req['status'] === 'added' ? '🎉 مضاف' : '❌ مرفوض')) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">لا توجد طلبات سابقة</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="glass rounded-2xl p-4 text-center">
                    <i class="fas fa-clock text-2xl text-purple-400 mb-2"></i>
                    <div class="text-xl font-bold">
                        <?= array_sum(array_column($watchHistory, 'progress_seconds')) > 0 ? 
                           floor(array_sum(array_column($watchHistory, 'progress_seconds')) / 3600) . ' ساعة' : '0' ?>
                    </div>
                    <div class="text-xs text-gray-400">وقت المشاهدة</div>
                </div>
                <div class="glass rounded-2xl p-4 text-center">
                    <i class="fas fa-film text-2xl text-pink-400 mb-2"></i>
                    <div class="text-xl font-bold"><?= count(array_filter($watchHistory, fn($h) => $h['content_type'] === 'movie')) ?></div>
                    <div class="text-xs text-gray-400">أفلام مشاهدة</div>
                </div>
                <div class="glass rounded-2xl p-4 text-center">
                    <i class="fas fa-tv text-2xl text-blue-400 mb-2"></i>
                    <div class="text-xl font-bold"><?= count(array_filter($watchHistory, fn($h) => $h['content_type'] === 'series')) ?></div>
                    <div class="text-xs text-gray-400">مسلسلات</div>
                </div>
                <div class="glass rounded-2xl p-4 text-center">
                    <i class="fas fa-check-double text-2xl text-green-400 mb-2"></i>
                    <div class="text-xl font-bold"><?= count(array_filter($watchHistory, fn($h) => $h['is_completed'])) ?></div>
                    <div class="text-xs text-gray-400">مكتملة</div>
                </div>
            </div>

        <?php elseif ($activeTab === 'history'): ?>
            <!-- Watch History -->
            <h2 class="text-2xl font-bold mb-6">🕐 سجل المشاهدة</h2>
            <?php if (count($watchHistory) > 0): ?>
                <div class="space-y-4">
                    <?php foreach ($watchHistory as $item): ?>
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 transition">
                            <img src="<?= $item['poster_url'] ?? '/assets/images/no-poster.png' ?>" class="w-16 h-24 object-cover rounded-xl" alt="">
                            <div class="flex-1">
                                <h3 class="font-bold"><?= htmlspecialchars($item['title']) ?></h3>
                                <div class="flex items-center gap-3 text-sm text-gray-400 mt-1">
                                    <span class="text-xs px-2 py-0.5 rounded <?= $item['content_type'] === 'movie' ? 'bg-blue-600/20 text-blue-400' : 'bg-purple-600/20 text-purple-400' ?>">
                                        <?= $item['content_type'] === 'movie' ? 'فيلم' : 'مسلسل' ?>
                                    </span>
                                    <span><?= date('Y-m-d', strtotime($item['watched_at'])) ?></span>
                                </div>
                                <!-- Progress Bar -->
                                <div class="mt-3">
                                    <div class="w-full bg-gray-700 rounded-full h-2">
                                        <div class="bg-purple-600 h-2 rounded-full transition" style="width: <?= $item['total_duration'] > 0 ? ($item['progress_seconds'] / $item['total_duration'] * 100) : 0 ?>%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-400 mt-1">
                                        <span><?= floor($item['progress_seconds'] / 60) ?> دقيقة</span>
                                        <span><?= $item['is_completed'] ? '✅ مكتمل' : '⏳ مستمر' ?></span>
                                    </div>
                                </div>
                            </div>
                            <a href="/pages/player.php?type=<?= $item['content_type'] ?>&id=<?= $item['content_id'] ?>" class="glass px-4 py-2 rounded-xl hover:bg-purple-600 transition">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <i class="fas fa-film text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-500 text-xl">لا توجد مشاهدات حتى الآن</p>
                    <a href="/pages/movies.php" class="inline-block mt-4 bg-purple-600 px-6 py-3 rounded-xl hover:bg-purple-700 transition">تصفح الأفلام</a>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'favorites'): ?>
            <!-- Favorites -->
            <h2 class="text-2xl font-bold mb-6">❤️ المفضلة</h2>
            <?php if (count($favorites) > 0): ?>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php foreach ($favorites as $fav): ?>
                        <div class="glass rounded-2xl p-4 text-center">
                            <div class="w-full aspect-[2/3] bg-gray-700 rounded-xl mb-3 flex items-center justify-center">
                                <i class="fas fa-film text-4xl text-gray-600"></i>
                            </div>
                            <p class="font-bold text-sm"><?= $fav['content_type'] === 'movie' ? 'فيلم #' : 'مسلسل #' ?><?= $fav['content_id'] ?></p>
                            <button onclick="removeFavorite(<?= $fav['id'] ?>)" class="mt-3 text-red-400 text-sm hover:text-red-300">
                                <i class="fas fa-trash ml-1"></i> إزالة
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <i class="fas fa-heart text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-500 text-xl">لا توجد مفضلات</p>
                    <p class="text-gray-400 mt-2">أضف أفلام ومسلسلات للمفضلة أثناء المشاهدة</p>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'requests'): ?>
            <!-- Requests -->
            <h2 class="text-2xl font-bold mb-6">📋 طلباتي</h2>
            <?php if (count($requests) > 0): ?>
                <div class="space-y-4">
                    <?php foreach ($requests as $req): ?>
                        <div class="glass rounded-2xl p-4 flex gap-4 items-start">
                            <img src="<?= $req['poster_url'] ?? '/assets/images/no-poster.png' ?>" class="w-20 h-28 object-cover rounded-xl flex-shrink-0" alt="">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="font-bold"><?= htmlspecialchars($req['title']) ?></h3>
                                    <span class="text-xs px-2 py-0.5 rounded <?= $req['content_type'] === 'movie' ? 'bg-blue-600/20 text-blue-400' : 'bg-purple-600/20 text-purple-400' ?>">
                                        <?= $req['content_type'] === 'movie' ? 'فيلم' : 'مسلسل' ?>
                                    </span>
                                </div>
                                <p class="text-sm text-gray-400 mb-2"><?= htmlspecialchars($req['original_title']) ?></p>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium <?= 
                                    $req['status'] === 'pending' ? 'bg-yellow-600/20 text-yellow-400' :
                                    ($req['status'] === 'approved' ? 'bg-green-600/20 text-green-400' :
                                    ($req['status'] === 'added' ? 'bg-blue-600/20 text-blue-400' : 'bg-red-600/20 text-red-400'))
                                ?>">
                                    <?= $req['status'] === 'pending' ? '⏳ معلق - بانتظار المراجعة' : 
                                       ($req['status'] === 'approved' ? '✅ تمت الموافقة - جاري الإضافة' : 
                                       ($req['status'] === 'added' ? '🎉 تمت الإضافة للمكتبة!' : '❌ مرفوض')) ?>
                                </span>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-calendar ml-1"></i> <?= date('Y-m-d H:i', strtotime($req['created_at'])) ?>
                                </p>
                                <?php if ($req['admin_note']): ?>
                                    <div class="mt-3 p-3 bg-white/5 rounded-xl">
                                        <p class="text-sm text-gray-300"><i class="fas fa-comment ml-1 text-purple-400"></i> <?= htmlspecialchars($req['admin_note']) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <i class="fas fa-clipboard-list text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-500 text-xl">لا توجد طلبات</p>
                    <a href="/pages/request.php" class="inline-block mt-4 bg-purple-600 px-6 py-3 rounded-xl hover:bg-purple-700 transition">اطلب محتوى جديد</a>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'notifications'): ?>
            <!-- Notifications -->
            <h2 class="text-2xl font-bold mb-6">🔔 الإشعارات</h2>
            <?php if (count($notifications) > 0): ?>
                <div class="space-y-4">
                    <?php foreach ($notifications as $notif): ?>
                        <div class="glass rounded-2xl p-4 flex gap-4 items-start <?= $notif['is_read'] ? 'opacity-60' : 'border-l-4 border-purple-600' ?>">
                            <div class="w-12 h-12 bg-purple-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bell text-purple-400"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold"><?= htmlspecialchars($notif['title']) ?></h3>
                                <p class="text-sm text-gray-400 mt-1"><?= htmlspecialchars($notif['message']) ?></p>
                                <p class="text-xs text-gray-500 mt-2"><?= date('Y-m-d H:i', strtotime($notif['created_at'])) ?></p>
                            </div>
                            <?php if (!$notif['is_read']): ?>
                                <button onclick="markRead(<?= $notif['id'] ?>)" class="text-purple-400 hover:text-purple-300 text-sm">
                                    <i class="fas fa-check"></i> تحديد كمقروء
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <i class="fas fa-bell-slash text-6xl text-gray-600 mb-4"></i>
                    <p class="text-gray-500 text-xl">لا توجد إشعارات جديدة</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<script>
async function removeFavorite(id) {
    if (!confirm('هل أنت متأكد من إزالة هذا من المفضلة؟')) return;
    // TODO: Implement remove favorite API
    location.reload();
}

async function markRead(id) {
    // TODO: Implement mark as read API
    location.reload();
}
</script>

<?php require_once '../includes/footer.php'; ?>