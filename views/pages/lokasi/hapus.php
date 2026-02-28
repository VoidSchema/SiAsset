<?php

// Ambil ID dari query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID Lokasi tidak valid.");
}

$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM lokasi_aset WHERE id_lokasi = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo "<script>window.location.href='?pg=lokasi&fl=list';</script>";
        exit;
    }

}
catch (PDOException $e) {
    die("Gagal menghapus lokasi: " . $e->getMessage());
}
?>
