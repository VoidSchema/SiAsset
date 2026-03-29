<?php
// Controller: bast/list
// Query BAST dari tabel bast — menampilkan Peminjaman dan Penghapusan

$stmt = $pdo->query("
    SELECT 
        b.id_bast,
        b.no_bast,
        b.tipe_bast,
        b.id_referensi,
        b.tgl_dibuat,
        b.catatan_kondisi,
        petugas.nama_lengkap AS nama_petugas
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    ORDER BY b.id_bast DESC
");
$bast_list_raw = $stmt->fetchAll();

// Enrich data berdasarkan tipe_bast
$bast_list = [];
foreach ($bast_list_raw as $b) {
    $row = $b;
    
    if ($b['tipe_bast'] === 'Peminjaman') {
        // Ambil info peminjaman
        $stmtRef = $pdo->prepare("
            SELECT 
                p.status_peminjaman AS status_ref,
                peminjam.nama_lengkap AS nama_pihak,
                COUNT(pd.id_detail_pinjam) AS jumlah_aset
            FROM peminjaman p
            LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
            LEFT JOIN peminjaman_detail pd ON p.id_pinjam = pd.id_pinjam
            WHERE p.id_pinjam = ?
            GROUP BY p.id_pinjam
        ");
        $stmtRef->execute([$b['id_referensi']]);
        $ref = $stmtRef->fetch();
        
        $row['status_ref'] = $ref['status_ref'] ?? '-';
        $row['nama_pihak'] = $ref['nama_pihak'] ?? '-';
        $row['jumlah_aset'] = $ref['jumlah_aset'] ?? 0;
        
    } elseif ($b['tipe_bast'] === 'Penghapusan') {
        // Ambil info penghapusan
        $stmtRef = $pdo->prepare("
            SELECT 
                h.status_penghapusan AS status_ref,
                eksekutor.nama_lengkap AS nama_pihak,
                COUNT(hd.id_detail_hapus) AS jumlah_aset
            FROM penghapusan_aset h
            LEFT JOIN pegawai eksekutor ON h.id_pegawai_eksekutor = eksekutor.id_pegawai
            LEFT JOIN penghapusan_detail hd ON h.id_hapus = hd.id_hapus
            WHERE h.id_hapus = ?
            GROUP BY h.id_hapus
        ");
        $stmtRef->execute([$b['id_referensi']]);
        $ref = $stmtRef->fetch();
        
        $row['status_ref'] = $ref['status_ref'] ?? '-';
        $row['nama_pihak'] = $ref['nama_pihak'] ?? '-';
        $row['jumlah_aset'] = $ref['jumlah_aset'] ?? 0;
    }
    
    $bast_list[] = $row;
}

// Hitung statistik
$total_bast = count($bast_list);
$bast_peminjaman = count(array_filter($bast_list, fn($b) => $b['tipe_bast'] === 'Peminjaman'));
$bast_penghapusan = count(array_filter($bast_list, fn($b) => $b['tipe_bast'] === 'Penghapusan'));
?>
