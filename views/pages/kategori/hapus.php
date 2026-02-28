<?php

// Ambil ID dari query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID Kategori tidak valid.");
}

$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare("DELETE FROM kategori_aset WHERE id_kategori = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo "<script>window.location.href='?pg=kategori&fl=list';</script>";
        exit;
    }

}
catch (PDOException $e) {
    die("Gagal menghapus kategori: " . $e->getMessage());
}
?>
