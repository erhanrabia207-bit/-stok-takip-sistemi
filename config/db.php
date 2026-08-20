<?php
$host = "localhost";
$db   = "stok_takip";
$user = "root";
$pass = "";

try {
    $baglanti = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    $baglanti->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Bağlantı Hatası: " . $e->getMessage());
}
