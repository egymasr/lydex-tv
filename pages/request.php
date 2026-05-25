<?php
// pages/request.php - Content Request Page
require_once '../includes/header.php';

if (!$isLoggedIn) {
    header('Location: /pages/login.php');
    exit;
}
?>

<section class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Search Section -->
        <div>
            <h1 class="text-3xl font-bold mb-2">🔍 طلب محتوى جديد</h1>
            <p class="text-gray-400 mb-6">ابحث عن الفيلم أو المسلسل المفضل لديك واطلب إضافته</p>

            <div class="glass rounded-3xl p-6 mb-6">
                <div class="relative mb-4">
                    <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="searchInput" 
                           class="w-full bg-white/5 border border-white/10 rounded-xl py-4 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 transition text-lg"
                           placeholder="اكتب اسم الفيلم أو المسلسل..."
                           onkeyup="handleSearch(event)">
                </div>

                <div class="flex gap-3">
                    <button onclick="setSearchType('multi')" id="btnAll" class="flex-1 py-2 rounded-xl bg-purple-600 text-white font-medium transition">الكل</button>
                    <button onclick="setSearchType('movie')" id="btnMovie" class="flex-1 py-2 rounded-xl glass hover:bg-white/10 text-gray-300 font-medium transition">أفلام</button>
                    <button onclick="setSearchType('tv')" id="btnSeries" class="flex-1 py-2 rounded-xl glass hover:bg-white/10 text-gray-300 font-medium transition">مسلسلات</button>
                </div>
            </div>

            <!-- Search Results -->
            <div id="searchResults" class="space-y-4 max-h-[600px] overflow-y-auto scrollbar-hide">
                <div class="text-center text-gray-500 py-12">
                    <i class="fas fa-search text-4xl mb-4"></i>
                    <p>ابدأ البحث عن المحتوى المفضل لديك</p>
                </div>
            </div>
        </div>

        <!-- My Requests Section -->
        <div>
            <h2 class="text-2xl font-bold mb-6">📋 طلباتي السابقة</h2>
            <div id="myRequests" class="space-y-4">
                <div class="text-center text-gray-500 py-12">
                    <i class="fas fa-clipboard-list text-4xl mb-4"></i>
                    <p>جاري تحميل طلباتك...</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
let searchType = 'multi';
let searchTimeout;

function setSearchType(type) {
    searchType = type;
    document.getElementById('btnAll').className = type === 'multi' ? 'flex-1 py-2 rounded-xl bg-purple-600 text-white font-medium transition' : 'flex-1 py-2 rounded-xl glass hover:bg-white/10 text-gray-300 font-medium transition';
    document.getElementById('btnMovie').className = type === 'movie' ? 'flex-1 py-2 rounded-xl bg-purple-600 text-white font-medium transition' : 'flex-1 py-2 rounded-xl glass hover:bg-white/10 text-gray-300 font-medium transition';
    document.getElementById('btnSeries').className = type === 'tv' ? 'flex-1 py-2 rounded-xl bg-purple-600 text-white font-medium transition' : 'flex-1 py-2 rounded-xl glass hover:bg-white/10 text-gray-300 font-medium transition';

    const query = document.getElementById('searchInput').value;
    if (query.length >= 2) {
        performSearch(query);
    }
}

function handleSearch(e) {
    clearTimeout(searchTimeout);
    const query = e.target.value;

    if (query.length < 2) {
        document.getElementById('searchResults').innerHTML = `
            <div class="text-center text-gray-500 py-12">
                <i class="fas fa-search text-4xl mb-4"></i>
                <p>اكتب حرفين على الأقل للبحث</p>
            </div>
        `;
        return;
    }

    document.getElementById('searchResults').innerHTML = `
        <div class="text-center py-12">
            <i class="fas fa-spinner fa-spin text-3xl text-purple-500"></i>
            <p class="mt-4 text-gray-400">جاري البحث...</p>
        </div>
    `;

    searchTimeout = setTimeout(() => performSearch(query), 500);
}

async function performSearch(query) {
    try {
        const res = await fetch(`/api/tmdb.php?action=search&q=${encodeURIComponent(query)}&type=${searchType}`);
        const data = await res.json();

        if (data.success && data.results.length > 0) {
            renderResults(data.results);
        } else {
            document.getElementById('searchResults').innerHTML = `
                <div class="text-center text-gray-500 py-12">
                    <i class="fas fa-times-circle text-4xl mb-4"></i>
                    <p>لا توجد نتائج للبحث</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Search error:', error);
    }
}

function renderResults(results) {
    const container = document.getElementById('searchResults');
    container.innerHTML = results.map(item => `
        <div class="glass rounded-2xl p-4 flex gap-4 items-start">
            <img src="${item.poster || '/assets/images/no-poster.png'}" 
                 alt="${item.title}" 
                 class="w-20 h-28 object-cover rounded-xl flex-shrink-0"
                 onerror="this.src='/assets/images/no-poster.png'">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-bold truncate">${item.title}</h3>
                    <span class="text-xs px-2 py-0.5 rounded ${item.type === 'movie' ? 'bg-blue-600/30 text-blue-400' : 'bg-purple-600/30 text-purple-400'}">
                        ${item.type === 'movie' ? 'فيلم' : 'مسلسل'}
                    </span>
                </div>
                <p class="text-sm text-gray-400 mb-1">${item.original_title}</p>
                <div class="flex items-center gap-3 text-xs text-gray-500 mb-2">
                    <span><i class="fas fa-star text-yellow-500 ml-1"></i>${item.rating.toFixed(1)}</span>
                    <span>${item.year || 'N/A'}</span>
                </div>
                <p class="text-sm text-gray-400 line-clamp-2">${item.overview || 'لا يوجد وصف'}</p>
                <div class="flex gap-2 mt-3">
                    <button onclick="submitRequest(${item.id}, '${item.type}')" 
                            class="bg-gradient-to-r from-purple-600 to-pink-600 px-4 py-2 rounded-xl text-sm font-bold hover:opacity-90 transition">
                        <i class="fas fa-plus ml-1"></i> طلب الإضافة
                    </button>
                    <a href="https://www.themoviedb.org/${item.type}/${item.id}" target="_blank"
                       class="glass px-4 py-2 rounded-xl text-sm hover:bg-white/10 transition">
                        <i class="fas fa-external-link-alt ml-1"></i> التفاصيل
                    </a>
                </div>
            </div>
        </div>
    `).join('');
}

async function submitRequest(tmdbId, type) {
    const btn = event.target.closest('button');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';

    try {
        const formData = new FormData();
        formData.append('tmdb_id', tmdbId);
        formData.append('type', type === 'tv' ? 'series' : 'movie');

        const res = await fetch('/api/tmdb.php?action=request', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();

        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> تم الطلب!';
            btn.classList.replace('from-purple-600', 'from-green-600');
            loadMyRequests();
        } else {
            btn.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${data.error}`;
            btn.classList.replace('from-purple-600', 'from-red-600');
        }
    } catch (error) {
        btn.innerHTML = '<i class="fas fa-times"></i> خطأ';
        btn.classList.replace('from-purple-600', 'from-red-600');
    }
}

async function loadMyRequests() {
    try {
        const res = await fetch('/api/tmdb.php?action=my_requests');
        const data = await res.json();

        const container = document.getElementById('myRequests');

        if (data.success && data.requests.length > 0) {
            container.innerHTML = data.requests.map(req => `
                <div class="glass rounded-2xl p-4 flex gap-4 items-start">
                    <img src="${req.poster_url || '/assets/images/no-poster.png'}" 
                         alt="${req.title}" 
                         class="w-16 h-24 object-cover rounded-xl flex-shrink-0"
                         onerror="this.src='/assets/images/no-poster.png'">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold">${req.title}</h3>
                            <span class="text-xs px-2 py-0.5 rounded ${req.content_type === 'movie' ? 'bg-blue-600/30 text-blue-400' : 'bg-purple-600/30 text-purple-400'}">
                                ${req.content_type === 'movie' ? 'فيلم' : 'مسلسل'}
                            </span>
                        </div>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium ${
                            req.status === 'pending' ? 'bg-yellow-600/20 text-yellow-400' :
                            req.status === 'approved' ? 'bg-green-600/20 text-green-400' :
                            req.status === 'added' ? 'bg-blue-600/20 text-blue-400' :
                            'bg-red-600/20 text-red-400'
                        }">
                            ${req.status === 'pending' ? '⏳ معلق' : 
                              req.status === 'approved' ? '✅ تمت الموافقة' : 
                              req.status === 'added' ? '🎉 تمت الإضافة' : '❌ مرفوض'}
                        </span>
                        <p class="text-xs text-gray-500 mt-2">${new Date(req.created_at).toLocaleDateString('ar-SA')}</p>
                        ${req.admin_note ? `<p class="text-xs text-gray-400 mt-1"><i class="fas fa-comment ml-1"></i>${req.admin_note}</p>` : ''}
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = `
                <div class="text-center text-gray-500 py-12">
                    <i class="fas fa-inbox text-4xl mb-4"></i>
                    <p>لا توجد طلبات سابقة</p>
                    <p class="text-sm mt-2">ابدأ بالبحث واطلب محتوى جديد!</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading requests:', error);
    }
}

document.addEventListener('DOMContentLoaded', loadMyRequests);
</script>

<?php require_once '../includes/footer.php'; ?>