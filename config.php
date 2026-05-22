<?php
// ============================================================
//  Senthamil College — Configuration
//  Site: senthamilcollege.com/New/
//  DB:   u240888951_senthamil_new
// ============================================================

// --- Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ← update
define('DB_PASS', '');   // ← update
define('DB_NAME', 'u240888951_senthamil_new');

// --- Site ---
define('SITE_URL',  'http://localhost/stc');
define('SITE_NAME', 'Senthamil College');
define('SITE_NAME_TA', 'செந்தமிழ்க் கல்லூரி');
define('ADMIN_DIR', SITE_URL . '/mdusc-admin');
define('IMG_URL',   SITE_URL . '/assets');

// --- Paths (server absolute) ---
define('BASE_PATH',    dirname(__FILE__));
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('UPLOADS_URL',  SITE_URL  . '/uploads');

// --- Upload Settings ---
define('MAX_FILE_SIZE',  10 * 1024 * 1024); // 10 MB
define('ALLOWED_IMG',    ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCS',   ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']);

// --- Session & Security ---
define('ADMIN_SESSION_KEY', 'sc_admin_logged_in');
define('ADMIN_SESSION_USER', 'sc_admin_user');

// --- Default Language ('en' or 'ta') ---
define('DEFAULT_LANG', 'en');

// --- Timezone ---
date_default_timezone_set('Asia/Kolkata');

// --- Error Reporting (set 0 on production) ---
error_reporting(0);
ini_set('display_errors', 0);
