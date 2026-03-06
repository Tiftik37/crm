<?php
$host = 'localhost';
$dbname = 'u217863802_crm';
$username = 'u217863802_crm'; // Sunucundaki kullanıcı adı
$password = 'Bjk123kmt.';     // Sunucundaki şifre

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
} catch (PDOException $e) {
    die("Veritabanı hatası: " . $e->getMessage());
}
?>