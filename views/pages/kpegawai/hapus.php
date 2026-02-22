<?php

// Ambil ID dari query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID Pegawai tidak valid.");
}

$id = (int)$_GET['id'];


try {
    // Hapus pegawai
    $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id_pegawai = ?");
    $stmt->execute([$id]);

    // Redirect ke halaman list
    if( $stmt->rowCount() > 0) {
         echo "<script>window.location.href='?pg=kpegawai&fl=list';</script>";
         exit;
    }
   
    
} catch (PDOException $e) {
    die("Gagal menghapus pegawai: " . $e->getMessage());
}

?>