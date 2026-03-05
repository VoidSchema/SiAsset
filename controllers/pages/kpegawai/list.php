<?php
// Controller: kpegawai/list
// Sekarang jauh lebih simpel tanpa JOIN manual

$stmt = $pdo->query("SELECT * FROM view_profil_pegawai ORDER BY id_pegawai ASC");
$pegawai = $stmt->fetchAll();
?>