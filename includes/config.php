<?php
// includes/config.php
$DB_HOST = 'sql100.infinityfree.com';
$DB_NAME = 'if0_39977689_muslim_blog';
$DB_USER = 'if0_39977689';
$DB_PASS = '2EpHWy4NYI5';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('DB connection failed: ' . $e->getMessage());
}

session_start();