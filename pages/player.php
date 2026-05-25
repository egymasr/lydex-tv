<?php
// pages/player.php - Video Player Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}

$contentType = $_GET['type'] ?? 'movie';
$contentId = (int)($_GET['id'] ?? 0);

if (!$contentId) {
    header('Location: /');
    exit;
}
?>

<section class="max-w-7xl mx-auto px-4 py-4">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-400 mb-4">
        <a href="/" class="hover:text-white transition">الرئيسية</a>
        <i class="fas fa-chevron-left text-xs"></i>
        <a href="/pages/<?= $contentType === 'live' ? 'live' : ($contentType === 'series' ? 'series' : 'movies') ?>.php" class="hover:text-white transition">
            <?= $contentType === 'live' ? 'بث مباشر' : ($contentType === 'series' ? 'مسلسلات' : 'أفلام') ?>
        </a>
        <i class="fas fa-chevron-left text-xs"></i>
        <span class="text-white">مشغل</span>
    </div>

    <!-- Player Container -->
    <div class="glass rounded-3xl overflow-hidden mb-8">
        <div class="relative aspect-video bg-black">
            <video id="videoPlayer" 
                   class="w-full h-full" 
                   controls 
                   autoplay
                   playsinline>
                <source src="" type="application/x-mpegURL">
                المتصفح لا يدعم تشغيل الفيديو
            </video>

            <!-- Loading Overlay -->
            <div id="playerLoading" class="absolute inset-0 flex items-center justify-center bg-black/80">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-4xl text-purple-500 mb-4"></i>
                    <p class="text-gray-400">جاري تحميل المحتوى...</p>
                </div>
            </div>
        </div>

        <!-- Player Controls Bar -->
        <div class="p-4 flex items-center justify-between border-t border-white/10">
            <div class="flex items-center gap-4">
                <button onclick="toggleFullscreen()" class="glass px-4 py-2 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-expand"></i> ملء الشاشة
                </button>
                <button onclick="togglePip()" class="glass px-4 py-2 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-images"></i> Picture in Picture
                </button>
            </div>
            <div class="flex items-center gap-4">
                <button onclick="toggleFavorite()" id="favBtn" class="glass px-4 py-2 rounded-xl hover:bg-white/10 transition">
                    <i class="far fa-heart"></i> مفضل
                </button>
                <button onclick="shareContent()" class="glass px-4 py-2 rounded-xl hover:bg-white/10 transition">
                    <i class="fas fa-share-alt"></i> مشاركة
                </button>
            </div>
        </div>
    </div>

    <!-- Content Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Info -->
        <div class="lg:col-span-2">
            <div id="contentInfo" class="glass rounded-3xl p-6">
                <div class="flex items-start gap-6">
                    <img id="contentPoster" src="/assets/images/no-poster.png" 
                         alt="" 
                         class="w-32 h-48 object-cover rounded-2xl flex-shrink-0 hidden md:block">
                    <div class="flex-1">
                        <h1 id="contentTitle" class="text-3xl font-bold mb-2">جاري التحميل...</h1>
                        <div class="flex items-center gap-3 mb-4 flex-wrap">
                            <span id="contentRating" class="bg-yellow-600/20 text-yellow-400 px-3 py-1 rounded-full text-sm">
                                <i class="fas fa-star ml-1"></i> --
                            </span>
                            <span id="contentYear" class="text-gray-400">----</span>
                            <span id="contentQuality" class="bg-purple-600/20 text-purple-400 px-3 py-1 rounded-full text-sm">HD</span>
                            <span id="contentDuration" class="text-gray-400">-- دقيقة</span>
                        </div>
                        <p id="contentPlot" class="text-gray-300 leading-relaxed mb-4">جاري تحميل التفاصيل...</p>

                        <div id="contentGenres" class="flex gap-2 flex-wrap mb-4">
                            <!-- Genres loaded dynamically -->
                        </div>

                        <div id="contentCast" class="flex gap-3 overflow-x-auto scrollbar-hide pb-2">
                            <!-- Cast loaded dynamically -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Episodes List (for series) -->
            <div id="episodesSection" class="glass rounded-3xl p-6 mt-6 hidden">
                <h2 class="text-xl font-bold mb-4">📺 الحلقات</h2>
                <div id="seasonsTabs" class="flex gap-2 mb-4 overflow-x-auto scrollbar-hide">
                    <!-- Seasons tabs -->
                </div>
                <div id="episodesList" class="space-y-3 max-h-[400px] overflow-y-auto scrollbar-hide">
                    <!-- Episodes -->
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="glass rounded-3xl p-6 mb-6">
                <h3 class="font-bold mb-4">🎬 محتوى مشابه</h3>
                <div id="similarContent" class="space-y-4">
                    <!-- Similar content loaded dynamically -->
                </div>
            </div>

            <div class="glass rounded-3xl p-6">
                <h3 class="font-bold mb-4">📊 إحصائيات</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">الجودة</span>
                        <span id="statQuality" class="font-bold">--</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">التصنيف</span>
                        <span id="statCategory" class="font-bold">--</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">تاريخ الإضافة</span>
                        <span id="statAdded" class="font-bold">--</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HLS.js for better streaming support -->
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>

<script>
const contentType = '<?= $contentType ?>';
const contentId = <?= $contentId ?>;
let player;
let currentStreamUrl = '';
let episodes = [];
let currentEpisode = 0;

async function initPlayer() {
    const video = document.getElementById('videoPlayer');
    const loading = document.getElementById('playerLoading');

    try {
        if (contentType === 'movie') {
            await loadMovie();
        } else if (contentType === 'series') {
            await loadSeries();
        } else if (contentType === 'live') {
            await loadLive();
        }
    } catch (error) {
        console.error('Player init error:', error);
        loading.innerHTML = `
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <p class="text-red-400">خطأ في تحميل المحتوى</p>
                <button onclick="location.reload()" class="mt-4 bg-purple-600 px-4 py-2 rounded-xl">إعادة المحاولة</button>
            </div>
        `;
    }
}

async function loadMovie() {
    // Get movie details from Xtream
    const res = await fetch(`/api/content.php?action=movies&limit=100`);
    const data = await res.json();

    if (data.success) {
        const movie = data.movies.find(m => m.id === contentId);
        if (movie) {
            setupPlayer(movie.stream_url, movie.title);
            updateInfo(movie);
        }
    }
}

async function loadSeries() {
    const res = await fetch(`/api/content.php?action=series_details&id=${contentId}`);
    const data = await res.json();

    if (data.success) {
        const info = data.info;
        document.getElementById('contentTitle').textContent = info.name;
        document.getElementById('contentPlot').textContent = info.plot || 'لا يوجد وصف';
        document.getElementById('contentPoster').src = info.cover || '/assets/images/no-poster.png';
        document.getElementById('contentRating').innerHTML = `<i class="fas fa-star ml-1"></i> ${info.rating || 'N/A'}`;

        // Show episodes section
        document.getElementById('episodesSection').classList.remove('hidden');
        episodes = data.episodes;

        // Create season tabs
        const seasons = [...new Set(episodes.map(e => e.season))].sort((a, b) => a - b);
        const tabsContainer = document.getElementById('seasonsTabs');
        tabsContainer.innerHTML = seasons.map((season, idx) => `
            <button onclick="showSeason(${season})" 
                    class="season-tab px-4 py-2 rounded-xl ${idx === 0 ? 'bg-purple-600 text-white' : 'glass text-gray-300 hover:bg-white/10'} transition whitespace-nowrap"
                    data-season="${season}">
                الموسم ${season}
            </button>
        `).join('');

        showSeason(seasons[0]);
    }
}

function showSeason(seasonNum) {
    // Update active tab
    document.querySelectorAll('.season-tab').forEach(tab => {
        if (parseInt(tab.dataset.season) === seasonNum) {
            tab.className = 'season-tab px-4 py-2 rounded-xl bg-purple-600 text-white transition whitespace-nowrap';
        } else {
            tab.className = 'season-tab px-4 py-2 rounded-xl glass text-gray-300 hover:bg-white/10 transition whitespace-nowrap';
        }
    });

    const seasonEpisodes = episodes.filter(e => e.season === seasonNum);
    const list = document.getElementById('episodesList');

    list.innerHTML = seasonEpisodes.map((ep, idx) => `
        <div onclick="playEpisode(${episodes.indexOf(ep)})" 
             class="flex items-center gap-4 p-3 rounded-xl cursor-pointer hover:bg-white/5 transition ${idx === currentEpisode ? 'bg-purple-600/20 border border-purple-600/30' : ''}"
             data-episode="${episodes.indexOf(ep)}">
            <div class="w-12 h-12 bg-purple-600/20 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="font-bold">${ep.episode}</span>
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="font-bold truncate">${ep.title}</h4>
                <p class="text-xs text-gray-400">${ep.duration || '0:00'}</p>
            </div>
            <button class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-purple-600 transition">
                <i class="fas fa-play text-sm"></i>
            </button>
        </div>
    `).join('');
}

function playEpisode(index) {
    currentEpisode = index;
    const ep = episodes[index];

    // Update active episode styling
    document.querySelectorAll('[data-episode]').forEach(el => {
        el.classList.remove('bg-purple-600/20', 'border', 'border-purple-600/30');
        if (parseInt(el.dataset.episode) === index) {
            el.classList.add('bg-purple-600/20', 'border', 'border-purple-600/30');
        }
    });

    // Build stream URL
    const user = <?= json_encode($_SESSION['lydex_user'] ?? null) ?>;
    if (user && ep.stream_url) {
        const baseUrl = '<?= XTREAM_URL ?>' + ('<?= XTREAM_PORT ?>' ? ':' + '<?= XTREAM_PORT ?>' : '');
        let streamUrl;

        if (typeof ep.stream_url === 'string' && ep.stream_url.startsWith('http')) {
            streamUrl = ep.stream_url;
        } else {
            streamUrl = `${baseUrl}/series/${user.username}/${user.password}/${ep.stream_url}.${ep.container_extension || 'mp4'}`;
        }

        setupPlayer(streamUrl, ep.title);
    }
}

async function loadLive() {
    const res = await fetch('/api/content.php?action=live');
    const data = await res.json();

    if (data.success) {
        const channel = data.channels.find(c => c.id === contentId);
        if (channel) {
            setupPlayer(channel.stream_url, channel.name);
            document.getElementById('contentTitle').textContent = channel.name;
            document.getElementById('contentPoster').src = channel.logo;
            document.getElementById('contentPlot').textContent = 'قناة بث مباشر - ' + channel.category;
            document.getElementById('contentRating').style.display = 'none';
            document.getElementById('contentYear').style.display = 'none';
            document.getElementById('contentDuration').style.display = 'none';
        }
    }
}

function setupPlayer(url, title) {
    const video = document.getElementById('videoPlayer');
    const loading = document.getElementById('playerLoading');
    currentStreamUrl = url;

    // Destroy previous HLS instance
    if (player) {
        player.destroy();
    }

    if (Hls.isSupported() && (url.includes('.m3u8') || url.includes('.ts'))) {
        player = new Hls({
            debug: false,
            enableWorker: true,
            lowLatencyMode: true,
            backBufferLength: 90
        });

        player.loadSource(url);
        player.attachMedia(video);

        player.on(Hls.Events.MANIFEST_PARSED, function() {
            loading.style.display = 'none';
            video.play().catch(e => console.log('Autoplay prevented'));
        });

        player.on(Hls.Events.ERROR, function(event, data) {
            if (data.fatal) {
                console.error('HLS error:', data);
                loading.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                        <p class="text-red-400">خطأ في تشغيل البث</p>
                    </div>
                `;
            }
        });
    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
        video.src = url;
        video.addEventListener('loadedmetadata', () => {
            loading.style.display = 'none';
        });
    } else {
        video.src = url;
        loading.style.display = 'none';
    }

    // Update page title
    document.title = `${title} - LYDEX TV`;
}

function updateInfo(movie) {
    document.getElementById('contentTitle').textContent = movie.title;
    document.getElementById('contentPoster').src = movie.poster;
    document.getElementById('contentRating').innerHTML = `<i class="fas fa-star ml-1"></i> ${movie.rating}`;
    document.getElementById('contentYear').textContent = movie.year || 'N/A';
    document.getElementById('contentQuality').textContent = movie.quality;
    document.getElementById('contentQuality').className = `bg-${movie.quality === '4K' ? 'red' : movie.quality === 'FHD' ? 'blue' : 'green'}-600/20 text-${movie.quality === '4K' ? 'red' : movie.quality === 'FHD' ? 'blue' : 'green'}-400 px-3 py-1 rounded-full text-sm`;
    document.getElementById('statQuality').textContent = movie.quality;
    document.getElementById('statCategory').textContent = movie.category;
    document.getElementById('statAdded').textContent = new Date(movie.added * 1000).toLocaleDateString('ar-SA');
}

function toggleFullscreen() {
    const video = document.getElementById('videoPlayer');
    if (video.requestFullscreen) {
        video.requestFullscreen();
    } else if (video.webkitRequestFullscreen) {
        video.webkitRequestFullscreen();
    }
}

function togglePip() {
    const video = document.getElementById('videoPlayer');
    if (document.pictureInPictureEnabled) {
        if (document.pictureInPictureElement) {
            document.exitPictureInPicture();
        } else {
            video.requestPictureInPicture();
        }
    }
}

function toggleFavorite() {
    const btn = document.getElementById('favBtn');
    const icon = btn.querySelector('i');

    if (icon.classList.contains('far')) {
        icon.classList.replace('far', 'fas');
        btn.classList.add('text-red-400');
        // TODO: Add to favorites API call
    } else {
        icon.classList.replace('fas', 'far');
        btn.classList.remove('text-red-400');
    }
}

function shareContent() {
    if (navigator.share) {
        navigator.share({
            title: document.getElementById('contentTitle').textContent,
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href);
        alert('تم نسخ الرابط!');
    }
}

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    const video = document.getElementById('videoPlayer');

    if (e.code === 'Space') {
        e.preventDefault();
        video.paused ? video.play() : video.pause();
    }
    if (e.code === 'KeyF') {
        toggleFullscreen();
    }
    if (e.code === 'ArrowRight') {
        video.currentTime += 10;
    }
    if (e.code === 'ArrowLeft') {
        video.currentTime -= 10;
    }
});

document.addEventListener('DOMContentLoaded', initPlayer);
</script>

<?php require_once '../includes/footer.php'; ?>