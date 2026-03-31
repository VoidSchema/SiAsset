<?php
// Controller: laporan/bast
// Laporan BAST dengan filter Tipe, Status

$session_role = $_SESSION['role'] ?? '';
$is_admin = stripos($session_role, 'Admin') !== false;

if (!$is_admin) {
    echo "<script>alert('Akses Ditolak'); window.location.href='index.php';</script>";
    exit;
}

// Get filter parameters
$filter_tipe = $_GET['tipe_bast'] ?? '';
$filter_status = $_GET['status_bast'] ?? '';
$export = $_GET['export'] ?? '';

// Build Query
$query = "
    SELECT 
        b.id_bast,
        b.no_bast,
        b.tipe_bast,
        b.tgl_dibuat,
        b.status_bast,
        petugas.nama_lengkap AS nama_petugas
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    WHERE 1=1
";
$params = [];

if ($filter_tipe !== '') {
    $query .= " AND b.tipe_bast = ?";
    $params[] = $filter_tipe;
}

if ($filter_status !== '') {
    $query .= " AND b.status_bast = ?";
    $params[] = $filter_status;
}

$query .= " ORDER BY b.id_bast DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bast_raw = $stmt->fetchAll();

// Enrich data status from references if needed
$laporan_bast = [];
foreach ($bast_raw as $b) {
    $row = $b;
    // Just display status from the BAST table or its references.
    // In Laporan, we primarily care about the exact `bast` status for simplicity 
    // or we resolve it just like in `list.php`. Let's just use `b.status_bast`.
    $laporan_bast[] = $row;
}

// Jika export excel
if ($export === 'excel') {
    $filename = "Laporan_BAST_" . date('Ymd_His') . ".xls";
    
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    echo '<table border="1">';
    echo '<tr><th colspan="5" style="font-size: 16pt; font-weight: bold;">LAPORAN BERITA ACARA SERAH TERIMA (BAST)</th></tr>';
    echo '<tr><td colspan="5">Tanggal Cetak: ' . date('d F Y H:i:s') . '</td></tr>';
    echo '<tr><td colspan="5"></td></tr>';
    echo '<tr>
            <th>No</th>
            <th>No BAST</th>
            <th>Tipe BAST</th>
            <th>Status BAST</th>
            <th>Tanggal Dibuat</th>
          </tr>';
    
    $no = 1;
    foreach($laporan_bast as $row) {
        echo '<tr>';
        echo '<td align="center">' . $no++ . '</td>';
        echo '<td>' . htmlspecialchars($row['no_bast']) . '</td>';
        echo '<td>' . htmlspecialchars($row['tipe_bast']) . '</td>';
        echo '<td>' . htmlspecialchars($row['status_bast']) . '</td>';
        echo '<td>' . date('d F Y H:i:s', strtotime($row['tgl_dibuat'])) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;
}
?>
