<?php 
session_start();

require_once 'config/database.php';

$pg = isset($_GET['pg']) ? $_GET['pg'] : '';
$fl = isset($_GET['fl']) ? $_GET['fl'] : '';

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