<?php
// index.php - Home Page
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-[70vh] overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-t from-[#1a1a2e] via-transparent to-transparent z-10"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=1920')] bg-cover bg-center"></div>
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-20 h-full flex items-center max-w-7xl mx-auto px-4">
        <div class="max-w-2xl">
            <span class="inline-block bg-purple-600/80 px-4 py-1 rounded-full text-sm mb-4">🎬 منصة ترفيهية متكاملة</span>
            <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
                عالم من<br>
                <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">الترفيه</span>
                بين يديك
            </h1>
            <p class="text-xl text-gray-300 mb-8">آلاف الأفلام والمسلسلات والقنوات المباشرة بجودة حتى 4K على جميع أجهزتك</p>
            <div class="flex gap-4">
                <?php if (!$isLoggedIn): ?>
                    <a href="/pages/login.php" class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-4 rounded-2xl font-bold text-lg hover:opacity-90 transition flex items-center gap-2">
                        <i class="fas fa-play"></i> ابدأ المشاهدة
                    </a>
                <?php else: ?>
                    <a href="/pages/movies.php" class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-4 rounded-2xl font-bold text-lg hover:opacity-90 transition flex items-center gap-2">
                        <i class="fas fa-play"></i> تصفح المحتوى
                    </a>
                <?php endif; ?>
                <a href="/pages/request.php" class="glass px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white/10 transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> طلب محتوى
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Latest Movies Section -->
<section class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold">🎬 آخر الأفلام المضافة</h2>
        <a href="/pages/movies.php" class="text-purple-400 hover:text-purple-300 flex items-center gap-2">
            عرض الكل <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div id="latest-movies" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <!-- Loading Skeleton -->
        <?php for($i=0; $i<5; $i++): ?>
        <div class="rounded-2xl overflow-hidden">
            <div class="poster-img loading-skeleton rounded-2xl"></div>
            <div class="mt-3 h-4 loading-skeleton rounded w-3/4"></div>
            <div class="mt-2 h-3 loading-skeleton rounded w-1/2"></div>
        </div>
        <?php endfor; ?>
    </div>
</section>

<!-- Latest Series Section -->
<section class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold">📺 آخر المسلسلات المضافة</h2>
        <a href="/pages/series.php" class="text-purple-400 hover:text-purple-300 flex items-center gap-2">
            عرض الكل <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <div id="latest-series" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <!-- Loading Skeleton -->
        <?php for($i=0; $i<5; $i++): ?>
        <div class="rounded-2xl overflow-hidden">
            <div class="poster-img loading-skeleton rounded-2xl"></div>
            <div class="mt-3 h-4 loading-skeleton rounded w-3/4"></div>
            <div class="mt-2 h-3 loading-skeleton rounded w-1/2"></div>
        </div>
        <?php endfor; ?>
    </div>
</section>

<!-- Features Section -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="glass rounded-3xl p-8 text-center card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-tv text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">بث مباشر</h3>
            <p class="text-gray-400">مئات القنوات المباشرة من جميع أنحاء العالم بجودة عالية</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-pink-600 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-film text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">مكتبة ضخمة</h3>
            <p class="text-gray-400">آلاف الأفلام والمسلسلات يتم تحديثها يومياً</p>
        </div>
        <div class="glass rounded-3xl p-8 text-center card-hover">
            <div class="w-16 h-16 bg-gradient-to-br from-green-600 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-search text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold mb-2">طلب محتوى</h3>
            <p class="text-gray-400">اطلب أي فيلم أو مسلسل ونحن نضيفه لك في أسرع وقت</p>
        </div>
    </div>
</section>

<script>
// Load latest content
async function loadLatestContent() {
    try {
        // Load movies
        const moviesRes = await fetch('/api/content.php?action=movies&limit=10');
        const moviesData = await moviesRes.json();

        if (moviesData.success) {
            const moviesContainer = document.getElementById('latest-movies');
            moviesContainer.innerHTML = moviesData.movies.slice(0, 5).map(movie => `
                <a href="/pages/player.php?type=movie&id=${movie.id}" class="group">
                    <div class="relative rounded-2xl overflow-hidden card-hover">
                        <img src="${movie.poster || '/assets/images/no-poster.png'}" 
                             alt="${movie.title}" 
                             class="poster-img w-full"
                             onerror="this.src='/assets/images/no-poster.png'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        <div class="quality-badge bg-${movie.quality === '4K' ? 'red' : movie.quality === 'FHD' ? 'blue' : 'green'}-600 text-white text-xs px-2 py-1 rounded-lg font-bold">
                            ${movie.quality}
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition">
                            <button class="w-full bg-purple-600 hover:bg-purple-700 py-2 rounded-xl text-sm font-bold">
                                <i class="fas fa-play ml-1"></i> مشاهدة
                            </button>
                        </div>
                    </div>
                    <h3 class="mt-3 font-bold text-sm truncate">${movie.title}</h3>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                        <span><i class="fas fa-star text-yellow-500 ml-1"></i>${movie.rating}</span>
                        <span>${movie.year || ''}</span>
                    </div>
                </a>
            `).join('');
        }

        // Load series
        const seriesRes = await fetch('/api/content.php?action=series&limit=10');
        const seriesData = await seriesRes.json();

        if (seriesData.success) {
            const seriesContainer = document.getElementById('latest-series');
            seriesContainer.innerHTML = seriesData.series.slice(0, 5).map(series => `
                <a href="/pages/player.php?type=series&id=${series.id}" class="group">
                    <div class="relative rounded-2xl overflow-hidden card-hover">
                        <img src="${series.poster || '/assets/images/no-poster.png'}" 
                             alt="${series.title}" 
                             class="poster-img w-full"
                             onerror="this.src='/assets/images/no-poster.png'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition">
                            <button class="w-full bg-purple-600 hover:bg-purple-700 py-2 rounded-xl text-sm font-bold">
                                <i class="fas fa-play ml-1"></i> مشاهدة
                            </button>
                        </div>
                    </div>
                    <h3 class="mt-3 font-bold text-sm truncate">${series.title}</h3>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
                        <span><i class="fas fa-star text-yellow-500 ml-1"></i>${series.rating}</span>
                        <span>${series.year || ''}</span>
                        <span class="bg-purple-600/30 px-2 py-0.5 rounded">${series.episode_count} حلقة</span>
                    </div>
                </a>
            `).join('');
        }
    } catch (error) {
        console.error('Error loading content:', error);
    }
}

// Load content when page loads
document.addEventListener('DOMContentLoaded', loadLatestContent);
</script>

<?php require_once 'includes/footer.php'; ?>