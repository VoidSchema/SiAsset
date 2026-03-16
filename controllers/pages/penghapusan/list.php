<?php
// Controller: penghapusan/list
// Query Penghapusan Aset (Disposal)

$stmt = $pdo->query("
    SELECT 
        h.id_hapus,
        h.tgl_penghapusan,
        h.alasan_penghapusan,
        h.metode_penghapusan,
        a.kode_aset,
        a.nama_aset,
        a.img,
        a.harga_perolehan,
        k.nama_kategori,
        l.nama_lokasi,
        p.nama_lengkap AS nama_eksekutor
    FROM penghapusan_aset h
    LEFT JOIN aset a ON h.id_aset = a.id_aset
    LEFT JOIN pegawai p ON h.id_pegawai_eksekutor = p.id_pegawai
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    ORDER BY h.id_hapus DESC
");
$penghapusan_list = $stmt->fetchAll();

// Ambil aset yang bisa dihapus (status Rusak Berat atau Maintenance)
$stmt_aset = $pdo->query("SELECT id_aset, kode_aset, nama_aset FROM aset WHERE status_aset != 'Dihapuskan' ORDER BY nama_aset ASC");
$aset_hapus = $stmt_aset->fetchAll();

// Ambil pegawai aktif
$stmt_pegawai = $pdo->query("SELECT id_pegawai, nama_lengkap FROM pegawai WHERE status_pegawai = 'Aktif' ORDER BY nama_lengkap ASC");
$pegawai_list = $stmt_pegawai->fetchAll();

// Statistik
$total_penghapusan = count($penghapusan_list);
$total_nilai = array_sum(array_column($penghapusan_list, 'harga_perolehan'));
?>
