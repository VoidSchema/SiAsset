<?php 
session_start();

require_once 'config/database.php';

$pg = isset($_GET['pg']) ? $_GET['pg'] : '';
$fl = isset($_GET['fl']) ? $_GET['fl'] : '';

// Redirect old QR scans to public tracking for NON-admin users
// Memastikan role Admin jika sudah login
$is_admin_logged_in = false;
if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
    $user_role = $_SESSION['role'] ?? '';
    if (stripos($user_role, 'Admin') !== false) {
        $is_admin_logged_in = true;
    }
}

// Redirect URL lawas `?pg=kaset&fl=detail&id=X` menjadi `?pg=tracking&fl=scan&id=X` 
// agar user non-admin (dan public) tetap bisa melihat informasi tanpa diblokir
if ($pg === 'kaset' && $fl === 'detail' && !$is_admin_logged_in && isset($_GET['id'])) {
    header("Location: ?pg=tracking&fl=scan&id=" . urlencode($_GET['id']));
    exit;
}

// Allow tracking scan for public
if ($pg === 'tracking' && $fl === 'scan') {
    $controllerFile = "controllers/pages/$pg/$fl.php";
    if (file_exists($controllerFile)) {
        include($controllerFile);
    }
    include('views/pages/tracking/scan.php');
    exit;
}

// Cek apakah session 'status' sudah diset DAN tidak kosong
if (isset($_SESSION['status']) && $_SESSION['status'] != '') {

    // Ambil parameter navigasi
    $pg = isset($_GET['pg']) ? $_GET['pg'] : '';
    $fl = isset($_GET['fl']) ? $_GET['fl'] : '';
    
    // Proteksi Akses Route
    $user_role = $_SESSION['role'] ?? '';
    $is_admin = stripos($user_role, 'Admin') !== false;
    $is_teknisi = stripos($user_role, 'Teknisi') !== false;
    $is_pegawai = (stripos($user_role, 'Pegawai') !== false || stripos($user_role, 'Staff') !== false || stripos($user_role, 'User') !== false);
    
    if (!$is_admin) {
        $allowed_pg = [];
        
        if ($is_teknisi || $is_pegawai) {
            // Halaman MainMenu (bisa diakses Pegawai dan Teknisi) plus logout
            $allowed_pg = ['', 'bast', 'riwayat', 'tracking', 'profil', 'kpinjam', 'logout'];
            
            // Tambahan khusus Teknisi
            if ($is_teknisi) {
                $allowed_pg[] = 'perbaikan';
            }
        }
        
        if (!in_array($pg, $allowed_pg)) {
            echo "<script>alert('Akses Ditolak: Role Anda (".htmlspecialchars($user_role).") tidak memiliki izin mengakses halaman ini.'); window.location.href='?pg=';</script>";
            exit;
        }
    }
    
    // Include controller SEBELUM view (supaya data siap untuk ditampilkan)
    if ($pg === '' && $fl === '') {
        $controllerFile = "controllers/pages/beranda.php";
        if (file_exists($controllerFile)) {
            include($controllerFile);
        }
    } elseif ($pg !== '' && $fl !== '') {
        $controllerFile = "controllers/pages/$pg/$fl.php";
        if (file_exists($controllerFile)) {
            include($controllerFile);
        }
    }

    // Include view (dashboard + halaman)
    include('views/dashboard.php');
    exit;

} else {
    include("controllers/login/login.php");
    include('views/login.php');

    exit;
}
?>