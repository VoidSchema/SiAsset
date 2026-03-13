<?php
// Controller: lokasi/list
// Handles: list, tambah, edit, hapus lokasi + edit lokasi aset

$errors = [];
$success = '';

// ============================
// PROSES TAMBAH LOKASI
// ============================
if (isset($_POST['tambah_lokasi'])) {
    $kode_lokasi = trim($_POST['kode_lokasi']);
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $deskripsi   = trim($_POST['deskripsi'] ?? '');

    if (!$kode_lokasi) $errors[] = "Kode Lokasi wajib diisi.";
    if (!$nama_lokasi) $errors[] = "Nama Lokasi wajib diisi.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lokasi_aset WHERE kode_lokasi = ?");
    $stmt->execute([$kode_lokasi]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Lokasi sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO lokasi_aset (kode_lokasi, nama_lokasi, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_lokasi, $nama_lokasi, $deskripsi]);
        echo "<script>location.href='?pg=lokasi&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES EDIT LOKASI
// ============================
if (isset($_POST['edit_lokasi'])) {
    $id          = (int)$_POST['id_lokasi'];
    $kode_lokasi = trim($_POST['kode_lokasi']);
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $deskripsi   = trim($_POST['deskripsi'] ?? '');

    if (!$kode_lokasi) $errors[] = "Kode Lokasi wajib diisi.";
    if (!$nama_lokasi) $errors[] = "Nama Lokasi wajib diisi.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lokasi_aset WHERE kode_lokasi = ? AND id_lokasi != ?");
    $stmt->execute([$kode_lokasi, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Lokasi sudah digunakan oleh lokasi lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE lokasi_aset SET kode_lokasi = ?, nama_lokasi = ?, deskripsi = ? WHERE id_lokasi = ?");
        $stmt->execute([$kode_lokasi, $nama_lokasi, $deskripsi, $id]);
        echo "<script>location.href='?pg=lokasi&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES HAPUS LOKASI
// ============================
if (isset($_POST['hapus_lokasi'])) {
    $id = (int)$_POST['id_lokasi'];
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM lokasi_aset WHERE id_lokasi = ?");
        $stmt->execute([$id]);
        echo "<script>location.href='?pg=lokasi&fl=list';</script>";
        exit;
    }
}

// ============================
// PROSES EDIT LOKASI ASET (ubah lokasi suatu aset)
// ============================
if (isset($_POST['edit_lokasi_aset'])) {
    $id_aset   = (int)$_POST['id_aset'];
    $id_lokasi = (int)$_POST['id_lokasi'];

    if ($id_aset && $id_lokasi) {
        $stmt = $pdo->prepare("UPDATE aset SET id_lokasi = ? WHERE id_aset = ?");
        $stmt->execute([$id_lokasi, $id_aset]);
        echo "<script>location.href='?pg=lokasi&fl=list';</script>";
        exit;
    }
}

// ============================
// AMBIL DATA
// ============================
$stmt = $pdo->query("SELECT * FROM lokasi_aset ORDER BY id_lokasi ASC");
$lokasi = $stmt->fetchAll();

// Ambil daftar aset dengan lokasi-nya
$stmtAset = $pdo->query("
    SELECT a.id_aset, a.kode_aset, a.nama_aset, a.id_lokasi, l.nama_lokasi
    FROM aset a
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    ORDER BY a.nama_aset ASC
");
$asetList = $stmtAset->fetchAll(PDO::FETCH_ASSOC);
?>
