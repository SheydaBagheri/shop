<?php
/**
 * Admin database connection
 * Use a separate database for admin panel data.
 */

define('ADMIN_DB_HOST', 'localhost');
define('ADMIN_DB_USER', 'root');
define('ADMIN_DB_PASS', '');
define('ADMIN_DB_NAME', 'cart1');
try {
    $pdo = new PDO(
        "mysql:host=" . ADMIN_DB_HOST . ";dbname=" . ADMIN_DB_NAME . ";charset=utf8mb4",
        ADMIN_DB_USER,
        ADMIN_DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Admin DB connection failed: ' . $e->getMessage());
}
