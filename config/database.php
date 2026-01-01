<?php
// config/database.php
date_default_timezone_set("Asia/Jakarta");

$host = 'localhost';
$db_name = 'antrian_db';
$username = 'root';
$password = ''; // Default XAMPP/Laragon password is empty

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
