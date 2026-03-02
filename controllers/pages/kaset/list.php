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
?>
