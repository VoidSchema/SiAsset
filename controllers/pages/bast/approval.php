<?php
// Controller: bast/approval
// Query BAST spesifik untuk user yang sedang login (sebagai Penyerah, Penerima, atau Pembuat)

$session_role = $_SESSION['role'] ?? '';
$session_id = $_SESSION['id_pegawai'] ?? 0;

// Proses Approve via Modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'approve') {
    $id_bast = $_POST['id_bast'] ?? 0;
    $role_as = $_POST['role_as'] ?? '';
    
    // Cek role yang melakukan approve
    if ($role_as === 'serah') {
        $stmt_update = $pdo->prepare("UPDATE bast SET tgl_approve_serah = NOW() WHERE id_bast = ?");
        $stmt_update->execute([$id_bast]);
    } elseif ($role_as === 'terima') {
        $stmt_update = $pdo->prepare("UPDATE bast SET tgl_approve_terima = NOW() WHERE id_bast = ?");
        $stmt_update->execute([$id_bast]);
    }
    
    // Cek apakah keduanya sudah approve, lalu ubah status
    $stmt_check = $pdo->prepare("SELECT tipe_bast, tgl_approve_serah, tgl_approve_terima FROM bast WHERE id_bast = ?");
    $stmt_check->execute([$id_bast]);
    $check = $stmt_check->fetch();
    
    if (!empty($check['tgl_approve_serah']) && !empty($check['tgl_approve_terima'])) {
        $stmt_finalize = $pdo->prepare("UPDATE bast SET status_bast = 'Disetujui' WHERE id_bast = ?");
        $stmt_finalize->execute([$id_bast]);

        if ($check['tipe_bast'] === 'Penyerahan') {
            $stmt_aset_upd = $pdo->prepare("
                UPDATE aset 
                SET status_aset = 'Diserahkan'
                WHERE id_aset IN (SELECT id_aset FROM bast_detail WHERE id_bast = ?)
            ");
            $stmt_aset_upd->execute([$id_bast]);
        }
    }
    // Refresh to see updates
    header("Location: index.php?pg=bast&fl=approval");
    exit;
}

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
      AND b.tipe_bast = 'Penyerahan'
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

    if ($b['tipe_bast'] === 'Penyerahan') {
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
            $row['role_as'] = 'serah';
        } elseif ($b['id_user_terima'] == $session_id && empty($b['tgl_approve_terima'])) {
            $action_needed = true;
            $row['action_label'] = "Approve ($role_terima_label)";
            $row['role_as'] = 'terima';
        }
    }
    $row['action_needed'] = $action_needed;
    
    $bast_list[] = $row;
}

$menunggu_count = count(array_filter($bast_list, fn($b) => $b['action_needed'] === true));
?>
