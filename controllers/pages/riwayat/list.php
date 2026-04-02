<?php
// Controller: riwayat/list
// Query semua data peminjaman aset untuk user yang sedang login

$id_user = $_SESSION['id_pegawai'] ?? null;

if (!$id_user) {
    die("Akses ditolak. Anda belum login.");
}

$stmt = $pdo->prepare("
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.tgl_kembali_rencana,
        p.status_peminjaman,
        p.catatan,
        peminjam.nama_lengkap AS nama_peminjam,
        pemberi.nama_lengkap AS nama_pemberi,
        COUNT(pd.id_detail_pinjam) AS jumlah_aset
    FROM peminjaman p
    LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
    LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
    LEFT JOIN peminjaman_detail pd ON p.id_pinjam = pd.id_pinjam
    WHERE p.id_pegawai_peminjam = :id_user
    GROUP BY p.id_pinjam
    ORDER BY p.id_pinjam DESC
");
$stmt->execute(['id_user' => $id_user]);
$pinjam_list = $stmt->fetchAll();

// Hitung statistik
$total_pinjam = count($pinjam_list);
$pinjam_aktif = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Aktif'));
$pinjam_proses = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Proses'));
$pinjam_kembali = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Kembali'));
?>
