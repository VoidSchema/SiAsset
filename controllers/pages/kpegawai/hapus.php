<?php

// Ambil ID dari query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID Pegawai tidak valid.");
}

$id = (int)$_GET['id'];


try {
    // Soft delete: ubah status pegawai menjadi Tidak Aktif
    $stmt = $pdo->prepare("UPDATE pegawai SET status_pegawai = 'Tidak Aktif' WHERE id_pegawai = ?");
    $stmt->execute([$id]);

    // Redirect ke halaman list
    if ($stmt->rowCount() > 0) {
        echo "<script>window.location.href='?pg=kpegawai&fl=list';</script>";
        exit;
    }

} catch (PDOException $e) {
    die("Gagal menonaktifkan pegawai: " . $e->getMessage());
}

?>