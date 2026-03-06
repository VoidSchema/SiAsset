<?php
// Controller: kpegawai/tambah
// Proses tambah pegawai baru (Default sebagai Staff)

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $gender       = $_POST['gender'];
    $no_hp        = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);

    // SET DEFAULT ROLE: Asumsikan ID 1 adalah 'user' di tabel roles
    $id_role_default = 5; 

    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$username)     $errors[] = "Username wajib diisi.";
    if (!$password)     $errors[] = "Password wajib diisi.";
    if (!$gender)       $errors[] = "Gender wajib dipilih.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Insert menggunakan $id_role_default
        $stmt = $pdo->prepare("INSERT INTO pegawai (id_role, nama_lengkap, username, password, gender, no_hp, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id_role_default, $nama_lengkap, $username, $hashed_password, $gender, $no_hp, $email]);
        $success = true;
    }
}
?>