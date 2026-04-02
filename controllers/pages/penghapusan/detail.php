<?php
// Controller: penghapusan/detail
// Ambil detail penghapusan lengkap (mirror kpinjam/detail)

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=penghapusan&fl=list');
    exit;
}

// Ambil header penghapusan
$stmt = $pdo->prepare("
    SELECT 
        h.id_hapus,
        h.no_bast_penghapusan,
        h.tgl_penghapusan,
        h.alasan_umum,
        h.status_penghapusan,
        h.id_pegawai_eksekutor,
        h.id_pegawai_penyetuju,
        eksekutor.nama_lengkap AS nama_eksekutor,
        eksekutor.no_hp AS hp_eksekutor,
        penyetuju.nama_lengkap AS nama_penyetuju,
        penyetuju.no_hp AS hp_penyetuju
    FROM penghapusan_aset h
    LEFT JOIN pegawai eksekutor ON h.id_pegawai_eksekutor = eksekutor.id_pegawai
    LEFT JOIN pegawai penyetuju ON h.id_pegawai_penyetuju = penyetuju.id_pegawai
    WHERE h.id_hapus = ?
");
$stmt->execute([$id]);
$hapus = $stmt->fetch();

if (!$hapus) {
    header('Location: index.php?pg=penghapusan&fl=list');
    exit;
}

// Ambil detail aset yang dihapus
$stmtDetail = $pdo->prepare("
    SELECT 
        hd.id_detail_hapus,
        hd.kondisi_akhir,
        hd.catatan_detail,
        a.id_aset,
        a.kode_aset,
        a.nama_aset,
        a.img,
        a.status_aset,
        a.kondisi_aset,
        a.harga_perolehan,
        k.nama_kategori,
        l.nama_lokasi
    FROM penghapusan_detail hd
    LEFT JOIN aset a ON hd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE hd.id_hapus = ?
");
$stmtDetail->execute([$id]);
$hapus_items = $stmtDetail->fetchAll();

// Handle update status via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['new_status'];
    $id_penyetuju = $_SESSION['id_pegawai'] ?? null;
    
    try {
        $pdo->beginTransaction();

        $stmtUpdate = $pdo->prepare("UPDATE penghapusan_aset SET status_penghapusan = ?, id_pegawai_penyetuju = ? WHERE id_hapus = ?");
        $stmtUpdate->execute([$new_status, $id_penyetuju, $id]);

        // Jika disetujui, update status aset dan auto-generate BAST
        if ($new_status === 'Disetujui') {
            // Update status aset menjadi 'Dihapuskan' dan is_active = FALSE
            foreach ($hapus_items as $item) {
                $stmtAset = $pdo->prepare("UPDATE aset SET status_aset = 'Dihapuskan', is_active = FALSE WHERE id_aset = ?");
                $stmtAset->execute([$item['id_aset']]);
            }

            // Cek apakah BAST sudah pernah dibuat untuk penghapusan ini
            $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM bast WHERE tipe_bast = 'Penghapusan' AND id_referensi = ?");
            $stmtCek->execute([$id]);
            if ($stmtCek->fetchColumn() == 0) {
                // Generate nomor BAST sequential: BAST/YYYY/MM/NNN
                $bulan = date('Y/m');
                $stmtSeq = $pdo->prepare("SELECT COUNT(*) FROM bast WHERE no_bast LIKE ?");
                $stmtSeq->execute(["BAST/$bulan/%"]);
                $seq = $stmtSeq->fetchColumn() + 1;
                $no_bast = "BAST/$bulan/" . str_pad($seq, 3, '0', STR_PAD_LEFT);

                $id_petugas = $id_penyetuju;
                $id_serah = $hapus['id_pegawai_eksekutor'] ?? null;
                $id_terima = $hapus['id_pegawai_penyetuju'] ?? null; // using updated db info or session

                $stmtBast = $pdo->prepare("
                    INSERT INTO bast (no_bast, tipe_bast, id_referensi, id_pegawai_petugas, id_user_serah, id_user_terima, catatan_kondisi, status_bast, tgl_approve_serah, tgl_approve_terima)
                    VALUES (?, 'Penghapusan', ?, ?, ?, ?, ?, 'Disetujui', NOW(), NOW())
                ");
                $stmtBast->execute([$no_bast, $id, $id_petugas, $id_serah, $id_terima, 'BAST otomatis — penghapusan disetujui']);
            }
        }

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: index.php?pg=penghapusan&fl=detail&id=$id&status=error&msg=" . urlencode($e->getMessage()));
        exit;
    }

    header("Location: index.php?pg=penghapusan&fl=detail&id=$id&status=success&msg=Status berhasil diperbarui");
    exit;
}
?>
