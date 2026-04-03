<?php
// Controller: tracking/scan
// Read-only page for tracking an asset via QR code.

$code = isset($_GET['code']) ? $_GET['code'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($code) && empty($id)) {
    // maybe show a scan page (camera input using html5-qrcode)
} else {
    // Determine how we are querying
    if (!empty($id)) {
        $stmt = $pdo->prepare("
            SELECT a.*, k.nama_kategori, k.kode_kategori, l.nama_lokasi, l.kode_lokasi 
            FROM aset a
            LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
            LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
            WHERE a.id_aset = ?
        ");
        $stmt->execute([$id]);
        $asset = $stmt->fetch();
        
        // For fallback display error msg if missing
        if(empty($code)){
             $code = "ID-" . $id; 
        }
    } else {
        $parts = explode('-', $code);
        $kode_aset = end($parts); // The last part is the kode_aset
        if (count($parts) === 1) {
            $kode_aset = $code;
        }
        
        // Find asset
        $stmt = $pdo->prepare("
            SELECT a.*, k.nama_kategori, k.kode_kategori, l.nama_lokasi, l.kode_lokasi 
            FROM aset a
            LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
            LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
            WHERE a.kode_aset = ? OR CONCAT(k.kode_kategori, '-', l.kode_lokasi, '-', a.kode_aset) = ?
        ");
        $stmt->execute([$kode_aset, $code]);
        $asset = $stmt->fetch();
    }
    
    if ($asset) {
        // Find BAST history (Peminjaman & Penghapusan & Penyerahan)
        // Combine all and order by date
        $history = [];
        
        // 1. Peminjaman
        $stmtPinjam = $pdo->prepare("
            SELECT 'Peminjaman' AS tipe, p.status_peminjaman AS status, p.tgl_pinjam AS tanggal,
                   peminjam.nama_lengkap AS pihak_terkait, pd.kondisi_saat_kembali AS catatan
            FROM peminjaman_detail pd
            JOIN peminjaman p ON pd.id_pinjam = p.id_pinjam
            LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
            WHERE pd.id_aset = ? AND p.status_peminjaman IN ('Aktif', 'Kembali', 'Terlambat')
        ");
        $stmtPinjam->execute([$asset['id_aset']]);
        while($r = $stmtPinjam->fetch()) {
            $history[] = $r;
        }
        
        // 2. Penghapusan
        $stmtHapus = $pdo->prepare("
            SELECT 'Penghapusan' AS tipe, h.status_penghapusan AS status, h.tgl_penghapusan AS tanggal,
                   eks.nama_lengkap AS pihak_terkait, hd.kondisi_akhir AS catatan
            FROM penghapusan_detail hd
            JOIN penghapusan_aset h ON hd.id_hapus = h.id_hapus
            LEFT JOIN pegawai eks ON h.id_pegawai_eksekutor = eks.id_pegawai
            WHERE hd.id_aset = ? AND h.status_penghapusan = 'Disetujui'
        ");
        $stmtHapus->execute([$asset['id_aset']]);
        while($r = $stmtHapus->fetch()) {
            $history[] = $r;
        }
        
        // 3. Penyerahan BAST manual
        $stmtBast = $pdo->prepare("
            SELECT 'Penyerahan' AS tipe, b.status_bast AS status, b.tgl_dibuat AS tanggal,
                   terima.nama_lengkap AS pihak_terkait, bd.kondisi_aset_saat_ini AS catatan
            FROM bast_detail bd
            JOIN bast b ON bd.id_bast = b.id_bast
            LEFT JOIN pegawai terima ON b.id_user_terima = terima.id_pegawai
            WHERE bd.id_aset = ? AND b.tipe_bast = 'Penyerahan' AND b.status_bast = 'Disetujui'
        ");
        $stmtBast->execute([$asset['id_aset']]);
        while($r = $stmtBast->fetch()) {
            $history[] = $r;
        }
        
        // Sort history by date desc
        usort($history, function($a, $b) {
            return strtotime($b['tanggal']) - strtotime($a['tanggal']);
        });
    }
}
?>
