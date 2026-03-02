<?php
// Controller: kaset/hapus

$id = $_GET['id'] ?? null;

if ($id) {
    // Get image path to delete it from storage
    $stmt = $pdo->prepare("SELECT img FROM aset WHERE id_aset = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    
    if ($img && file_exists($img)) {
        unlink($img);
    }

    $stmt = $pdo->prepare("DELETE FROM aset WHERE id_aset = ?");
    $stmt->execute([$id]);
}

echo "<script>window.location='?pg=kaset&fl=list'</script>";
exit;
?>
