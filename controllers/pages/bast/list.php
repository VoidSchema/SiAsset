<?php
// Controller: bast/list
// Query BAST dari tabel bast — menampilkan Peminjaman, Penghapusan, dan Penyerahan (Manual)

$session_role = $_SESSION['role'] ?? '';
$session_id = $_SESSION['id_pegawai'] ?? 0;
$is_admin = stripos($session_role, 'Admin') !== false;

// Base query
$query = "
    SELECT 
        b.id_bast,
        b.no_bast,
        b.tipe_bast,
        b.id_referensi,
        b.tgl_dibuat,
        b.catatan_kondisi,
        b.status_bast,
        b.id_user_serah,
        b.id_user_terima,
        b.tgl_approve_serah,
        b.tgl_approve_terima,
        petugas.nama_lengkap AS nama_petugas,
        user_serah.nama_lengkap AS nama_serah,
        user_terima.nama_lengkap AS nama_terima
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    LEFT JOIN pegawai user_serah ON b.id_user_serah = user_serah.id_pegawai
    LEFT JOIN pegawai user_terima ON b.id_user_terima = user_terima.id_pegawai
";

$params = [];
if (!$is_admin) {
    // If not admin, only show BASTs where they are involved or they created it (though usually admins create)
    $query .= " WHERE b.id_user_serah = ? OR b.id_user_terima = ? OR b.id_pegawai_petugas = ?";
    $params = [$session_id, $session_id, $session_id];
}
$query .= " ORDER BY b.id_bast DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bast_list_raw = $stmt->fetchAll();

// Enrich data berdasarkan tipe_bast
$bast_list = [];
foreach ($bast_list_raw as $b) {
    $row = $b;
    
    // Default placeholders
    $row['status_ref'] = $b['status_bast'] ?? 'Menunggu';
    $row['nama_pihak'] = '-';
    $row['jumlah_aset'] = 0;

    if ($b['tipe_bast'] === 'Peminjaman' && $b['id_referensi']) {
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
        if ($ref = $stmtRef->fetch()) {
            $row['status_ref'] = $ref['status_ref'] ?? '-';
            $row['nama_pihak'] = $ref['nama_pihak'] ?? '-';
            $row['jumlah_aset'] = $ref['jumlah_aset'] ?? 0;
        }
    } elseif ($b['tipe_bast'] === 'Penghapusan' && $b['id_referensi']) {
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
        if ($ref = $stmtRef->fetch()) {
            $row['status_ref'] = $ref['status_ref'] ?? '-';
            $row['nama_pihak'] = $ref['nama_pihak'] ?? '-';
            $row['jumlah_aset'] = $ref['jumlah_aset'] ?? 0;
        }
    } elseif ($b['tipe_bast'] === 'Penyerahan') {
        // Manual BASTs have their own details and approval status overrides ref status
        $stmtDetail = $pdo->prepare("SELECT COUNT(*) FROM bast_detail WHERE id_bast = ?");
        $stmtDetail->execute([$b['id_bast']]);
        
        $row['status_ref'] = $b['status_bast']; 
        $row['nama_pihak'] = ($b['nama_serah'] ?? '-') . ' ➔ ' . ($b['nama_terima'] ?? '-');
        $row['jumlah_aset'] = $stmtDetail->fetchColumn();
    }
    
    $bast_list[] = $row;
}

// Hitung statistik
$total_bast = count($bast_list);
$bast_peminjaman = count(array_filter($bast_list, fn($b) => $b['tipe_bast'] === 'Peminjaman'));
$bast_penghapusan = count(array_filter($bast_list, fn($b) => $b['tipe_bast'] === 'Penghapusan'));
$bast_penyerahan = count(array_filter($bast_list, fn($b) => $b['tipe_bast'] === 'Penyerahan'));
?>
