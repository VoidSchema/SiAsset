<?php
// Controller: penghapusan/hapus
// Hapus pengajuan penghapusan dan kembalikan status aset jika sudah disetujui

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $pdo->beginTransaction();

        // Cek status penghapusan
        $stmtCheck = $pdo->prepare("SELECT status_penghapusan FROM penghapusan_aset WHERE id_hapus = ?");
        $stmtCheck->execute([$id]);
        $status = $stmtCheck->fetchColumn();

        // Jika sudah disetujui, kembalikan status aset
        if ($status === 'Disetujui') {
            $stmtDetail = $pdo->prepare("SELECT id_aset FROM penghapusan_detail WHERE id_hapus = ?");
            $stmtDetail->execute([$id]);
            $aset_ids = $stmtDetail->fetchAll(PDO::FETCH_COLUMN);

            $stmtRestore = $pdo->prepare("UPDATE aset SET status_aset = 'Tersedia', is_active = TRUE WHERE id_aset = ?");
            foreach ($aset_ids as $id_aset) {
                $stmtRestore->execute([$id_aset]);
            }
        }

        // Hapus detail (CASCADE dari FK, tapi manual juga aman)
        $stmtHapusDetail = $pdo->prepare("DELETE FROM penghapusan_detail WHERE id_hapus = ?");
        $stmtHapusDetail->execute([$id]);

        // Hapus header
        $stmtHapus = $pdo->prepare("DELETE FROM penghapusan_aset WHERE id_hapus = ?");
        $stmtHapus->execute([$id]);

        $pdo->commit();

        header('Location: index.php?pg=penghapusan&fl=list&status=success&msg=Penghapusan berhasil dihapus');
        exit;

    } catch (PDOException $e) {
        $pdo->rollBack();
        header('Location: index.php?pg=penghapusan&fl=list&status=error&msg=' . urlencode($e->getMessage()));
        exit;
    }
}

header('Location: index.php?pg=penghapusan&fl=list');
exit;
?>
