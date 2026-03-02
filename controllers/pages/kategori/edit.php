<?php
// Controller: kategori/edit

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Kategori tidak valid.");
}

// Ambil data kategori
$stmt = $pdo->prepare("SELECT * FROM kategori_aset WHERE id_kategori = ?");
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    die("Kategori tidak ditemukan.");
}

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

    // Cek kode unik (kecuali diri sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ? AND id_kategori != ?");
    $stmt->execute([$kode_kategori, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan oleh kategori lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE kategori_aset SET kode_kategori = ?, nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi, $id]);
        $success = true;

        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM kategori_aset WHERE id_kategori = ?");
        $stmt->execute([$id]);
        $kategori = $stmt->fetch();
    }
}
?>
