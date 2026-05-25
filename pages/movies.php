<?php
// pages/movies.php - Movies Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}
?>

<section class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold">🎬 الأفلام</h1>

        <!-- Filters -->
        <div class="flex gap-3 flex-wrap">
            <select id="categoryFilter" onchange="loadMovies()" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-purple-500">
                <option value="">جميع التصنيفات</option>
            </select>
            <select id="qualityFilter" onchange="loadMovies()" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-purple-500">
                <option value="">جميع الجودات</option>
                <option value="4K">4K</option>
                <option value="FHD">FHD</option>
                <option value="HD">HD</option>
            </select>
            <select id="sortFilter" onchange="loadMovies()" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-purple-500">
                <option value="latest">الأحدث</option>
                <option value="rating">التقييم</option>
                <option value="name">الاسم</option>
            </select>
        </div>
    </div>

    <!-- Movies Grid -->
    <div id="movies-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        <?php for($i=0; $i<10; $i++): ?>
        <div class="rounded-2xl overflow-hidden">
            <div class="poster-img loading-skeleton rounded-2xl"></div>
            <div class="mt-3 h-4 loading-skeleton rounded w-3/4"></div>
            <div class="mt-2 h-3 loading-skeleton rounded w-1/2"></div>
        </div>
        <?php endfor; ?>
    </div>

    <!-- Load More -->
    <div class="text-center mt-12">
        <button onclick="loadMore()" id="loadMoreBtn" class="glass px-8 py-3 rounded-xl hover:bg-white/10 transition">
            <i class="fas fa-plus ml-2"></i> تحميل المزيد
        </button>
    </div>
</section>

<script>
let currentPage = 1;
let allMovies = [];

async function loadCategories() {
    const res = await fetch('/api/content.php?action=categories&type=vod');
    const data = await res.json();

    if (data.success) {
        const select = document.getElementById('categoryFilter');
        data.categories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.category_id;
            option.textContent = cat.category_name;
            select.appendChild(option);
        });
    }
}

async function loadMovies() {
    const category = document.getElementById('categoryFilter').value;
    const quality = document.getElementById('qualityFilter').value;
    const sort = document.getElementById('sortFilter').value;

    const res = await fetch(`/api/content.php?action=movies&limit=50${category ? '&category=' + category : ''}`);
    const data = await res.json();

    if (data.success) {
        allMovies = data.movies;

        // Filter by quality
        if (quality) {
            allMovies = allMovies.filter(m => m.quality === quality);
        }

        // Sort
        if (sort === 'rating') {
            allMovies.sort((a, b) => (b.rating === 'N/A' ? 0 : b.rating) - (a.rating === 'N/A' ? 0 : a.rating));
        } else if (sort === 'name') {
            allMovies.sort((a, b) => a.title.localeCompare(b.title));
        }

        renderMovies(allMovies.slice(0, 20));
    }
}

function renderMovies(movies) {
    const grid = document.getElementById('movies-grid');
    grid.innerHTML = movies.map(movie => `
        <a href="/pages/player.php?type=movie&id=${movie.id}" class="group">
            <div class="relative rounded-2xl overflow-hidden card-hover">
                <img src="${movie.poster || '/assets/images/no-poster.png'}" 
                     alt="${movie.title}" 
                     class="poster-img w-full"
                     onerror="this.src='/assets/images/no-poster.png'"
                     loading="lazy">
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
                <span class="text-gray-500">${movie.category}</span>
            </div>
        </a>
    `).join('');
}

function loadMore() {
    currentPage++;
    const start = (currentPage - 1) * 20;
    const more = allMovies.slice(start, start + 20);
    if (more.length === 0) {
        document.getElementById('loadMoreBtn').style.display = 'none';
        return;
    }

    const grid = document.getElementById('movies-grid');
    const html = more.map(movie => `
        <a href="/pages/player.php?type=movie&id=${movie.id}" class="group">
            <div class="relative rounded-2xl overflow-hidden card-hover">
                <img src="${movie.poster || '/assets/images/no-poster.png'}" 
                     alt="${movie.title}" 
                     class="poster-img w-full"
                     onerror="this.src='/assets/images/no-poster.png'"
                     loading="lazy">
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

    grid.insertAdjacentHTML('beforeend', html);
}

document.addEventListener('DOMContentLoaded', () => {
    loadCategories();
    loadMovies();
});
</script>

<?php require_once '../includes/footer.php'; ?>