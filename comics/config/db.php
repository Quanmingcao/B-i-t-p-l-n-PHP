<?php
$host = 'localhost';
$dbname = 'manga_web';
$username = 'root';
$password = '';

date_default_timezone_set('Asia/Ho_Chi_Minh');

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Kết nối thất bại: " . $e->getMessage());
}
