<?php
// Controller: perbaikan/selesai

if (strtolower($_SESSION['role'] ?? '') !== 'admin') {
    $_SESSION['error'] = "Akses ditolak: Hanya admin yang dapat menyelesaikan perbaikan.";
    echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
    exit;
}

$id = $_GET['id'] ?? null;

if ($id) {
    $pdo->beginTransaction();
    try {
        $stmt_cek = $pdo->prepare("SELECT id_aset, status_maintenance FROM maintenance_aset WHERE id_maintenance = ?");
        $stmt_cek->execute([$id]);
        $m_aset = $stmt_cek->fetch();

        if ($m_aset && $m_aset['status_maintenance'] === 'Dalam Perbaikan') {
            $tgl_selesai = date('Y-m-d');
            
            // Update maintenance record
            $stmt_upd_m = $pdo->prepare("UPDATE maintenance_aset SET status_maintenance = 'Selesai', tgl_selesai = ? WHERE id_maintenance = ?");
            $stmt_upd_m->execute([$tgl_selesai, $id]);

            // Update aset status back to 'Tersedia' dan kondisi menjadi 'Baik'
            $stmt_upd_a = $pdo->prepare("UPDATE aset SET status_aset = 'Tersedia', kondisi_aset = 'Baik' WHERE id_aset = ?");
            $stmt_upd_a->execute([$m_aset['id_aset']]);
            
            $pdo->commit();
            $_SESSION['success'] = "Perbaikan berhasil diselesaikan.";
        } else {
            $pdo->rollBack();
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal menyelesaikan perbaikan: " . $e->getMessage();
    }
}

echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
exit;
?>
