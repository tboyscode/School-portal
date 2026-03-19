<?php
// config.php
declare(strict_types=1);
//session_start();

// DB settings - change to your environment
$db_host = '127.0.0.1';
$db_name = 'tope_portal';
$db_user = 'root';
$db_pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

// Site defaults
define('SITE_FROM_EMAIL', 'no-reply@tope.local');
define('SITE_FROM_NAME', 'TOPE Portal');

// Helper functions available site-wide are in functions.php
require_once __DIR__ . '/functions.php';