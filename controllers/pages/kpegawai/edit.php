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
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $gender       = $_POST['gender'];
    $id_role      = $_POST['id_role'];
    $no_hp        = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);

    // Validasi
    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$username)     $errors[] = "Username wajib diisi.";
    if (!$id_role)      $errors[] = "Role wajib dipilih.";

    // Cek username unik (kecuali user ini sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ? AND id_pegawai != ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan oleh pegawai lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE pegawai SET id_role = ?, nama_lengkap = ?, username = ?, gender = ?, no_hp = ?, email = ? WHERE id_pegawai = ?");
        $stmt->execute([$id_role, $nama_lengkap, $username, $gender, $no_hp, $email, $id]);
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