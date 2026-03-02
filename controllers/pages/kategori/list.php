<?php
// Controller: kategori/list
$stmt = $pdo->query("SELECT * FROM kategori_aset ORDER BY id_kategori ASC");
$kategori = $stmt->fetchAll();
?>
