<?php
// ═══════════════════════════════════════════════════════════════
// LYDEX TV - Configuration File
// ═══════════════════════════════════════════════════════════════

// ─── Xtream Codes API Settings ───────────────────────────────
define('XTREAM_URL', 'http://5dx.us');      // رابط لوحة Xtream
define('XTREAM_PORT', '');                               // البورت (لو فيه)
define('XTREAM_API_PATH', '/player_api.php');               // مسار الـ API

// ─── TMDB API Settings ─────────────────────────────────────────
define('TMDB_API_KEY', 'ff0c81c2be5ac4749dfe2145be6a269a');           // مفتاح TMDB
define('TMDB_BASE_URL', 'https://api.themoviedb.org/3');     // رابط TMDB
define('TMDB_IMAGE_URL', 'https://image.tmdb.org/t/p');      // رابط الصور

// ─── Site Settings ─────────────────────────────────────────────
define('SITE_NAME', 'LYDEX TV');
define('SITE_URL', 'http://138.201.198.42');                      // رابط موقعك
define('SITE_LOGO', '/assets/images/logo.png');
define('SITE_FAVICON', '/assets/images/favicon.ico');

// ─── Database Settings ─────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'lydex_tv');
define('DB_USER', 'lydex_user');
define('DB_PASS', 'Osman2012@#@#');

// ─── Features Toggles ──────────────────────────────────────────
define('ENABLE_REQUESTS', true);          // نظام الطلبات
define('ENABLE_LIVE_TV', true);           // البث المباشر
define('ENABLE_SERIES', true);            // المسلسلات
define('ENABLE_MOVIES', true);            // الأفلام
define('MAX_REQUESTS_PER_DAY', 5);        // عدد الطلبات المسموح يومياً

// ─── Cache Settings ────────────────────────────────────────────
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 300);            // 5 دقائق بالثواني

// ─── Security ─────────────────────────────────────────────────
define('SESSION_LIFETIME', 86400);        // 24 ساعة
define('SECURE_COOKIES', true);

// ─── Timezone ─────────────────────────────────────────────────
date_default_timezone_set('Africa/Cairo');

// ─── Error Display (false في الـ Production) ──────────────────
define('DEBUG_MODE', false);
error_reporting(DEBUG_MODE ? E_ALL : 0);
ini_set('display_errors', DEBUG_MODE ? 1 : 0);
?>