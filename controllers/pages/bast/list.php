<?php
// Controller: bast/list
// Query BAST (Berita Acara Serah Terima) - berdasarkan transaksi peminjaman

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
    GROUP BY p.id_pinjam
    ORDER BY p.id_pinjam DESC
");
$bast_list = $stmt->fetchAll();

// Ambil data pegawai untuk form tambah
$stmt_pegawai = $pdo->query("SELECT id_pegawai, nama_lengkap FROM pegawai WHERE status_pegawai = 'Aktif' ORDER BY nama_lengkap ASC");
$pegawai_list = $stmt_pegawai->fetchAll();

// Ambil data aset tersedia untuk form tambah
$stmt_aset = $pdo->query("SELECT id_aset, kode_aset, nama_aset FROM aset WHERE status_aset = 'Tersedia' ORDER BY nama_aset ASC");
$aset_tersedia = $stmt_aset->fetchAll();

// Hitung statistik
$total_bast = count($bast_list);
$bast_aktif = count(array_filter($bast_list, fn($b) => $b['status_peminjaman'] === 'Aktif'));
$bast_proses = count(array_filter($bast_list, fn($b) => $b['status_peminjaman'] === 'Proses'));
$bast_kembali = count(array_filter($bast_list, fn($b) => $b['status_peminjaman'] === 'Kembali'));
?>
