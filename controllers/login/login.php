<?php
// Session & $pdo sudah di-load oleh index.php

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
                       p.gender, p.no_hp, p.status_pegawai, r.nama_role 
                FROM pegawai p 
                JOIN roles r ON p.id_role = r.id_role 
                WHERE BINARY p.username = :user 
                LIMIT 1
            ");
            $stmt->execute(['user' => $user]);
            $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

            // 3. Verifikasi Password menggunakan password_verify
            // Cek apakah user ada dan password match dengan hash di DB
            if ($pegawai && password_verify($pwd, $pegawai['password'])) {
                if ($pegawai['status_pegawai'] !== 'Aktif') {
                    $error = "Akun Anda tidak aktif, silakan hubungi administrator!";
                } else {
                    // Set Session
                    $_SESSION['status']     = 'OKE';
                    $_SESSION['id_pegawai'] = $pegawai['id_pegawai'];
                    $_SESSION['username']   = $pegawai['username'];
                    $_SESSION['nama']       = $pegawai['nama_lengkap'];
                    $_SESSION['role']       = $pegawai['nama_role'];

                    // 4. Redirect ke dashboard
                    header('Location: index.php');
                    exit;
                }
            } else {
                $error = "Username atau password salah!";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}