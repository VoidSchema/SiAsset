<?php
// Controller: lokasi/tambah

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_lokasi = trim($_POST['kode_lokasi']);
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $deskripsi = trim($_POST['deskripsi']);

    if (!$kode_lokasi)
        $errors[] = "Kode Lokasi wajib diisi.";
    if (!$nama_lokasi)
        $errors[] = "Nama Lokasi wajib diisi.";

    // Cek kode unik
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lokasi_aset WHERE kode_lokasi = ?");
    $stmt->execute([$kode_lokasi]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Lokasi sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO lokasi_aset (kode_lokasi, nama_lokasi, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_lokasi, $nama_lokasi, $deskripsi]);
        $success = true;
    }
}
?>
