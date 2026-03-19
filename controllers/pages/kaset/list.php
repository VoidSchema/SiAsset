<?php
// Controller: kaset/list
$stmt = $pdo->query("
    SELECT a.*, k.nama_kategori, l.nama_lokasi 
    FROM aset a
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    ORDER BY a.id_aset DESC
");
$assets = $stmt->fetchAll();

// Statistics calculation
$total_aset = count($assets);
$tersedia_aset = 0;
$dipinjam_aset = 0;
$maintenance_aset = 0;
$rusak_aset = 0; 
$total_nilai = 0;

foreach ($assets as $a) {
    // Hitung status
    if ($a['status_aset'] === 'Tersedia') $tersedia_aset++;
    if ($a['status_aset'] === 'Dipinjam') $dipinjam_aset++;
    if ($a['status_aset'] === 'Maintenance') $maintenance_aset++;
    
    // Hitung kondisi rusak
    if (in_array($a['kondisi_aset'], ['Rusak Ringan', 'Rusak Berat'])) {
        $rusak_aset++;
    }
    
    // Total Nilai
    $total_nilai += (float)$a['harga_perolehan'];
}
?>
