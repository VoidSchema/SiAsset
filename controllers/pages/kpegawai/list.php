<?php
// Controller: kpegawai/list
// Sekarang jauh lebih simpel tanpa JOIN manual

$stmt = $pdo->query("SELECT * FROM view_profil_pegawai 
                     ORDER BY 
                        status_pegawai ASC, 
                        FIELD(jabatan, 'pengelola_asset', 'teknisi', 'admin', 'staff', 'pegawai'), 
                        nama_lengkap ASC");
$pegawai = $stmt->fetchAll();

// Statistics calculation
$total_pegawai = count($pegawai);
$aktif_pegawai = 0;
$nonaktif_pegawai = 0;
$pengelola_pegawai = 0;

foreach ($pegawai as $p) {
    if (($p['status_pegawai'] ?? 'Aktif') === 'Aktif') {
        $aktif_pegawai++;
    } else {
        $nonaktif_pegawai++;
    }
    
    // Count roles that are strictly 'pengelola' (Admin, Pengelola_asset, Teknisi) vs regular staff
    if (in_array(strtolower($p['jabatan']), ['admin', 'pengelola_asset', 'teknisi', 'staff'])) {
        $pengelola_pegawai++;
    }
}
?>