<?php
// Controller: kpinjam/detail
// Ambil detail peminjaman lengkap

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=kpinjam&fl=list');
    exit;
}

// Ambil header peminjaman
$stmt = $pdo->prepare("
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.tgl_kembali_rencana,
        p.status_peminjaman,
        p.catatan,
        peminjam.nama_lengkap AS nama_peminjam,
        peminjam.no_hp AS hp_peminjam,
        peminjam.alamat AS alamat_peminjam,
        pemberi.nama_lengkap AS nama_pemberi,
        pemberi.no_hp AS hp_pemberi
    FROM peminjaman p
    LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
    LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
    WHERE p.id_pinjam = ?
");
$stmt->execute([$id]);
$pinjam = $stmt->fetch();

if (!$pinjam) {
    header('Location: index.php?pg=kpinjam&fl=list');
    exit;
}

// Ambil detail aset yang dipinjam
$stmtDetail = $pdo->prepare("
    SELECT 
        pd.id_detail_pinjam,
        pd.tgl_kembali_aktual,
        pd.kondisi_saat_kembali,
        a.id_aset,
        a.kode_aset,
        a.nama_aset,
        a.img,
        a.status_aset,
        a.kondisi_aset,
        a.harga_perolehan,
        k.nama_kategori,
        l.nama_lokasi
    FROM peminjaman_detail pd
    LEFT JOIN aset a ON pd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE pd.id_pinjam = ?
");
$stmtDetail->execute([$id]);
$pinjam_items = $stmtDetail->fetchAll();

// Handle update status via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['new_status'];
    
    try {
        $pdo->beginTransaction();

        $stmtUpdate = $pdo->prepare("UPDATE peminjaman SET status_peminjaman = ? WHERE id_pinjam = ?");
        $stmtUpdate->execute([$new_status, $id]);

        // Jika status menjadi 'Aktif', auto-generate BAST
        if ($new_status === 'Aktif') {
            // Cek apakah BAST sudah pernah dibuat untuk peminjaman ini
            $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM bast WHERE tipe_bast = 'Peminjaman' AND id_referensi = ?");
            $stmtCek->execute([$id]);
            if ($stmtCek->fetchColumn() == 0) {
                // Generate nomor BAST sequential: BAST/YYYY/MM/NNN
                $bulan = date('Y/m');
                $stmtSeq = $pdo->prepare("SELECT COUNT(*) FROM bast WHERE no_bast LIKE ?");
                $stmtSeq->execute(["BAST/$bulan/%"]);
                $seq = $stmtSeq->fetchColumn() + 1;
                $no_bast = "BAST/$bulan/" . str_pad($seq, 3, '0', STR_PAD_LEFT);

                $id_petugas = $_SESSION['id_pegawai'] ?? null;

                $stmtBast = $pdo->prepare("
                    INSERT INTO bast (no_bast, tipe_bast, id_referensi, id_pegawai_petugas, catatan_kondisi)
                    VALUES (?, 'Peminjaman', ?, ?, ?)
                ");
                $stmtBast->execute([$no_bast, $id, $id_petugas, 'BAST otomatis — peminjaman disetujui']);
            }
        }

        // Jika status menjadi 'Kembali', update status aset dan tanggal kembali
        if ($new_status === 'Kembali') {
            $stmtUpdateDetail = $pdo->prepare("UPDATE peminjaman_detail SET tgl_kembali_aktual = NOW() WHERE id_pinjam = ?");
            $stmtUpdateDetail->execute([$id]);

            foreach ($pinjam_items as $item) {
                $stmtAset = $pdo->prepare("UPDATE aset SET status_aset = 'Tersedia' WHERE id_aset = ?");
                $stmtAset->execute([$item['id_aset']]);
            }
        }

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: index.php?pg=kpinjam&fl=detail&id=$id&status=error&msg=" . urlencode($e->getMessage()));
        exit;
    }

    header("Location: index.php?pg=kpinjam&fl=detail&id=$id&status=success&msg=Status berhasil diperbarui");
    exit;
}
?>
