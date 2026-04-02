<?php
// Controller: bast/cetak
$id_bast = $_GET['id'] ?? '';

if (!$id_bast) {
    die("ID BAST tidak valid.");
}

$stmt = $pdo->prepare("
    SELECT 
        b.*,
        p.nama_lengkap AS nama_petugas,
        ps.nama_lengkap AS nama_serah,
        pt.nama_lengkap AS nama_terima
    FROM bast b
    LEFT JOIN pegawai p ON b.id_pegawai_petugas = p.id_pegawai
    LEFT JOIN pegawai ps ON b.id_user_serah = ps.id_pegawai
    LEFT JOIN pegawai pt ON b.id_user_terima = pt.id_pegawai
    WHERE b.id_bast = :id
");
$stmt->execute(['id' => $id_bast]);
$bast = $stmt->fetch();

if (!$bast) {
    die("Data BAST tidak ditemukan.");
}

$is_peminjaman = $bast['tipe_bast'] === 'Peminjaman';
$is_penghapusan = $bast['tipe_bast'] === 'Penghapusan';
$is_penyerahan = $bast['tipe_bast'] === 'Penyerahan';

$bast_ref = null;

if ($is_peminjaman && !empty($bast['id_referensi'])) {
    $stmt_ref = $pdo->prepare("
        SELECT p.*,
            peminjam.nama_lengkap AS nama_peminjam,
            pemberi.nama_lengkap AS nama_pemberi
        FROM peminjaman p
        LEFT JOIN pegawai peminjam ON p.id_pegawai_peminjam = peminjam.id_pegawai
        LEFT JOIN pegawai pemberi ON p.id_pegawai_pemberi = pemberi.id_pegawai
        WHERE p.id_pinjam = :id
    ");
    $stmt_ref->execute(['id' => $bast['id_referensi']]);
    $bast_ref = $stmt_ref->fetch();
} elseif ($is_penghapusan && !empty($bast['id_referensi'])) {
    $stmt_ref = $pdo->prepare("
        SELECT h.*,
            eks.nama_lengkap AS nama_eksekutor,
            app.nama_lengkap AS nama_penyetuju
        FROM penghapusan_aset h
        LEFT JOIN pegawai eks ON h.id_pegawai_eksekutor = eks.id_pegawai
        LEFT JOIN pegawai app ON h.id_pegawai_penyetuju = app.id_pegawai
        WHERE h.id_hapus = :id
    ");
    $stmt_ref->execute(['id' => $bast['id_referensi']]);
    $bast_ref = $stmt_ref->fetch();
}

$stmt_items = $pdo->prepare("
    SELECT 
        bd.*,
        a.kode_aset,
        a.nama_aset,
        a.harga_perolehan,
        a.img,
        a.status_aset,
        k.nama_kategori,
        l.nama_lokasi,
        pd.kondisi_akhir,
        pd.catatan_detail,
        pmd.tgl_kembali_aktual
    FROM bast_detail bd
    JOIN aset a ON bd.id_aset = a.id_aset
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    LEFT JOIN penghapusan_detail pd ON (:is_penghapusan = 1 AND pd.id_hapus = :id_ref AND pd.id_aset = a.id_aset)
    LEFT JOIN peminjaman_detail pmd ON (:is_peminjaman = 1 AND pmd.id_pinjam = :id_ref2 AND pmd.id_aset = a.id_aset)
    WHERE bd.id_bast = :id_bast
");
$stmt_items->execute([
    'id_bast' => $id_bast,
    'id_ref' => $bast['id_referensi'] ? $bast['id_referensi'] : 0,
    'id_ref2' => $bast['id_referensi'] ? $bast['id_referensi'] : 0,
    'is_penghapusan' => $is_penghapusan ? 1 : 0,
    'is_peminjaman' => $is_peminjaman ? 1 : 0
]);
$bast_items = $stmt_items->fetchAll();

// Langsung tampilkan view cetak
include 'views/pages/bast/cetak.php';
// Penting: Hentikan eksekusi script agar tidak meload dashboard.php
exit;
?>
