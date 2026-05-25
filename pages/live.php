<?php
// pages/live.php - Live TV Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}
?>

<section class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">📡 البث المباشر</h1>

    <div class="flex gap-3 mb-8 flex-wrap">
        <select id="categoryFilter" onchange="loadChannels()" class="bg-white/5 border border-white/10 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-purple-500">
            <option value="">جميع الفئات</option>
        </select>
    </div>

    <div id="channels-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
        <?php for($i=0; $i<12; $i++): ?>
        <div class="glass rounded-2xl p-4 text-center loading-skeleton" style="height: 120px;"></div>
        <?php endfor; ?>
    </div>
</section>

<script>
async function loadCategories() {
    const res = await fetch('/api/content.php?action=categories&type=live');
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

async function loadChannels() {
    const category = document.getElementById('categoryFilter').value;
    const res = await fetch(`/api/content.php?action=live${category ? '&category=' + category : ''}`);
    const data = await res.json();

    if (data.success) {
        const grid = document.getElementById('channels-grid');
        grid.innerHTML = data.channels.map(channel => `
            <a href="/pages/player.php?type=live&id=${channel.id}" class="group">
                <div class="glass rounded-2xl p-4 text-center card-hover hover:bg-purple-600/20 transition">
                    <img src="${channel.logo}" 
                         alt="${channel.name}" 
                         class="w-16 h-16 object-contain mx-auto mb-3"
                         onerror="this.src='/assets/images/tv-default.png'">
                    <h3 class="font-bold text-sm truncate">${channel.name}</h3>
                    <span class="text-xs text-gray-400">${channel.category}</span>
                </div>
            </a>
        `).join('');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadCategories();
    loadChannels();
});
</script>

<?php require_once '../includes/footer.php'; ?>