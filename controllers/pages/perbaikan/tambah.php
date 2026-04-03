<?php
// Controller: perbaikan/tambah

if (!in_array(strtolower($_SESSION['role'] ?? ''), ['teknisi', 'admin'])) {
    $_SESSION['error'] = "Akses ditolak: Hanya teknisi atau admin yang dapat menambah data perbaikan.";
    echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_aset = $_POST['id_aset'] ?? null;
    $id_pegawai_pj = $_POST['id_pegawai_pj'] ?? null;
    $tgl_mulai = $_POST['tgl_mulai'] ?? null;
    $biaya = $_POST['biaya'] ?? 0;
    $keterangan_kerusakan = $_POST['keterangan_kerusakan'] ?? '';

    if ($id_aset && $id_pegawai_pj && $tgl_mulai) {
        $pdo->beginTransaction();
        try {
            // Insert maintenance record
            $stmt = $pdo->prepare("INSERT INTO maintenance_aset (id_aset, id_pegawai_pj, tgl_mulai, biaya, keterangan_kerusakan, status_maintenance) VALUES (?, ?, ?, ?, ?, 'Dalam Perbaikan')");
            $stmt->execute([$id_aset, $id_pegawai_pj, $tgl_mulai, $biaya, $keterangan_kerusakan]);

            // Update aset status to 'Maintenance'
            $stmt_aset = $pdo->prepare("UPDATE aset SET status_aset = 'Maintenance' WHERE id_aset = ?");
            $stmt_aset->execute([$id_aset]);

            $pdo->commit();
            
            $_SESSION['success'] = "Data perbaikan berhasil ditambahkan.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Gagal menambahkan data perbaikan: " . $e->getMessage();
        }
    }
}
echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
exit;
?>
