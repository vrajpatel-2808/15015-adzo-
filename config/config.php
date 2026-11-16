<?php
/**
 * Adzo - Application Configuration
 *
 * Edit the DB credentials below to match your XAMPP/MAMP/LAMP setup.
 * Default XAMPP credentials: user=root, password='' (empty).
 */

// ===== DATABASE CREDENTIALS =====
define('DB_HOST', 'localhost');
define('DB_NAME', 'adzo');
define('DB_USER', 'root');      // Change if your MySQL user is different
define('DB_PASS', '');          // Change if your MySQL has a password
define('DB_CHARSET', 'utf8mb4');

// ===== APP SETTINGS =====
define('APP_NAME', 'Adzo');
define('APP_URL', 'http://localhost/adzo');  // Change if you put it in a subfolder
define('APP_TIMEZONE', 'Asia/Kolkata');

// ===== FILE UPLOAD SETTINGS =====
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', APP_URL . '/uploads/');
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024);  // 10 MB
define('ALLOWED_UPLOAD_TYPES', ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png']);
define('ALLOWED_UPLOAD_EXTS', ['pdf', 'jpg', 'jpeg', 'png']);

// ===== SESSION =====
define('SESSION_LIFETIME', 60 * 60 * 24 * 7);  // 7 days
define('SESSION_NAME', 'ADZO_SESS');

// ===== PRICING =====
define('PLATFORM_FEE_PERCENT', 0.05);     // 5% platform fee
define('URGENCY_MULTIPLIERS', serialize([
    'normal'  => 1.0,
    'express' => 1.3,
    'sameday' => 1.6,
]));

// ===== ERROR REPORTING (set to 0 in production) =====
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== TIMEZONE =====
date_default_timezone_set(APP_TIMEZONE);
