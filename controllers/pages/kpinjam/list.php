<?php
// Controller: kpinjam/list
// Query semua data peminjaman aset

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && isset($_POST['id_pinjam'])) {
    $id_pinjam = $_POST['id_pinjam'];
    $new_status = $_POST['new_status'];
    
    try {
        $stmtUpdate = $pdo->prepare("UPDATE peminjaman SET status_peminjaman = ? WHERE id_pinjam = ?");
        $stmtUpdate->execute([$new_status, $id_pinjam]);

        header("Location: index.php?pg=kpinjam&fl=list&status=success&msg=Peminjaman berhasil disetujui");
        exit;
    } catch (PDOException $e) {
        header("Location: index.php?pg=kpinjam&fl=list&status=error&msg=" . urlencode($e->getMessage()));
        exit;
    }
}

$stmt = $pdo->query("
    SELECT 
        p.id_pinjam,
        p.tgl_pinjam,
        p.tgl_kembali_rencana,
        p.status_peminjaman,
        p.catatan,
        peminjam.nama_lengkap AS nama_peminjam,
        pemberi.nama_lengkap AS nama_pemberi,
        COUNT(pd.id_detail_pinjam) AS jumlah_aset
    FROM peminjaman p
    LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
    LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
    LEFT JOIN peminjaman_detail pd ON p.id_pinjam = pd.id_pinjam
    GROUP BY p.id_pinjam
    ORDER BY p.id_pinjam DESC
");
$pinjam_list = $stmt->fetchAll();

// Hitung statistik
$total_pinjam = count($pinjam_list);
$pinjam_aktif = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Aktif'));
$pinjam_proses = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Proses'));
$pinjam_kembali = count(array_filter($pinjam_list, fn($b) => $b['status_peminjaman'] === 'Kembali'));
?>
