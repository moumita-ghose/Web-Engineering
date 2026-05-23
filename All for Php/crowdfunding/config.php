<?php
session_start();

$host = 'localhost';        // আপনার হোস্ট
$dbname = 'crowdfunding_db';
$username = 'root';         // আপনার ডাটাবেজ ইউজার
$password = '';             // আপনার ডাটাবেজ পাসওয়ার্ড

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>