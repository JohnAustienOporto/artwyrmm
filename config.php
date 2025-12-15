<?php
// Database configuration for XAMPP (MySQL)
// Update these if your XAMPP credentials differ
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'artwyrm';
const DB_USER = 'root';
const DB_PASS = '';

function get_pdo(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (Throwable $e) {
        http_response_code(500);
        echo '<h1>Database Connection Error</h1>';
        echo '<p>Please ensure MySQL is running in XAMPP and credentials in config.php are correct.</p>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        exit;
    }
}
