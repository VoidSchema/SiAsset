<?php
// Controller: bast/approval
// Query BAST spesifik untuk user yang sedang login (sebagai Penyerah, Penerima, atau Pembuat)

$session_role = $_SESSION['role'] ?? '';
$session_id = $_SESSION['id_pegawai'] ?? 0;

// Base query dipaksa filter berdasar id_pegawai sesi saat ini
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
    WHERE (b.id_user_serah = ? OR b.id_user_terima = ? OR b.id_pegawai_petugas = ?)
      AND b.tipe_bast != 'Peminjaman'
    ORDER BY CASE WHEN b.status_bast = 'Menunggu' THEN 0 ELSE 1 END, b.id_bast DESC
";

$params = [$session_id, $session_id, $session_id];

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
        $stmtDetail = $pdo->prepare("SELECT COUNT(*) FROM bast_detail WHERE id_bast = ?");
        $stmtDetail->execute([$b['id_bast']]);
        
        $row['status_ref'] = $b['status_bast']; 
        $row['nama_pihak'] = ($b['nama_serah'] ?? '-') . ' ➔ ' . ($b['nama_terima'] ?? '-');
        $row['jumlah_aset'] = $stmtDetail->fetchColumn();
    }

    // Identifikasi aksi apa yang perlu dilakukan user ini
    $action_needed = false;
    $row['action_label'] = '';
    
    $role_serah_label = match($b['tipe_bast']) {
        'Peminjaman' => 'Pemberi',
        'Penghapusan' => 'Eksekutor',
        default => 'Penyerah'
    };
    
    $role_terima_label = match($b['tipe_bast']) {
        'Peminjaman' => 'Peminjam',
        'Penghapusan' => 'Penyetuju',
        default => 'Penerima'
    };
    
    if ($b['status_bast'] === 'Menunggu') {
        if ($b['id_user_serah'] == $session_id && empty($b['tgl_approve_serah'])) {
            $action_needed = true;
            $row['action_label'] = "Approve ($role_serah_label)";
        } elseif ($b['id_user_terima'] == $session_id && empty($b['tgl_approve_terima'])) {
            $action_needed = true;
            $row['action_label'] = "Approve ($role_terima_label)";
        }
    }
    $row['action_needed'] = $action_needed;
    
    $bast_list[] = $row;
}

$menunggu_count = count(array_filter($bast_list, fn($b) => $b['action_needed'] === true));
?>
