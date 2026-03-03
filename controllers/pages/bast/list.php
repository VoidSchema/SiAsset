<?php
// Controller: bast/list
$query = "
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.status_peminjaman,
        p.catatan,
        peg_peminjam.nama_lengkap AS nama_peminjam,
        peg_peminjam.no_hp AS hp_peminjam,
        peg_peminjam.email AS email_peminjam,
        peg_pemberi.nama_lengkap AS nama_penyerah
    FROM peminjaman p
    LEFT JOIN pegawai peg_peminjam ON p.id_pegawai_peminjam = peg_peminjam.id_pegawai
    LEFT JOIN pegawai peg_pemberi ON p.id_pegawai_pemberi = peg_pemberi.id_pegawai
    ORDER BY p.tgl_pinjam DESC
";

$stmt = $pdo->query($query);
$bast = $stmt->fetchAll();
?>
