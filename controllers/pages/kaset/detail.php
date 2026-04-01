<?php
// Controller: kaset/detail


$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    header('Location: index.php?pg=kaset&fl=list');
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.*, k.nama_kategori, k.kode_kategori, l.nama_lokasi, l.kode_lokasi 
    FROM aset a
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    WHERE a.id_aset = ?
");
$stmt->execute([$id]);
$asset = $stmt->fetch();

if (!$asset) {
    header('Location: index.php?pg=kaset&fl=list');
    exit;
}

// Ambil Riwayat BAST untuk Aset Ini
$stmtBast = $pdo->prepare("
    SELECT 
        b.no_bast, 
        b.tipe_bast, 
        b.tgl_dibuat, 
        b.status_bast, 
        bd.kondisi_aset_saat_ini,
        ps.nama_lengkap AS nama_serah,
        pt.nama_lengkap AS nama_terima
    FROM bast_detail bd
    JOIN bast b ON bd.id_bast = b.id_bast
    LEFT JOIN pegawai ps ON b.id_user_serah = ps.id_pegawai
    LEFT JOIN pegawai pt ON b.id_user_terima = pt.id_pegawai
    WHERE bd.id_aset = ?
    ORDER BY b.tgl_dibuat DESC
");
$stmtBast->execute([$id]);
$riwayat_bast = $stmtBast->fetchAll();

// Generate the URL for the QR Code
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];
// We want to link to the Tracking Page
$qr_string = $asset['kode_kategori'] . '-' . $asset['kode_lokasi'] . '-' . $asset['kode_aset'];
$base_dir = dirname($_SERVER['PHP_SELF']);
if ($base_dir === '\\' || $base_dir === '/') $base_dir = '';
$full_url = "$protocol://$host$base_dir/index.php?pg=tracking&fl=scan&code=" . urlencode($qr_string);
?>
