<?php
// Controller: perbaikan/detail

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
    exit;
}

$stmt = $pdo->prepare("
    SELECT 
        m.*,
        a.kode_aset, a.nama_aset, a.img, a.kondisi_aset, a.status_aset, a.harga_perolehan,
        k.nama_kategori, l.nama_lokasi,
        p.nama_lengkap AS nama_teknisi
    FROM maintenance_aset m
    LEFT JOIN aset a ON m.id_aset = a.id_aset
    LEFT JOIN pegawai p ON m.id_pegawai_pj = p.id_pegawai
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE m.id_maintenance = ?
");
$stmt->execute([$id]);
$perbaikan = $stmt->fetch();

if (!$perbaikan) {
    echo "<script>window.location='?pg=perbaikan&fl=list'</script>";
    exit;
}
?>
