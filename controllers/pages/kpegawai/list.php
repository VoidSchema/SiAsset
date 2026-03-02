<?php
// Controller: kpegawai/list
// Ambil data pegawai beserta role

$stmt = $pdo->query("
    SELECT p.*, r.nama_role 
    FROM pegawai p 
    JOIN roles r ON p.id_role = r.id_role 
    ORDER BY p.id_pegawai ASC
");
$pegawai = $stmt->fetchAll();
?>
