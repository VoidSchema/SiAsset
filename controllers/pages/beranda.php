<?php
// Controller: beranda
// Mengambil data metrik dan statistik riil dari database

// 1. Total Seluruh Aset
$stmtAset = $pdo->query("SELECT COUNT(*) FROM aset WHERE is_active = TRUE");
$total_aset = $stmtAset->fetchColumn();

// 2. Aset Dipinjam
$stmtDipinjam = $pdo->query("SELECT COUNT(*) FROM aset WHERE status_aset = 'Dipinjam' AND is_active = TRUE");
$aset_dipinjam = $stmtDipinjam->fetchColumn();

// 3. Nilai Kapitalisasi Aset
$stmtNilai = $pdo->query("SELECT SUM(harga_perolehan) FROM aset WHERE is_active = TRUE AND status_aset != 'Dihapuskan'");
$total_nilai = $stmtNilai->fetchColumn();

// 4. Kesehatan Aset (Persentase Baik vs Total)
$stmtSehat = $pdo->query("SELECT COUNT(*) FROM aset WHERE is_active = TRUE AND kondisi_aset IN ('Sangat Baik', 'Baik')");
$aset_sehat = $stmtSehat->fetchColumn();
$persentase_sehat = $total_aset > 0 ? round(($aset_sehat / $total_aset) * 100, 1) : 0;

// Breakdown Kondisi Aset
$stmtKondisi = $pdo->query("
    SELECT kondisi_aset, COUNT(*) as jumlah 
    FROM aset 
    WHERE is_active = TRUE 
    GROUP BY kondisi_aset
");
$kondisi_raw = $stmtKondisi->fetchAll();
$kondisi_dist = [
    'Sangat Baik' => 0,
    'Baik' => 0,
    'Rusak Ringan' => 0,
    'Rusak Berat' => 0
];
foreach ($kondisi_raw as $k) {
    if (isset($kondisi_dist[$k['kondisi_aset']])) {
        $kondisi_dist[$k['kondisi_aset']] = $k['jumlah'];
    }
}

// 5. Tabel BAST Terbaru (5 Transaksi terakhir)
$stmtBastLatest = $pdo->query("
    SELECT 
        b.id_bast,
        b.no_bast,
        b.tipe_bast,
        b.tgl_dibuat,
        b.status_bast,
        petugas.nama_lengkap AS nama_petugas
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    ORDER BY b.tgl_dibuat DESC
    LIMIT 5
");
$bast_latest = $stmtBastLatest->fetchAll();

// 6. Timeline Event Terakhir (Kombinasi Peminjaman & Penghapusan terbaru)
// Mengambil 4 pengajuan terbaru
$stmtEvents = $pdo->query("
    (SELECT 'Peminjaman' as tipe, p.id_pinjam as id, p.tgl_pinjam as tgl, pem.nama_lengkap as aktor, p.status_peminjaman as status 
     FROM peminjaman p 
     LEFT JOIN pegawai pem ON p.id_pegawai_peminjam = pem.id_pegawai)
    UNION
    (SELECT 'Penghapusan' as tipe, h.id_hapus as id, h.tgl_penghapusan as tgl, eks.nama_lengkap as aktor, h.status_penghapusan as status 
     FROM penghapusan_aset h 
     LEFT JOIN pegawai eks ON h.id_pegawai_eksekutor = eks.id_pegawai)
    ORDER BY tgl DESC
    LIMIT 4
");
$recent_events = $stmtEvents->fetchAll();
?>
