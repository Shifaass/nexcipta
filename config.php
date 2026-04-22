<?php
// config.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Adjust these for your local environment
$dbHost = '127.0.0.1';
$dbName = 'nexcipta_db';
$dbUser = 'root';
$dbPass = ''; // default XAMPP MySQL password is empty

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Friendly error — if this shows, DB connection failed
    die("Database connection failed: " . $e->getMessage());
}

/**
 * require_login() helper
 */
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: home.php');
        exit;
    }
}