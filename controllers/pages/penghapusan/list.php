<?php
// Controller: penghapusan/list
// Query semua data penghapusan aset (header + detail count)

$stmt = $pdo->query("
    SELECT 
        h.id_hapus,
        h.no_bast_penghapusan,
        h.tgl_penghapusan,
        h.alasan_umum,
        h.status_penghapusan,
        eksekutor.nama_lengkap AS nama_eksekutor,
        penyetuju.nama_lengkap AS nama_penyetuju,
        COUNT(hd.id_detail_hapus) AS jumlah_aset
    FROM penghapusan_aset h
    LEFT JOIN pegawai eksekutor ON h.id_pegawai_eksekutor = eksekutor.id_pegawai
    LEFT JOIN pegawai penyetuju ON h.id_pegawai_penyetuju = penyetuju.id_pegawai
    LEFT JOIN penghapusan_detail hd ON h.id_hapus = hd.id_hapus
    GROUP BY h.id_hapus
    ORDER BY h.id_hapus DESC
");
$penghapusan_list = $stmt->fetchAll();

// Hitung statistik
$total_penghapusan = count($penghapusan_list);
$hapus_pengajuan = count(array_filter($penghapusan_list, fn($h) => $h['status_penghapusan'] === 'Pengajuan'));
$hapus_disetujui = count(array_filter($penghapusan_list, fn($h) => $h['status_penghapusan'] === 'Disetujui'));
$hapus_ditolak = count(array_filter($penghapusan_list, fn($h) => $h['status_penghapusan'] === 'Ditolak'));
?>
