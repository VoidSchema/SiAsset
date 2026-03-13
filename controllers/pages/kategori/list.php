<?php
// Controller: kategori/list
// Handles: list, tambah, edit, hapus kategori + edit kategori aset

$errors = [];
$success = '';

// ============================
// PROSES TAMBAH KATEGORI
// ============================
if (isset($_POST['tambah_kategori'])) {
    $kode_kategori = trim($_POST['kode_kategori']);
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi     = trim($_POST['deskripsi'] ?? '');

    if (!$kode_kategori) $errors[] = "Kode Kategori wajib diisi.";
    if (!$nama_kategori) $errors[] = "Nama Kategori wajib diisi.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ?");
    $stmt->execute([$kode_kategori]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi]);
        echo "<script>location.href='?pg=kategori&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES EDIT KATEGORI
// ============================
if (isset($_POST['edit_kategori'])) {
    $id            = (int)$_POST['id_kategori'];
    $kode_kategori = trim($_POST['kode_kategori']);
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi     = trim($_POST['deskripsi'] ?? '');

    if (!$kode_kategori) $errors[] = "Kode Kategori wajib diisi.";
    if (!$nama_kategori) $errors[] = "Nama Kategori wajib diisi.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ? AND id_kategori != ?");
    $stmt->execute([$kode_kategori, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan oleh kategori lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE kategori_aset SET kode_kategori = ?, nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi, $id]);
        echo "<script>location.href='?pg=kategori&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES HAPUS KATEGORI
// ============================
if (isset($_POST['hapus_kategori'])) {
    $id = (int)$_POST['id_kategori'];
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM kategori_aset WHERE id_kategori = ?");
        $stmt->execute([$id]);
        echo "<script>location.href='?pg=kategori&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES EDIT KATEGORI ASET (ubah kategori suatu aset)
// ============================
if (isset($_POST['edit_kategori_aset'])) {
    $id_aset     = (int)$_POST['id_aset'];
    $id_kategori = (int)$_POST['id_kategori'];

    if ($id_aset && $id_kategori) {
        $stmt = $pdo->prepare("UPDATE aset SET id_kategori = ? WHERE id_aset = ?");
        $stmt->execute([$id_kategori, $id_aset]);
        echo "<script>location.href='?pg=kategori&fl=list';</script>";
        exit;
    }
}

// ============================
// AMBIL DATA
// ============================
$stmt = $pdo->query("SELECT * FROM kategori_aset ORDER BY id_kategori ASC");
$kategori = $stmt->fetchAll();

// Ambil daftar aset dengan kategori-nya
$stmtAset = $pdo->query("
    SELECT a.id_aset, a.kode_aset, a.nama_aset, a.id_kategori, k.nama_kategori
    FROM aset a
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    ORDER BY a.nama_aset ASC
");
$asetList = $stmtAset->fetchAll(PDO::FETCH_ASSOC);
?>
