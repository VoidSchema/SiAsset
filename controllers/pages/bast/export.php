<?php
// Controller: bast/export
// Ekspor detail BAST ke Excel

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    echo "ID tidak valid.";
    exit;
}

// Ambil data BAST
$stmt = $pdo->prepare("
    SELECT 
        b.*,
        petugas.nama_lengkap AS nama_petugas,
        user_serah.nama_lengkap AS nama_serah,
        user_terima.nama_lengkap AS nama_terima
    FROM bast b
    LEFT JOIN pegawai petugas ON b.id_pegawai_petugas = petugas.id_pegawai
    LEFT JOIN pegawai user_serah ON b.id_user_serah = user_serah.id_pegawai
    LEFT JOIN pegawai user_terima ON b.id_user_terima = user_terima.id_pegawai
    WHERE b.id_bast = ?
");
$stmt->execute([$id]);
$bast = $stmt->fetch();

if (!$bast) {
    echo "Data tidak ditemukan.";
    exit;
}

// Data spesifik berdasarkan tipe
$bast_ref = null;
$bast_items = [];

if ($bast['tipe_bast'] === 'Peminjaman') {
    $stmtRef = $pdo->prepare("
        SELECT 
            p.*,
            peminjam.nama_lengkap AS nama_peminjam,
            pemberi.nama_lengkap AS nama_pemberi
        FROM peminjaman p
        LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
        LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
        WHERE p.id_pinjam = ?
    ");
    $stmtRef->execute([$bast['id_referensi']]);
    $bast_ref = $stmtRef->fetch();

    $stmtDetail = $pdo->prepare("
        SELECT 
            pd.*,
            a.kode_aset, a.nama_aset, a.status_aset, a.kondisi_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM peminjaman_detail pd
        LEFT JOIN aset a ON pd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE pd.id_pinjam = ?
    ");
    $stmtDetail->execute([$bast['id_referensi']]);
    $bast_items = $stmtDetail->fetchAll();

} elseif ($bast['tipe_bast'] === 'Penghapusan') {
    $stmtRef = $pdo->prepare("
        SELECT 
            h.*,
            eksekutor.nama_lengkap AS nama_eksekutor,
            penyetuju.nama_lengkap AS nama_penyetuju
        FROM penghapusan_aset h
        LEFT JOIN pegawai eksekutor ON h.id_pegawai_eksekutor = eksekutor.id_pegawai
        LEFT JOIN pegawai penyetuju ON h.id_pegawai_penyetuju = penyetuju.id_pegawai
        WHERE h.id_hapus = ?
    ");
    $stmtRef->execute([$bast['id_referensi']]);
    $bast_ref = $stmtRef->fetch();

    $stmtDetail = $pdo->prepare("
        SELECT 
            hd.*,
            a.kode_aset, a.nama_aset, a.status_aset, a.kondisi_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM penghapusan_detail hd
        LEFT JOIN aset a ON hd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE hd.id_hapus = ?
    ");
    $stmtDetail->execute([$bast['id_referensi']]);
    $bast_items = $stmtDetail->fetchAll();
} elseif ($bast['tipe_bast'] === 'Penyerahan') {
    $stmtDetail = $pdo->prepare("
        SELECT 
            bd.*,
            bd.kondisi_aset_saat_ini AS kondisi_aset,
            a.kode_aset, a.nama_aset, a.status_aset, a.harga_perolehan,
            k.nama_kategori, l.nama_lokasi
        FROM bast_detail bd
        LEFT JOIN aset a ON bd.id_aset = a.id_aset
        LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
        LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
        WHERE bd.id_bast = ?
    ");
    $stmtDetail->execute([$id]);
    $bast_items = $stmtDetail->fetchAll();
}

// Menyiapkan Data Tabel untuk Excel
$filename = "BAST_" . $bast['no_bast'] . ".xls";
$filename = str_replace('/', '_', $filename);

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

?>
<table border="1">
    <tr>
        <th colspan="7" style="font-size: 16pt; font-weight: bold; text-align: center;">BERITA ACARA SERAH TERIMA (BAST) - <?= strtoupper($bast['tipe_bast']) ?></th>
    </tr>
    <tr>
        <td colspan="7" style="text-align: center;">No: <?= $bast['no_bast'] ?></td>
    </tr>
    <tr><td colspan="7"></td></tr>
    
    <tr>
        <th colspan="2" align="left">Tanggal Dibuat</th>
        <td colspan="5"><?= date('d F Y', strtotime($bast['tgl_dibuat'])) ?></td>
    </tr>
    <tr>
        <th colspan="2" align="left">Status BAST</th>
        <td colspan="5"><?= $bast['status_bast'] ?></td>
    </tr>
    <tr>
        <th colspan="2" align="left">Petugas BAST</th>
        <td colspan="5"><?= $bast['nama_petugas'] ?></td>
    </tr>
    
    <?php if ($bast['tipe_bast'] === 'Peminjaman'): ?>
        <tr>
            <th colspan="2" align="left">Penerima Aset (User Pinjam)</th>
            <td colspan="5"><?= $bast_ref['nama_peminjam'] ?? '-' ?></td>
        </tr>
        <tr>
            <th colspan="2" align="left">Penyerah Aset (Pemberi)</th>
            <td colspan="5"><?= $bast_ref['nama_pemberi'] ?? '-' ?></td>
        </tr>
    <?php elseif ($bast['tipe_bast'] === 'Penghapusan'): ?>
        <tr>
            <th colspan="2" align="left">Eksekutor</th>
            <td colspan="5"><?= $bast_ref['nama_eksekutor'] ?? '-' ?></td>
        </tr>
    <?php else: ?>
        <tr>
            <th colspan="2" align="left">Pihak Penyerah</th>
            <td colspan="5"><?= $bast['nama_serah'] ?? '-' ?></td>
        </tr>
        <tr>
            <th colspan="2" align="left">Pihak Penerima</th>
            <td colspan="5"><?= $bast['nama_terima'] ?? '-' ?></td>
        </tr>
    <?php endif; ?>

    <tr><td colspan="7"></td></tr>
    
    <tr>
        <th colspan="7" style="font-size: 14pt; font-weight: bold; text-align: left;">DAFTAR ASET TERKAIT</th>
    </tr>
    <tr>
        <th align="center">No</th>
        <th align="center">Kode Aset</th>
        <th align="center">Nama Aset</th>
        <th align="center">Kategori</th>
        <th align="center">Lokasi</th>
        <th align="center">Kondisi Aset</th>
        <th align="center">Nilai / Info Lain</th>
    </tr>
    <?php 
    $no = 1;
    foreach($bast_items as $item): 
    ?>
    <tr>
        <td align="center"><?= $no++ ?></td>
        <td><?= $item['kode_aset'] ?? '-' ?></td>
        <td><?= $item['nama_aset'] ?? '-' ?></td>
        <td><?= $item['nama_kategori'] ?? '-' ?></td>
        <td><?= $item['nama_lokasi'] ?? '-' ?></td>
        <td><?= $item['kondisi_aset'] ?? '-' ?></td>
        <td>
            <?php 
            if(isset($item['harga_perolehan']) && $item['harga_perolehan'] > 0){
                echo "Rp " . number_format($item['harga_perolehan'], 0, ',', '.');
            }
            if(isset($item['kondisi_akhir'])) {
                echo " | Akhir: " . $item['kondisi_akhir'];
            }
            ?>
        </td>
    </tr>
    <?php endforeach; ?>

    <tr><td colspan="7"></td></tr>
    <tr>
        <td colspan="4"></td>
        <td colspan="3" align="center">Mengesahkan,</td>
    </tr>
    <tr><td colspan="7"></td></tr>
    <tr><td colspan="7"></td></tr>
    <tr><td colspan="7"></td></tr>
    <tr>
        <td colspan="4"></td>
        <td colspan="3" align="center">______________________</td>
    </tr>
</table>
<?php exit; ?>
