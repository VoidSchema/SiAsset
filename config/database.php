<?php
$host = "localhost";
$db   = "manajemen_aset";
$user = "mira";
$pass = "Rizzhehe123";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // tampilkan error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // fetch array asoc
        PDO::ATTR_EMULATE_PREPARES => false, // gunakan prepared statement asli
    ]);
   
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
