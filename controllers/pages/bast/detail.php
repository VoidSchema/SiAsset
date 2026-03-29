<?php
// Controller: bast/detail
// Detail arsip BAST (read-only — aksi status dilakukan di KPinjam)

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=bast&fl=list');
    exit;
}

// Ambil header peminjaman
$stmt = $pdo->prepare("
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.tgl_kembali_rencana,
        p.status_peminjaman,
        p.catatan,
        peminjam.nama_lengkap AS nama_peminjam,
        peminjam.no_hp AS hp_peminjam,
        peminjam.alamat AS alamat_peminjam,
        pemberi.nama_lengkap AS nama_pemberi,
        pemberi.no_hp AS hp_pemberi
    FROM peminjaman p
    LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
    LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
    WHERE p.id_pinjam = ?
");
$stmt->execute([$id]);
$bast = $stmt->fetch();

if (!$bast) {
    header('Location: index.php?pg=bast&fl=list');
    exit;
}

// Ambil detail aset yang dipinjam
$stmtDetail = $pdo->prepare("
    SELECT 
        pd.id_detail_pinjam,
        pd.tgl_kembali_aktual,
        pd.kondisi_saat_kembali,
        a.id_aset,
        a.kode_aset,
        a.nama_aset,
        a.img,
        a.status_aset,
        a.kondisi_aset,
        a.harga_perolehan,
        k.nama_kategori,
        l.nama_lokasi
    FROM peminjaman_detail pd
    LEFT JOIN aset a ON pd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE pd.id_pinjam = ?
");
$stmtDetail->execute([$id]);
$bast_items = $stmtDetail->fetchAll();
?>
