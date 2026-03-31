<?php
// Controller: backup/index
// Menyediakan fitur Export seluruh tabel menjadi backup

$session_role = $_SESSION['role'] ?? '';
$is_admin = stripos($session_role, 'Admin') !== false;

if (!$is_admin) {
    echo "<script>alert('Akses Ditolak'); window.location.href='index.php';</script>";
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'download') {
    $table = $_GET['table'] ?? '';
    $allowed_tables = ['aset', 'pegawai', 'bast', 'laporan', 'semua'];

    if (!in_array($table, $allowed_tables)) {
        echo "Tabel tidak diizinkan.";
        exit;
    }

    if ($table == 'semua') {
        // Here we ideally would generate a ZIP of multiple CSVs or a standard mysqldump, 
        // but for simplicity, let's export just an Excel with multiple sheets using pure HTML?
        // Wait, pure HTML doesn't support multiple sheets reliably in all Excel versions.
        // We will just execute a mysqldump if possible, or stream all text directly into one CSV file.
        $filename = "Backup_Web_" . date('Ymd_His') . ".csv";
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $output = fopen("php://output", "w");

        $tables_to_dump = ['roles', 'pegawai', 'kategori_aset', 'lokasi_aset', 'aset', 'peminjaman', 'peminjaman_detail', 'maintenance_aset', 'penghapusan_aset', 'penghapusan_detail', 'bast', 'bast_detail'];

        foreach ($tables_to_dump as $tbl) {
            fputcsv($output, ["--- TABLE: $tbl ---"]);
            $stmt = $pdo->query("SELECT * FROM $tbl");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) > 0) {
                // Header
                fputcsv($output, array_keys($rows[0]));
                // Data
                foreach ($rows as $r) {
                    fputcsv($output, $r);
                }
            } else {
                fputcsv($output, ["(No Data)"]);
            }
            fputcsv($output, ["\n"]);
        }
        fclose($output);
        exit;
    } else {
        // Single table export
        $filename = "Backup_{$table}_" . date('Ymd_His') . ".csv";
        header("Content-Type: text/csv");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen("php://output", "w");
        $stmt = $pdo->query("SELECT * FROM $table");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) > 0) {
            fputcsv($output, array_keys($rows[0]));
            foreach ($rows as $r) {
                fputcsv($output, $r);
            }
        }
        fclose($output);
        exit;
    }
}
?>
