<?php
// Controller: bast/hapus
// Hapus BAST dan kembalikan status aset

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $pdo->beginTransaction();

        // Ambil semua aset yang dipinjam di BAST ini
        $stmtDetail = $pdo->prepare("SELECT id_aset FROM peminjaman_detail WHERE id_pinjam = ?");
        $stmtDetail->execute([$id]);
        $aset_ids = $stmtDetail->fetchAll(PDO::FETCH_COLUMN);

        // Kembalikan status aset ke 'Tersedia'
        $stmtRestore = $pdo->prepare("UPDATE aset SET status_aset = 'Tersedia' WHERE id_aset = ?");
        foreach ($aset_ids as $id_aset) {
            $stmtRestore->execute([$id_aset]);
        }

        // Hapus detail peminjaman
        $stmtHapusDetail = $pdo->prepare("DELETE FROM peminjaman_detail WHERE id_pinjam = ?");
        $stmtHapusDetail->execute([$id]);

        // Hapus header peminjaman
        $stmtHapus = $pdo->prepare("DELETE FROM peminjaman WHERE id_pinjam = ?");
        $stmtHapus->execute([$id]);

        $pdo->commit();

        header('Location: index.php?pg=bast&fl=list&status=success&msg=BAST berhasil dihapus');
        exit;

    } catch (PDOException $e) {
        $pdo->rollBack();
        header('Location: index.php?pg=bast&fl=list&status=error&msg=' . urlencode($e->getMessage()));
        exit;
    }
}

header('Location: index.php?pg=bast&fl=list');
exit;
?>
