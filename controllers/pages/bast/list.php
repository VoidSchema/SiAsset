<?php
// Controller: bast/list
// Query BAST dari tabel bast — menampilkan Peminjaman, Penghapusan, dan Penyerahan (Manual)

$session_role = $_SESSION['role'] ?? '';
$session_id = $_SESSION['id_pegawai'] ?? 0;
$is_admin = stripos($session_role, 'Admin') !== false;
$is_teknisi = stripos($session_role, 'Teknisi') !== false;
$is_pegawai = (stripos($session_role, 'Pegawai') !== false || stripos($session_role, 'Staff') !== false || stripos($session_role, 'User') !== false);

if (($is_pegawai || $is_teknisi) && !$is_admin) {
    echo "<script>alert('Akses Ditolak: Role Anda tidak memiliki izin mengakses halaman ini.'); window.location.href='index.php?pg=';</script>";
    exit;
}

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
    WHERE b.tipe_bast = 'Penyerahan'
";

$params = [];
if (!$is_admin) {
    // If not admin, only show BASTs where they are involved or they created it
    $query .= " AND (b.id_user_serah = ? OR b.id_user_terima = ? OR b.id_pegawai_petugas = ?)";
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

    if ($b['tipe_bast'] === 'Penyerahan') {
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
?>
