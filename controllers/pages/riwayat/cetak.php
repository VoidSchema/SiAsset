<?php
// Controller: riwayat/cetak
$id_pinjam = $_GET['id'] ?? '';
$id_user = $_SESSION['id_pegawai'] ?? null;

if (!$id_pinjam || !$id_user) {
    die("ID Peminjaman tidak valid atau Anda belum login.");
}

$stmt = $pdo->prepare("
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.tgl_kembali_rencana,
        p.status_peminjaman,
        p.catatan,
        peminjam.nama_lengkap AS nama_peminjam,
        pemberi.nama_lengkap AS nama_pemberi
    FROM peminjaman p
    LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
    LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
    WHERE p.id_pinjam = :id AND p.id_pegawai_peminjam = :id_user
");
$stmt->execute(['id' => $id_pinjam, 'id_user' => $id_user]);
$pinjam = $stmt->fetch();

if (!$pinjam) {
    die("Data peminjaman tidak ditemukan atau Anda tidak memiliki akses.");
}

$stmt_detail = $pdo->prepare("
    SELECT 
        a.kode_aset,
        a.nama_aset,
        a.kondisi_aset,
        k.nama_kategori,
        pd.tgl_kembali_aktual,
        pd.kondisi_saat_kembali
    FROM peminjaman_detail pd
    JOIN aset a ON pd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    WHERE pd.id_pinjam = :id
");
$stmt_detail->execute(['id' => $id_pinjam]);
$pinjam_items = $stmt_detail->fetchAll();

// Langsung tampilkan view cetak
include 'views/pages/riwayat/cetak.php';
// Penting: Hentikan eksekusi script agar tidak meload dashboard.php
exit;
?>
