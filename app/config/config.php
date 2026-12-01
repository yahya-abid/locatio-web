<?php
/**
 * Application Configuration
 */

// Write diagnostics to server logs only.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Timezone
date_default_timezone_set('America/New_York');

// Configure the database in the process environment.
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'car_rental');
define('DB_USER', getenv('DB_USER') ?: '');
$dbPassword = getenv('DB_PASS');
define('DB_PASS', $dbPassword === false ? '' : $dbPassword);
unset($dbPassword);
define('DB_CHARSET', 'utf8mb4');

// Application paths
define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Base URL (adjust for your setup)
define('BASE_URL', rtrim(getenv('APP_BASE_URL') ?: 'http://127.0.0.1:8000', '/'));

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path' => '/',
    'secure' => parse_url(BASE_URL, PHP_URL_SCHEME) === 'https',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Security
define('PASSWORD_MIN_LENGTH', 8);
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 12);

// File uploads
define('MAX_FILE_SIZE', 5242880); // 5MB
define('UPLOAD_DIR', PUBLIC_PATH . '/assets/images/uploads/');

// Application settings
define('APP_NAME', 'Car Rental Management System');
define('APP_VERSION', '1.0.0');

