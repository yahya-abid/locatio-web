<?php
/**
 * Application Configuration
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/New_York');

// Database configuration
define('DB_HOST', '172.21.192.1');
define('DB_PORT', '3306'); // Default MySQL port, change if different
define('DB_NAME', 'car_rental');
define('DB_USER', 'wsl_user');
define('DB_PASS', 'wsl_password');
define('DB_CHARSET', 'utf8mb4');

// Application paths
define('ROOT_PATH', dirname(__DIR__, 1));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Base URL (adjust for your setup)
define('BASE_URL', 'http://localhost:8000');

// Session configuration
define('SESSION_LIFETIME', 3600); // 1 hour
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
session_set_cookie_params(SESSION_LIFETIME);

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

