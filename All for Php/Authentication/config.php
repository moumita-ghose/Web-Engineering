<?php
$host = "localhost"; // or your host
$dbname = "tbl_lg_lo";
$user = "root"; // your MySQL username
$pass = "";     // your MySQL password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>