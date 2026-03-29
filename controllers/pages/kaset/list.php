<?php
// Controller: kaset/list
// Mengambil data dari view_laporan_aset_lengkap (sudah JOIN kategori & lokasi, filter is_active = TRUE)
$stmt = $pdo->query("
    SELECT * FROM view_laporan_aset_lengkap
    ORDER BY id_aset DESC
");
$assets = $stmt->fetchAll();

// Statistics calculation
$total_aset = count($assets);
$tersedia_aset = 0;
$dipinjam_aset = 0;
$maintenance_aset = 0;
$rusak_aset = 0;

foreach ($assets as $a) {
    // Hitung status
    if ($a['status_aset'] === 'Tersedia') $tersedia_aset++;
    if ($a['status_aset'] === 'Dipinjam') $dipinjam_aset++;
    if ($a['status_aset'] === 'Maintenance') $maintenance_aset++;
    
    // Hitung kondisi rusak
    if (in_array($a['kondisi_aset'], ['Rusak Ringan', 'Rusak Berat'])) {
        $rusak_aset++;
    }
}
?>
