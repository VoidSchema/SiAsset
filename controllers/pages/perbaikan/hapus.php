<?php
// Controller: perbaikan/hapus

$id = $_GET['id'] ?? null;

if ($id) {
    $pdo->beginTransaction();
    try {
        // Get the aset id and current status of maintenance
        $stmt_cek = $pdo->prepare("SELECT id_aset, status_maintenance FROM maintenance_aset WHERE id_maintenance = ?");
        $stmt_cek->execute([$id]);
        $m_aset = $stmt_cek->fetch();

        if ($m_aset) {
            // Delete maintenance record
            $stmt_hapus = $pdo->prepare("DELETE FROM maintenance_aset WHERE id_maintenance = ?");
            $stmt_hapus->execute([$id]);

            // If it was still 'Dalam Perbaikan', revert aset status to 'Tersedia'
            // We assume if it's 'Selesai', it's already 'Tersedia'.
            if ($m_aset['status_maintenance'] === 'Dalam Perbaikan') {
                $stmt_upd = $pdo->prepare("UPDATE aset SET status_aset = 'Tersedia' WHERE id_aset = ?");
                $stmt_upd->execute([$m_aset['id_aset']]);
            }
        }
        $pdo->commit();
        $_SESSION['success'] = "Data perbaikan berhasil dihapus.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal menghapus data perbaikan: " . $e->getMessage();
    }
}

echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
exit;
?>
