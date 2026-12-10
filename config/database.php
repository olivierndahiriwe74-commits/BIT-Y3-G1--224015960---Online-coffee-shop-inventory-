<?php
require_once __DIR__ . '/config.php';

$dbHost = '127.0.0.1';
$dbName = 'coffee_inventory';
$dbUser = 'root';
$dbPass = ''; // Default XAMPP MySQL password is empty. Change if yours differs.

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/database.php and import database/schema.sql.');
}
