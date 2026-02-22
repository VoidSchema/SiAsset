<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Koneksi Database
require_once(__DIR__ . '/../config/database.php');

$error = '';
$user  = isset($_POST['user']) ? trim($_POST['user']) : '';
$pwd   = $_POST['pwd'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($user) || empty($pwd)) {
        $error = "Username dan password wajib diisi!";
    } else {
        try {
            // 2. Query: mengambil data pegawai & role sesuai contoh.sql
            $stmt = $pdo->prepare("
                SELECT p.id_pegawai, p.nama_lengkap, p.username, p.password, 
                       p.gender, p.no_hp, p.email, r.nama_role 
                FROM pegawai p 
                JOIN roles r ON p.id_role = r.id_role 
                WHERE p.username = :user 
                LIMIT 1
            ");
            $stmt->execute(['user' => $user]);
            $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

            // 3. Verifikasi Password PLAIN TEXT (tanpa hash)
            if ($pegawai && $pwd === $pegawai['password']) {
                // Set Session
                $_SESSION['status']     = 'OKE';
                $_SESSION['id_pegawai'] = $pegawai['id_pegawai'];
                $_SESSION['username']   = $pegawai['username'];
                $_SESSION['nama']       = $pegawai['nama_lengkap'];
                $_SESSION['role']       = $pegawai['nama_role'];

                // 4. Redirect ke dashboard
                header('Location: index.php');
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Manajemen Aset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 login-container" style="min-height: 100vh;">
        
        <?php 
        // Menyertakan komponen contain (biasanya gambar/branding di sisi kiri)
        include('login/contain.php'); 
        
        // Menyertakan form login yang sudah kita buat di atas
        include('login/form.php'); 
        ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>