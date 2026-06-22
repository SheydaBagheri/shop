<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'lwjgfpvn_allbeauty_db');
define('DB_PASS', 'AllBeauty2026Secure');
define('DB_NAME', 'lwjgfpvn_allbeauty_db');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('خطای اتصال: ' . $e->getMessage());
}

