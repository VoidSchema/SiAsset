<?php
// Controller: penghapusan/tambah
// Proses tambah penghapusan aset baru (mirror kpinjam/tambah)

// Ambil data pegawai untuk form
$stmt_pegawai = $pdo->query("SELECT id_pegawai, nama_lengkap FROM pegawai WHERE status_pegawai = 'Aktif' ORDER BY nama_lengkap ASC");
$pegawai_list = $stmt_pegawai->fetchAll();

// Ambil data aset yang bisa dihapus (belum dihapuskan)
$stmt_aset = $pdo->query("SELECT id_aset, kode_aset, nama_aset FROM aset WHERE status_aset != 'Dihapuskan' AND is_active = TRUE ORDER BY nama_aset ASC");
$aset_hapus = $stmt_aset->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_eksekutor    = $_POST['id_pegawai_eksekutor'] ?? '';
    $alasan_umum     = trim($_POST['alasan_umum'] ?? '');
    $aset_ids        = $_POST['aset_ids'] ?? [];
    $kondisi_akhir   = $_POST['kondisi_akhir'] ?? [];
    $catatan_detail  = $_POST['catatan_detail'] ?? [];

    // Validasi
    if (!$id_eksekutor) $errors[] = "Eksekutor (pengaju) wajib dipilih.";
    if (!$alasan_umum) $errors[] = "Alasan umum wajib diisi.";
    if (empty($aset_ids)) $errors[] = "Minimal pilih 1 aset.";

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Generate nomor BAST penghapusan
            $no_bast = 'HPS/' . date('Y/m') . '/' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

            // Insert ke tabel penghapusan_aset (header)
            $stmt = $pdo->prepare("
                INSERT INTO penghapusan_aset (no_bast_penghapusan, id_pegawai_eksekutor, alasan_umum, status_penghapusan)
                VALUES (?, ?, ?, 'Pengajuan')
            ");
            $stmt->execute([
                $no_bast,
                $id_eksekutor,
                $alasan_umum
            ]);

            $id_hapus = $pdo->lastInsertId();

            // Insert detail per aset
            $stmtDetail = $pdo->prepare("INSERT INTO penghapusan_detail (id_hapus, id_aset, kondisi_akhir, catatan_detail) VALUES (?, ?, ?, ?)");

            foreach ($aset_ids as $idx => $id_aset) {
                $kondisi = $kondisi_akhir[$idx] ?? '';
                $catatan = $catatan_detail[$idx] ?? '';
                $stmtDetail->execute([$id_hapus, $id_aset, $kondisi, $catatan]);
            }

            $pdo->commit();
            $success = true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Gagal menyimpan: " . $e->getMessage();
        }
    }
}
?>
