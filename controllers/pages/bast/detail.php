<?php
// Controller: bast/detail
// Detail dokumen BAST — dinamis berdasarkan tipe_bast

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=bast&fl=list');
    exit;
}

// Proses Approval jika ada POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'approve') {
    $role_as = $_POST['role_as'] ?? '';
    
    // Cek role yang melakukan approve
    if ($role_as === 'serah') {
        $stmt_update = $pdo->prepare("UPDATE bast SET tgl_approve_serah = NOW() WHERE id_bast = ?");
        $stmt_update->execute([$id]);
    } elseif ($role_as === 'terima') {
        $stmt_update = $pdo->prepare("UPDATE bast SET tgl_approve_terima = NOW() WHERE id_bast = ?");
        $stmt_update->execute([$id]);
    }
    
    // Cek apakah keduanya sudah approve, lalu ubah status
    $stmt_check = $pdo->prepare("SELECT tipe_bast, tgl_approve_serah, tgl_approve_terima FROM bast WHERE id_bast = ?");
    $stmt_check->execute([$id]);
    $check = $stmt_check->fetch();
    
    if (!empty($check['tgl_approve_serah']) && !empty($check['tgl_approve_terima'])) {
        $stmt_finalize = $pdo->prepare("UPDATE bast SET status_bast = 'Disetujui' WHERE id_bast = ?");
        $stmt_finalize->execute([$id]);

        if ($check['tipe_bast'] === 'Penyerahan') {
            $stmt_aset_upd = $pdo->prepare("
                UPDATE aset 
                SET status_aset = 'Diserahkan'
                WHERE id_aset IN (SELECT id_aset FROM bast_detail WHERE id_bast = ?)
            ");
            $stmt_aset_upd->execute([$id]);
        }
    }
    // Refresh to see updates
    header("Location: index.php?pg=bast&fl=detail&id=$id");
    exit;
}

// Ambil data BAST
$stmt = $pdo->prepare("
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
        petugas.no_hp AS hp_petugas,
        user_serah.nama_lengkap AS nama_serah,
        user_serah.no_hp AS hp_serah,
        user_terima.nama_lengkap AS nama_terima,
        user_terima.no_hp AS hp_terima
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    LEFT JOIN pegawai user_serah ON b.id_user_serah = user_serah.id_pegawai
    LEFT JOIN pegawai user_terima ON b.id_user_terima = user_terima.id_pegawai
    WHERE b.id_bast = ?
");
$stmt->execute([$id]);
$bast = $stmt->fetch();

if (!$bast) {
    header('Location: index.php?pg=bast&fl=list');
    exit;
}

// Data spesifik berdasarkan tipe
$bast_ref = null;
$bast_items = [];

if ($bast['tipe_bast'] === 'Peminjaman') {
    // Ambil header peminjaman
    $stmtRef = $pdo->prepare("
        SELECT 
            p.id_pinjam,
            p.tgl_pinjam,
            p.tgl_kembali_rencana,
            p.status_peminjaman,
            p.catatan,
            peminjam.nama_lengkap AS nama_peminjam,
            peminjam.no_hp AS hp_peminjam,
            pemberi.nama_lengkap AS nama_pemberi,
            pemberi.no_hp AS hp_pemberi
        FROM peminjaman p
        LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
        LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
        WHERE p.id_pinjam = ?
    ");
    $stmtRef->execute([$bast['id_referensi']]);
    $bast_ref = $stmtRef->fetch();

    // Ambil detail aset
    $stmtDetail = $pdo->prepare("
        SELECT 
            pd.id_detail_pinjam,
            pd.tgl_kembali_aktual,
            pd.kondisi_saat_kembali,
            a.id_aset, a.kode_aset, a.nama_aset, a.img,
            a.status_aset, a.kondisi_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM peminjaman_detail pd
        LEFT JOIN aset a ON pd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE pd.id_pinjam = ?
    ");
    $stmtDetail->execute([$bast['id_referensi']]);
    $bast_items = $stmtDetail->fetchAll();

} elseif ($bast['tipe_bast'] === 'Penghapusan') {
    // Ambil header penghapusan
    $stmtRef = $pdo->prepare("
        SELECT 
            h.id_hapus,
            h.no_bast_penghapusan,
            h.tgl_penghapusan,
            h.alasan_umum,
            h.status_penghapusan,
            eksekutor.nama_lengkap AS nama_eksekutor,
            eksekutor.no_hp AS hp_eksekutor,
            penyetuju.nama_lengkap AS nama_penyetuju,
            penyetuju.no_hp AS hp_penyetuju
        FROM penghapusan_aset h
        LEFT JOIN pegawai eksekutor ON h.id_pegawai_eksekutor = eksekutor.id_pegawai
        LEFT JOIN pegawai penyetuju ON h.id_pegawai_penyetuju = penyetuju.id_pegawai
        WHERE h.id_hapus = ?
    ");
    $stmtRef->execute([$bast['id_referensi']]);
    $bast_ref = $stmtRef->fetch();

    // Ambil detail aset
    $stmtDetail = $pdo->prepare("
        SELECT 
            hd.id_detail_hapus,
            hd.kondisi_akhir,
            hd.catatan_detail,
            a.id_aset, a.kode_aset, a.nama_aset, a.img,
            a.status_aset, a.kondisi_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM penghapusan_detail hd
        LEFT JOIN aset a ON hd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE hd.id_hapus = ?
    ");
    $stmtDetail->execute([$bast['id_referensi']]);
    $bast_items = $stmtDetail->fetchAll();
    
} elseif ($bast['tipe_bast'] === 'Penyerahan') {
    // Ambil detail aset dari bast_detail
    $stmtDetail = $pdo->prepare("
        SELECT 
            bd.id_detail_bast,
            bd.kondisi_aset_saat_ini AS kondisi_aset,
            a.id_aset, a.kode_aset, a.nama_aset, a.img,
            a.status_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM bast_detail bd
        LEFT JOIN aset a ON bd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE bd.id_bast = ?
    ");
    $stmtDetail->execute([$id]);
    $bast_items = $stmtDetail->fetchAll();
}
?>
