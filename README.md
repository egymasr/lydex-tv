# 🎬 LYDEX TV

منصة ترفيهية متكاملة لمشاهدة الأفلام والمسلسلات والقنوات المباشرة.

## ⚡ المميزات

- ✅ تسجيل دخول مباشر من Xtream Codes
- ✅ جلب المحتوى تلقائياً من لوحة Xtream
- ✅ نظام طلب المحتوى عبر TMDB API
- ✅ مشغل فيديو احترافي مع HLS.js
- ✅ لوحة تحكم إدارية كاملة
- ✅ إشعارات العملاء عند تحديث الطلبات
- ✅ سجل مشاهدة ومفضلة
- ✅ تصميم عصري ومتجاوب

## 🚀 خطوات التنصيب

### 1. متطلبات النظام

- PHP 7.4+ (يفضل 8.1)
- MySQL 5.7+ (يفضل 8.0)
- Apache مع mod_rewrite
- cURL مفعل
- SSL Certificate (يفضل)

### 2. رفع الملفات

```bash
# فك ضغط الملفات في مجلد الموقع
unzip lydex-tv.zip -d /var/www/html/

# أو عبر FTP رفع المجلد lydex-tv كاملاً
```

### 3. إنشاء قاعدة البيانات

```bash
# تسجيل الدخول لـ MySQL
mysql -u root -p

# تنفيذ ملف SQL
source /var/www/html/lydex-tv/database/database.sql;
```

### 4. إعدادات الاتصال

افتح ملف `config/config.php` وعدل القيم:

```php
// Xtream Codes
define('XTREAM_URL', 'http://your-panel.com');
define('XTREAM_PORT', '8080');

// TMDB API (احصل على مفتاح من: https://www.themoviedb.org/settings/api)
define('TMDB_API_KEY', 'your_api_key_here');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'lydex_tv');
define('DB_USER', 'lydex_user');
define('DB_PASS', 'your_password');

// Site
define('SITE_URL', 'https://your-domain.com');
```

### 5. صلاحيات المجلدات

```bash
chmod 755 /var/www/html/lydex-tv
chmod 777 /var/www/html/lydex-tv/assets/images  # للصور المرفوعة
```

### 6. الدخول للوحة التحكم

- افتح: `https://your-domain.com/admin/`
- اسم المستخدم: `admin`
- كلمة المرور: `password`
- **غيّر كلمة المرور فوراً!**

## 🔧 إعدادات Cloudflare (مجاني)

1. أضف الموقع لـ Cloudflare
2. فعل SSL/TLS → Full (Strict)
3. Speed → Auto Minify (CSS, JS, HTML)
4. Caching → Standard
5. Rules → Page Rules for API caching

## 📁 هيكل الملفات

```
lydex-tv/
├── config/
│   ├── config.php          ← إعدادات الموقع
│   └── database.php        ← اتصال قاعدة البيانات
├── api/
│   ├── auth.php            ← تسجيل الدخول Xtream
│   ├── content.php         ← جلب المحتوى
│   ├── tmdb.php            ← بحث TMDB + طلبات
│   └── player.php          ← روابط التشغيل
├── admin/
│   ├── dashboard.php       ← لوحة التحكم
│   ├── requests.php        ← إدارة الطلبات
│   ├── users.php           ← إدارة المستخدمين
│   ├── content.php         ← إدارة المحتوى
│   ├── settings.php        ← إعدادات الموقع
│   ├── login.php           ← دخول الأدمن
│   └── api/
│       ├── update-request.php  ← تحديث الطلب + إشعار
│       └── sync-xtream.php     ← مزامنة المحتوى
├── pages/
│   ├── login.php           ← صفحة الدخول
│   ├── movies.php          ← الأفلام
│   ├── series.php          ← المسلسلات
│   ├── live.php            ← البث المباشر
│   ├── request.php         ← طلب محتوى
│   ├── player.php          ← المشغل
│   └── profile.php         ← حساب المستخدم
├── includes/
│   ├── header.php          ← رأس الصفحة
│   └── footer.php          ← تذييل الصفحة
├── database/
│   └── database.sql        ← هيكل قاعدة البيانات
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── index.php               ← الصفحة الرئيسية
└── .htaccess               ← إعدادات Apache
```

## 🔑 الحصول على TMDB API Key

1. سجل في [themoviedb.org](https://www.themoviedb.org/)
2. اذهب لـ Settings → API
3. أنشئ API Key جديد
4. انسخ المفتاح وضعه في `config.php`

## ⚠️ ملاحظات أمان

1. غيّر كلمة مرور الأدمن الافتراضية
2. استخدم SSL (HTTPS)
3. لا ترفع ملف `config.php` على GitHub
4. حدّد `DEBUG_MODE` إلى `false` في الإنتاج
5. استخدم كلمة مرور قوية لقاعدة البيانات

## 🆘 الدعم

للمشاكل أو الاستفسارات:
- تحقق من ملفات اللوج
- تأكد من إعدادات config.php
- تأكد من صلاحيات المجلدات
- تأكد من تفعيل cURL في PHP

---

**LYDEX TV** - منصة ترفيهية احترافية
