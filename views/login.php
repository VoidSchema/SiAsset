<?php
// =============================
// Login logic (dipindah ke atas)
// =============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../config/database.php');


$user = $_POST['user'] ?? '';
$pwd  = $_POST['pwd'] ?? '';
$tombol = $_POST['tombol'] ?? '';
$error = '';

if ($tombol) {
    if (!$user || !$pwd) {
        $error = "Username dan password wajib diisi!";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id_pegawai, username, sandi, role, nama FROM pegawai 
             WHERE username = :user AND sandi = :pwd"
        );
        $stmt->execute(['user' => $user, 'pwd' => $pwd]);
        $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pegawai) {
            $_SESSION['status'] = 'OKE';
            $_SESSION['id_pegawai'] = $pegawai['id_pegawai'];
            $_SESSION['username'] = $pegawai['username'];
            $_SESSION['role'] = $pegawai['role'];
            $_SESSION['nama'] = $pegawai['nama'];

            header('Location: /'); // redirect sebelum HTML
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Split Login | Premium UI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 login-container">

        <?php include('login/contain.php') ?>
        <?php include('login/form.php') ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
