<?php
// Controller: kaset/detail


$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=kaset&fl=list');
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.*, k.nama_kategori, l.nama_lokasi 
    FROM aset a
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE a.id_aset = ?
");
$stmt->execute([$id]);
$asset = $stmt->fetch();

if (!$asset) {
    header('Location: index.php?pg=kaset&fl=list');
    exit;
}

// Generate the URL for the QR Code
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
// We want to link to THIS page
$full_url = "$protocol://$host$uri";
?>
