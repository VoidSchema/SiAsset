<?php
// Controller: laporan/aset
// Laporan Aset dengan filter Kategori, Lokasi, dan Status

$session_role = $_SESSION['role'] ?? '';
$is_admin = stripos($session_role, 'Admin') !== false;

if (!$is_admin) {
    echo "<script>alert('Akses Histori Ditolak'); window.location.href='index.php';</script>";
    exit;
}

// Get filter parameters
$filter_kategori = $_GET['kategori'] ?? '';
$filter_lokasi = $_GET['lokasi'] ?? '';
$filter_status = $_GET['status_aset'] ?? '';
$filter_kondisi = $_GET['kondisi_aset'] ?? '';
$export = $_GET['export'] ?? '';

// Referensi Filter
$stmtKat = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori_aset");
$kategori_list = $stmtKat->fetchAll();

$stmtLok = $pdo->query("SELECT id_lokasi, nama_lokasi FROM lokasi_aset");
$lokasi_list = $stmtLok->fetchAll();

// Build Query
$query = "SELECT a.*, k.nama_kategori, l.nama_lokasi FROM aset a 
          LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
          LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
          WHERE 1=1";
$params = [];

if ($filter_kategori !== '') {
    $query .= " AND a.id_kategori = ?";
    $params[] = $filter_kategori;
}

if ($filter_lokasi !== '') {
    $query .= " AND a.id_lokasi = ?";
    $params[] = $filter_lokasi;
}

if ($filter_status !== '') {
    $query .= " AND a.status_aset = ?";
    $params[] = $filter_status;
}

if ($filter_kondisi !== '') {
    $query .= " AND a.kondisi_aset = ?";
    $params[] = $filter_kondisi;
}

$query .= " ORDER BY a.id_aset DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$laporan_aset = $stmt->fetchAll();

// Jika export excel
if ($export === 'excel') {
    $filename = "Laporan_Aset_" . date('Ymd_His') . ".xls";
    
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    echo '<table border="1">';
    echo '<tr><th colspan="8" style="font-size: 16pt; font-weight: bold;">LAPORAN INVENTARIS ASET</th></tr>';
    echo '<tr><td colspan="8">Tanggal Cetak: ' . date('d F Y H:i:s') . '</td></tr>';
    echo '<tr><td colspan="8"></td></tr>';
    echo '<tr>
            <th>No</th>
            <th>Kode Aset</th>
            <th>Nama Aset</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status Aset</th>
            <th>Kondisi</th>
            <th>Harga Perolehan</th>
          </tr>';
    
    $no = 1;
    foreach($laporan_aset as $row) {
        // Find category name logically
        $kat = '';
        foreach($kategori_list as $k) { if($k['id_kategori'] == $row['id_kategori']) $kat = $k['nama_kategori']; }
        
        // Find location name logically
        $lok = '';
        foreach($lokasi_list as $l) { if($l['id_lokasi'] == $row['id_lokasi']) $lok = $l['nama_lokasi']; }
        
        echo '<tr>';
        echo '<td align="center">' . $no++ . '</td>';
        echo '<td>' . htmlspecialchars($row['kode_aset']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_aset']) . '</td>';
        echo '<td>' . htmlspecialchars($kat) . '</td>';
        echo '<td>' . htmlspecialchars($lok) . '</td>';
        echo '<td>' . htmlspecialchars($row['status_aset']) . '</td>';
        echo '<td>' . htmlspecialchars($row['kondisi_aset']) . '</td>';
        echo '<td>' . ($row['harga_perolehan'] > 0 ? "Rp " . number_format($row['harga_perolehan'],0,',','.') : "-") . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;
}
?>
