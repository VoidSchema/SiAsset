<?php
// Controller: perbaikan/list
// Query Maintenance/Perbaikan Aset

$stmt = $pdo->query("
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
        l.nama_lokasi,
        p.nama_lengkap AS nama_teknisi
    FROM maintenance_aset m
    LEFT JOIN aset a ON m.id_aset = a.id_aset
    LEFT JOIN pegawai p ON m.id_pegawai_pj = p.id_pegawai
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    ORDER BY m.id_maintenance DESC
");
$perbaikan_list = $stmt->fetchAll();

// Ambil aset untuk form (hanya yang rusak dan belum dihapus/maintenance)
$stmt_aset = $pdo->query("
    SELECT id_aset, kode_aset, nama_aset 
    FROM aset 
    WHERE status_aset NOT IN ('Dihapuskan', 'Maintenance') 
      AND kondisi_aset IN ('Rusak Ringan', 'Rusak Berat') 
    ORDER BY nama_aset ASC
");
$aset_list = $stmt_aset->fetchAll();

// Ambil teknisi aktif (hanya yang role-nya Teknisi)
$stmt_pegawai = $pdo->query("
    SELECT p.id_pegawai, p.nama_lengkap 
    FROM pegawai p 
    JOIN roles r ON p.id_role = r.id_role 
    WHERE p.status_pegawai = 'Aktif' AND (r.nama_role = 'Teknisi' OR r.nama_role = 'teknisi')
    ORDER BY p.nama_lengkap ASC
");
$pegawai_list = $stmt_pegawai->fetchAll();

// Statistik
$total_perbaikan = count($perbaikan_list);
$perbaikan_aktif = count(array_filter($perbaikan_list, fn($m) => $m['status_maintenance'] === 'Dalam Perbaikan'));
$perbaikan_selesai = count(array_filter($perbaikan_list, fn($m) => $m['status_maintenance'] === 'Selesai'));
$perbaikan_gagal = count(array_filter($perbaikan_list, fn($m) => $m['status_maintenance'] === 'Gagal'));
$total_biaya = array_sum(array_column($perbaikan_list, 'biaya'));
?>
