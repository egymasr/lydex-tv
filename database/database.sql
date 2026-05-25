-- ═══════════════════════════════════════════════════════════════
-- LYDEX TV - Database Schema
-- ═══════════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS lydex_tv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lydex_tv;

-- ─── Users Table (بيانات المستخدمين من Xtream) ──────────────
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    xtream_username VARCHAR(255) NOT NULL UNIQUE,
    xtream_password VARCHAR(255) NOT NULL,
    xtream_url VARCHAR(500) NOT NULL,
    display_name VARCHAR(255),
    email VARCHAR(255),
    avatar VARCHAR(500),
    subscription_status ENUM('active', 'expired', 'suspended') DEFAULT 'active',
    exp_date TIMESTAMP NULL,
    max_connections INT DEFAULT 1,
    current_connections INT DEFAULT 0,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─── Content Cache (تخزين المحتوى من Xtream للسرعة) ───────────
CREATE TABLE content_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('movie', 'series', 'live') NOT NULL,
    xtream_id INT NOT NULL,
    title VARCHAR(500) NOT NULL,
    original_title VARCHAR(500),
    description TEXT,
    poster_url VARCHAR(500),
    backdrop_url VARCHAR(500),
    rating DECIMAL(3,1),
    year INT,
    genre VARCHAR(255),
    duration VARCHAR(50),
    quality ENUM('4K', 'FHD', 'HD', 'SD') DEFAULT 'HD',
    stream_url TEXT,
    category_id INT,
    category_name VARCHAR(255),
    added_date TIMESTAMP NULL,
    tmdb_id INT,
    tmdb_data JSON,
    is_featured BOOLEAN DEFAULT FALSE,
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_content (content_type, xtream_id)
);

-- ─── Watch History (تاريخ المشاهدة) ─────────────────────────
CREATE TABLE watch_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_type ENUM('movie', 'series', 'live') NOT NULL,
    content_id INT NOT NULL,
    title VARCHAR(500),
    poster_url VARCHAR(500),
    progress_seconds INT DEFAULT 0,
    total_duration INT,
    is_completed BOOLEAN DEFAULT FALSE,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_watch (user_id, content_type, content_id)
);

-- ─── Favorites (المفضلة) ─────────────────────────────────────
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_type ENUM('movie', 'series') NOT NULL,
    content_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_fav (user_id, content_type, content_id)
);

-- ─── Content Requests (طلبات المحتوى) ────────────────────────
CREATE TABLE content_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tmdb_id INT NOT NULL,
    content_type ENUM('movie', 'series') NOT NULL,
    title VARCHAR(500) NOT NULL,
    original_title VARCHAR(500),
    poster_url VARCHAR(500),
    year INT,
    overview TEXT,
    status ENUM('pending', 'approved', 'rejected', 'added') DEFAULT 'pending',
    admin_note TEXT,
    user_note TEXT,
    notified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ─── Admin Users (مدراء الموقع) ──────────────────────────────
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    role ENUM('super_admin', 'admin', 'moderator') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── Site Settings (إعدادات الموقع) ───────────────────────────
CREATE TABLE site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(255) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('text', 'number', 'boolean', 'json') DEFAULT 'text',
    description VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ─── User Notifications (إشعارات المستخدمين) ───────────────
CREATE TABLE user_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    type ENUM('request_update', 'new_content', 'subscription_alert', 'system') DEFAULT 'system',
    related_id INT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ─── Insert Default Admin ────────────────────────────────────
INSERT INTO admin_users (username, password_hash, email, full_name, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@lydex.tv', 'Super Admin', 'super_admin');
-- Password: password (غيره فوراً!)

-- ─── Insert Default Settings ─────────────────────────────────
INSERT INTO site_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'LYDEX TV', 'text', 'اسم الموقع'),
('maintenance_mode', 'false', 'boolean', 'وضع الصيانة'),
('registration_enabled', 'true', 'boolean', 'التسجيل متاح'),
('max_requests_per_user', '5', 'number', 'الطلبات اليومية'),
('auto_sync_interval', '3600', 'number', 'فترة المزامنة بالثواني');
