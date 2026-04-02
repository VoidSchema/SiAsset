<?php
// Controller: beranda
// Mengambil data metrik dan statistik riil dari database

// Temporary Fix: Otomatis setujui BAST Penghapusan yang masih 'Menunggu' dari sebelum update
$pdo->exec("UPDATE bast SET status_bast = 'Disetujui', tgl_approve_serah = NOW(), tgl_approve_terima = NOW() WHERE tipe_bast = 'Penghapusan' AND status_bast = 'Menunggu'");

// 1. Total Seluruh Aset Fisik
$stmtAset = $pdo->query("SELECT COUNT(*) FROM aset WHERE is_active = TRUE AND status_aset != 'Dihapuskan'");
$total_aset = $stmtAset->fetchColumn();

// 2. Aset Dipinjam Aktif
$stmtDipinjam = $pdo->query("SELECT COUNT(*) FROM aset WHERE status_aset = 'Dipinjam' AND is_active = TRUE");
$aset_dipinjam = $stmtDipinjam->fetchColumn();

// 3. Nilai Kapitalisasi Aset (Harga Perolehan)
$stmtNilai = $pdo->query("SELECT SUM(harga_perolehan) FROM aset WHERE is_active = TRUE AND status_aset != 'Dihapuskan'");
$total_nilai = $stmtNilai->fetchColumn() ?: 0;

// 4. Biaya Perbaikan (Maintenance Cost) - Menggantikan persentase kesehatan
$stmtRepair = $pdo->query("SELECT SUM(biaya) FROM maintenance_aset WHERE status_maintenance = 'Selesai'");
$total_repair_cost = $stmtRepair->fetchColumn() ?: 0;

// ================= CHART DATA =================

// Data 1: Distribusi Status Aset untuk Doughnut Chart
$stmtStatus = $pdo->query("
    SELECT status_aset, COUNT(*) as jumlah 
    FROM aset 
    WHERE is_active = TRUE 
    GROUP BY status_aset
");
$status_dist = $stmtStatus->fetchAll(PDO::FETCH_KEY_PAIR);

// Data 2: Nilai Aset per Kategori (Top 5) untuk Bar Chart
$stmtKategori = $pdo->query("
    SELECT k.nama_kategori, SUM(a.harga_perolehan) as total_nilai
    FROM aset a
    JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    WHERE a.is_active = TRUE AND a.status_aset != 'Dihapuskan'
    GROUP BY k.id_kategori
    ORDER BY total_nilai DESC
    LIMIT 5
");
$kategori_chart = $stmtKategori->fetchAll();

// ================= TRANSACTION LISTS =================

// List 1: BAST Terbaru (Limit 4)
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
    LIMIT 4
");
$bast_latest = $stmtBastLatest->fetchAll();

// List 2: Perbaikan Berjalan (WIP)
$stmtMaintenance = $pdo->query("
    SELECT 
        m.id_maintenance,
        m.tgl_mulai,
        m.keterangan_kerusakan,
        a.kode_aset,
        a.nama_aset
    FROM maintenance_aset m
    JOIN aset a ON m.id_aset = a.id_aset
    WHERE m.status_maintenance = 'Dalam Perbaikan'
    ORDER BY m.tgl_mulai ASC
    LIMIT 4
");
$maintenance_berjalan = $stmtMaintenance->fetchAll();
?>
