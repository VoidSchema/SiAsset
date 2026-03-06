<?php

// Ambil ID dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Pegawai tidak valid.");
}

// Fetch Roles for dropdown
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY nama_role ASC");
$rolesArr = $stmtRoles->fetchAll();

// Ambil data pegawai
$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id_pegawai = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();

if (!$pegawai) {
    die("Pegawai tidak ditemukan.");
}

$errors = [];
$success = false;

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap  = trim($_POST['nama_lengkap']);
    $gender        = $_POST['gender'];
    $id_role       = $_POST['id_role'];
    $no_hp         = trim($_POST['no_hp']);
    $tempat_lahir  = trim($_POST['tempat_lahir']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $alamat        = trim($_POST['alamat']);

    // Validasi
    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$id_role)      $errors[] = "Role wajib dipilih.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE pegawai SET id_role = ?, nama_lengkap = ?, gender = ?, no_hp = ?, tempat_lahir = ?, tanggal_lahir = ?, alamat = ? WHERE id_pegawai = ?");
        $stmt->execute([$id_role, $nama_lengkap, $gender, $no_hp ?: null, $tempat_lahir ?: null, $tanggal_lahir ?: null, $alamat ?: null, $id]);
        $success = true;

        // Refresh data dari database (termasuk join role untuk session)
        $stmt = $pdo->prepare("
            SELECT p.*, r.nama_role 
            FROM pegawai p 
            JOIN roles r ON p.id_role = r.id_role 
            WHERE p.id_pegawai = ?
        ");
        $stmt->execute([$id]);
        $pegawai = $stmt->fetch();

        // 🔥 Sinkronisasi Session jika yang diedit adalah diri sendiri
        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($id == ($_SESSION['id_pegawai'] ?? 0)) {
            $_SESSION['nama']     = $pegawai['nama_lengkap'];
            $_SESSION['username'] = $pegawai['username'];
            $_SESSION['role']     = $pegawai['nama_role'];
        }
    }
}
?>