<?php
// Controller: perbaikan/cetak
$id_maintenance = $_GET['id'] ?? '';

if (!$id_maintenance) {
    die("ID Perbaikan tidak valid.");
}

$stmt = $pdo->prepare("
    SELECT 
        m.id_maintenance,
        m.tgl_mulai,
        m.tgl_selesai,
        m.biaya,
        m.keterangan_kerusakan,
        m.status_maintenance,
        a.kode_aset,
        a.nama_aset,
        a.img,
        a.kondisi_aset,
        k.nama_kategori,
        p.nama_lengkap AS nama_teknisi
    FROM maintenance_aset m
    LEFT JOIN aset a ON m.id_aset = a.id_aset
    LEFT JOIN pegawai p ON m.id_pegawai_pj = p.id_pegawai
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    WHERE m.id_maintenance = :id
");
$stmt->execute(['id' => $id_maintenance]);
$perbaikan = $stmt->fetch();

if (!$perbaikan) {
    die("Data perbaikan tidak ditemukan.");
}

// Langsung tampilkan view cetak
include 'views/pages/perbaikan/cetak.php';
// Penting: Hentikan eksekusi script agar tidak meload dashboard.php
exit;
?>
