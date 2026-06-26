<?php
/**
 * Admin Panel Configuration
 * Centralized configuration for admin panel
 */

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Session Configuration
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', 3600);

// Error Reporting
error_reporting(E_ALL);
// ini_set('display_errors', 0);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Admin Configuration Constants
define('ADMIN_SESSION_TIMEOUT', 3600);              // 1 hour in seconds
define('ADMIN_PATH', __DIR__ . '/../');
define('ADMIN_URL', '/P/admin/');
define('UPLOAD_BASE_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_PRODUCTS_PATH', UPLOAD_BASE_PATH . 'products/');
define('UPLOAD_CATEGORIES_PATH', UPLOAD_BASE_PATH . 'categories/');
define('MAX_UPLOAD_SIZE', 5242880);                 // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_IMAGE_MIMES', [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif'
]);

// Admin Roles
define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_ADMIN', 'admin');
define('ROLE_MANAGER', 'manager');

// Action Types for Logging
define('ACTION_CREATE', 'CREATE');
define('ACTION_UPDATE', 'UPDATE');
define('ACTION_DELETE', 'DELETE');
define('ACTION_LOGIN', 'LOGIN');
define('ACTION_LOGOUT', 'LOGOUT');
define('ACTION_VIEW', 'VIEW');

// Create upload directories if they don't exist
if (!is_dir(UPLOAD_PRODUCTS_PATH)) {
    mkdir(UPLOAD_PRODUCTS_PATH, 0755, true);
}
if (!is_dir(UPLOAD_CATEGORIES_PATH)) {
    mkdir(UPLOAD_CATEGORIES_PATH, 0755, true);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
