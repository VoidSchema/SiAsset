<?php
// Controller: penghapusan/cetak
$id_hapus = $_GET['id'] ?? '';

if (!$id_hapus) {
    die("ID Penghapusan tidak valid.");
}

$stmt = $pdo->prepare("
    SELECT 
        h.id_hapus,
        h.no_bast_penghapusan,
        h.tgl_penghapusan,
        h.alasan_umum,
        h.status_penghapusan,
        eks.nama_lengkap AS nama_eksekutor,
        app.nama_lengkap AS nama_penyetuju
    FROM penghapusan_aset h
    LEFT JOIN pegawai eks ON h.id_pegawai_eksekutor = eks.id_pegawai
    LEFT JOIN pegawai app ON h.id_pegawai_penyetuju = app.id_pegawai
    WHERE h.id_hapus = :id
");
$stmt->execute(['id' => $id_hapus]);
$hapus = $stmt->fetch();

if (!$hapus) {
    die("Data penghapusan tidak ditemukan.");
}

$stmt_detail = $pdo->prepare("
    SELECT 
        a.kode_aset,
        a.nama_aset,
        a.kondisi_aset,
        k.nama_kategori,
        pd.kondisi_akhir,
        pd.catatan_detail
    FROM penghapusan_detail pd
    JOIN aset a ON pd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    WHERE pd.id_hapus = :id
");
$stmt_detail->execute(['id' => $id_hapus]);
$hapus_items = $stmt_detail->fetchAll();

// Langsung tampilkan view cetak
include 'views/pages/penghapusan/cetak.php';
// Penting: Hentikan eksekusi script agar tidak meload dashboard.php
exit;
?>
