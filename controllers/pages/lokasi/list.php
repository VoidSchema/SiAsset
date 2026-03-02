<?php
// Controller: lokasi/list
$stmt = $pdo->query("SELECT * FROM lokasi_aset ORDER BY id_lokasi ASC");
$lokasi = $stmt->fetchAll();
?>
