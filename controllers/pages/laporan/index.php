<?php
// Controller: laporan/index

$session_role = $_SESSION['role'] ?? '';
$is_admin = stripos($session_role, 'Admin') !== false;
if (!$is_admin) {
    echo "<script>alert('Akses Ditolak'); window.location.href='index.php';</script>";
    exit;
}

$f_kategori = $_GET['kategori'] ?? '';
$f_lokasi = $_GET['lokasi'] ?? '';
$f_status_aset = $_GET['status_aset'] ?? '';
$f_status_bast = $_GET['status_bast'] ?? '';
$mode = $_GET['mode'] ?? 'aset'; // 'aset' or 'bast'
$export = $_GET['export'] ?? '';

$kategori_list = $pdo->query("SELECT * FROM kategori_aset")->fetchAll();
$lokasi_list = $pdo->query("SELECT * FROM lokasi_aset")->fetchAll();

$report_data = [];

if ($mode === 'aset') {
    $sql = "
        SELECT a.*, k.nama_kategori, l.nama_lokasi
        FROM aset a
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE 1=1
    ";
    $params = [];
    if ($f_kategori) { $sql .= " AND a.id_kategori = ?"; $params[] = $f_kategori; }
    if ($f_lokasi) { $sql .= " AND a.id_lokasi = ?"; $params[] = $f_lokasi; }
    if ($f_status_aset) { $sql .= " AND a.status_aset = ?"; $params[] = $f_status_aset; }
    $sql .= " ORDER BY a.nama_aset ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $report_data = $stmt->fetchAll();
} else {
    $sql = "
        SELECT b.*, 
            petugas.nama_lengkap AS nama_petugas,
            user_serah.nama_lengkap AS nama_serah,
            user_terima.nama_lengkap AS nama_terima
        FROM bast b
        LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
        LEFT JOIN pegawai user_serah ON b.id_user_serah = user_serah.id_pegawai
        LEFT JOIN pegawai user_terima ON b.id_user_terima = user_terima.id_pegawai
        WHERE 1=1
    ";
    $params = [];
    if ($f_status_bast) {
        $sql .= " AND b.status_bast = ?";
        $params[] = $f_status_bast;
    }
    $sql .= " ORDER BY b.tgl_dibuat DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $report_data = $stmt->fetchAll();
}

if ($export === 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_" . ucfirst($mode) . "_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    include("views/pages/laporan/excel.php");
    exit;
}
?>
