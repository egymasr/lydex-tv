<?php
// pages/series.php - Series Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}
?>

<section class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold">📺 المسلسلات</h1>

        <div class="flex gap-3 flex-wrap">
            <select id="categoryFilter" onchange="loadSeries()" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-purple-500">
                <option value="">جميع التصنيفات</option>
            </select>
        </div>
    </div>

    <div id="series-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        <?php for($i=0; $i<10; $i++): ?>
        <div class="rounded-2xl overflow-hidden">
            <div class="poster-img loading-skeleton rounded-2xl"></div>
            <div class="mt-3 h-4 loading-skeleton rounded w-3/4"></div>
            <div class="mt-2 h-3 loading-skeleton rounded w-1/2"></div>
        </div>
        <?php endfor; ?>
    </div>
</section>

<script>
async function loadCategories() {
    const res = await fetch('/api/content.php?action=categories&type=series');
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

async function loadSeries() {
    const category = document.getElementById('categoryFilter').value;
    const res = await fetch(`/api/content.php?action=series&limit=50${category ? '&category=' + category : ''}`);
    const data = await res.json();

    if (data.success) {
        const grid = document.getElementById('series-grid');
        grid.innerHTML = data.series.map(series => `
            <a href="/pages/player.php?type=series&id=${series.id}" class="group">
                <div class="relative rounded-2xl overflow-hidden card-hover">
                    <img src="${series.poster || '/assets/images/no-poster.png'}" 
                         alt="${series.title}" 
                         class="poster-img w-full"
                         onerror="this.src='/assets/images/no-poster.png'"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                    <div class="absolute top-2 left-2 bg-purple-600 text-white text-xs px-2 py-1 rounded-lg font-bold">
                        ${series.episode_count} حلقة
                    </div>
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
                    <span class="text-gray-500">${series.genre}</span>
                </div>
            </a>
        `).join('');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadCategories();
    loadSeries();
});
</script>

<?php require_once '../includes/footer.php'; ?>