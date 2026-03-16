<?php
// View: bast/tambah
// Halaman ini tidak ditampilkan — controller melakukan redirect kembali ke list.
// File ini ada sebagai fallback jika redirect gagal.

if (!empty($errors)) {
    require_once 'views/components/alert.php';
    foreach ($errors as $err) {
        renderAlert('error', $err);
    }
    echo '<a href="?pg=bast&fl=list" class="btn btn-primary btn-sm mt-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar BAST
    </a>';
}
?>
