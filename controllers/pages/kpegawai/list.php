<?php
// Controller: kpegawai/list
// Sekarang jauh lebih simpel tanpa JOIN manual

$stmt = $pdo->query("SELECT * FROM view_profil_pegawai 
                     ORDER BY 
                        status_pegawai ASC, 
                        FIELD(jabatan, 'pengelola_asset', 'teknisi', 'admin', 'staff', 'pegawai'), 
                        nama_lengkap ASC");
$pegawai = $stmt->fetchAll();
?>