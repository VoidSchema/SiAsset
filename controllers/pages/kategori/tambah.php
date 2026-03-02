<?php
// Controller: kategori/tambah

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_kategori = trim($_POST['kode_kategori']);
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi = trim($_POST['deskripsi']);

    if (!$kode_kategori)
        $errors[] = "Kode Kategori wajib diisi.";
    if (!$nama_kategori)
        $errors[] = "Nama Kategori wajib diisi.";

    // Cek kode unik
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ?");
    $stmt->execute([$kode_kategori]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi]);
        $success = true;
    }
}
?>
