<?php
// Controller: kpegawai/tambah
// Proses tambah pegawai baru

// Fetch Roles for dropdown
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY nama_role ASC");
$roles_raw = $stmtRoles->fetchAll();
$roles_options = [];
foreach($roles_raw as $r) {
    $roles_options[$r['id_role']] = $r['nama_role'];
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $gender       = $_POST['gender'];
    $id_role      = $_POST['id_role'];
    $no_hp        = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);

    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$username)     $errors[] = "Username wajib diisi.";
    if (!$password)     $errors[] = "Password wajib diisi.";
    if (!$id_role)      $errors[] = "Role wajib dipilih.";
    if (!$gender)       $errors[] = "Gender wajib dipilih.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO pegawai (id_role, nama_lengkap, username, password, gender, no_hp, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id_role, $nama_lengkap, $username, $hashed_password, $gender, $no_hp, $email]);
        $success = true;
    }
}
?>