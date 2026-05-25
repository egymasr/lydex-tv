# 🚀 دليل تنصيب LYDEX TV - خطوة بخطوة

## 📋 المتطلبات

قبل البدء، تأكد من توفر:

| المكون | الإصدار المطلوب |
|--------|----------------|
| PHP | 7.4+ (يفضل 8.1) |
| MySQL | 5.7+ (يفضل 8.0) |
| Apache | مع mod_rewrite |
| cURL | مفعل في PHP |
| SSL | شهادة SSL (يفضل) |

---

## 🔧 الخطوة 1: إعداد الخادم (VPS)

### على Ubuntu/Debian:

```bash
# تحديث النظام
sudo apt update && sudo apt upgrade -y

# تثبيت Apache
sudo apt install apache2 -y

# تثبيت PHP والإضافات
sudo apt install php php-mysql php-curl php-gd php-mbstring php-xml php-zip -y

# تثبيت MySQL
sudo apt install mysql-server -y

# تفعيل mod_rewrite
sudo a2enmod rewrite
sudo a2enmod headers
sudo a2enmod deflate
sudo a2enmod expires

# إعادة تشغيل Apache
sudo systemctl restart apache2
```

---

## 🗄️ الخطوة 2: إنشاء قاعدة البيانات

```bash
# تسجيل الدخول لـ MySQL
sudo mysql -u root -p

# داخل MySQL:
CREATE DATABASE lydex_tv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lydex_user'@'localhost' IDENTIFIED BY 'your_strong_password_here';
GRANT ALL PRIVILEGES ON lydex_tv.* TO 'lydex_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### استيراد الجداول:

```bash
cd /var/www/html
mysql -u lydex_user -p lydex_tv < lydex-tv/database/database.sql
```

---

## 📁 الخطوة 3: رفع الملفات

```bash
cd /var/www/html
unzip lydex-tv.zip
sudo mv lydex-tv/* .
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 755 /var/www/html
```

---

## ⚙️ الخطوة 4: إعدادات الاتصال

افتح ملف: `config/config.php`

### 4.1 Xtream Codes:
```php
define('XTREAM_URL', 'http://your-xtream-panel.com');
define('XTREAM_PORT', '8080');
```

### 4.2 TMDB API:
```php
define('TMDB_API_KEY', 'your_tmdb_api_key_here');
```
**احصل على المفتاح من:** [themoviedb.org/settings/api](https://www.themoviedb.org/settings/api)

### 4.3 Database:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lydex_tv');
define('DB_USER', 'lydex_user');
define('DB_PASS', 'your_password');
```

### 4.4 Site:
```php
define('SITE_URL', 'https://lydex.tv');
```

---

## 🔒 الخطوة 5: إعدادات Apache

تأكد من `/etc/apache2/sites-available/000-default.conf`:

```apache
<Directory /var/www/html>
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

```bash
sudo a2ensite 000-default
sudo systemctl reload apache2
```

---

## 🌐 الخطوة 6: Cloudflare (مجاني)

1. سجل في [cloudflare.com](https://cloudflare.com)
2. Add Site → اكتب دومينك
3. اختار الخطة المجانية
4. غيّر Nameservers عند مسجل الدومين
5. SSL/TLS → Full (strict)
6. Speed → Auto Minify: ON
7. Caching → Standard

**Page Rules مهمة:**
```
*lydex.tv/api/* → Cache Level: Bypass
*lydex.tv/admin/* → Cache Level: Bypass
```

---

## 🔑 الخطوة 7: الدخول للوحة التحكم

- افتح: `https://your-domain.com/admin/`
- يوزر: `admin`
- باس: `password`
- **غيّر الباس فوراً!**

---

## ✅ الخطوة 8: اختبار

1. تسجيل الدخول بالـ Xtream Codes
2. تصفح الأفلام والمسلسلات
3. جرب البث المباشر
4. اختبر طلب محتوى جديد
5. تحقق من لوحة التحكم

---

## 🆘 حل المشاكل الشائعة

| المشكلة | الحل |
|---------|------|
| 500 Internal Error | تحقق من صلاحيات الملفات وإعدادات PHP |
| Database Connection | تأكد من بيانات DB في config.php |
| Xtream لا يعمل | تأكد من URL و PORT في config.php |
| TMDB لا يبحث | تأكد من صحة API Key |
| White Screen | شغّل DEBUG_MODE = true مؤقتاً |
| .htaccess لا يعمل | تأكد من تفعيل mod_rewrite |

---

## 📞 دعم

للمشاكل:
1. افحص `/var/log/apache2/error.log`
2. تأكد من إعدادات config.php
3. تأكد من صلاحيات المجلدات
4. تأكد من تفعيل cURL في PHP
