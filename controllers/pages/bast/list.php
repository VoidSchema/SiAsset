<?php
// Controller: bast/list
// Query BAST — hanya peminjaman yang sudah disetujui (Aktif / Kembali)

$stmt = $pdo->query("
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
    WHERE p.status_peminjaman IN ('Aktif', 'Kembali')
    GROUP BY p.id_pinjam
    ORDER BY p.id_pinjam DESC
");
$bast_list = $stmt->fetchAll();

// Hitung statistik
$total_bast = count($bast_list);
$bast_aktif = count(array_filter($bast_list, fn($b) => $b['status_peminjaman'] === 'Aktif'));
$bast_kembali = count(array_filter($bast_list, fn($b) => $b['status_peminjaman'] === 'Kembali'));
?>
