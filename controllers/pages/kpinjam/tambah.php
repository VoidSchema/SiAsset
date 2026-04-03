<?php
// Controller: kpinjam/tambah
// Proses tambah peminjaman aset baru

// Ambil data pegawai untuk form
$stmt_pegawai = $pdo->query("SELECT id_pegawai, nama_lengkap FROM pegawai WHERE status_pegawai = 'Aktif' ORDER BY nama_lengkap ASC");
$pegawai_list = $stmt_pegawai->fetchAll();

// Ambil data aset tersedia untuk form
$stmt_aset = $pdo->query("SELECT id_aset, kode_aset, nama_aset FROM aset WHERE status_aset = 'Tersedia' AND is_active = 1 ORDER BY nama_aset ASC");
$aset_tersedia = $stmt_aset->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_peminjam = $_POST['id_pegawai_peminjam'] ?? '';
    $id_pemberi = $_POST['id_pegawai_pemberi'] ?? '';
    $tgl_pinjam = $_POST['tgl_pinjam'] ?? '';
    $tgl_kembali = $_POST['tgl_kembali_rencana'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');
    $aset_ids = $_POST['aset_ids'] ?? [];

    // Validasi
    if (!$id_peminjam)
        $errors[] = "Peminjam wajib dipilih.";
    if (!$id_pemberi)
        $errors[] = "Penanggung Jawab wajib dipilih.";
    if (!$tgl_pinjam)
        $errors[] = "Tanggal pinjam wajib diisi.";
    if (empty($aset_ids))
        $errors[] = "Minimal pilih 1 aset.";

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Insert ke tabel peminjaman
            $stmt = $pdo->prepare("
                INSERT INTO peminjaman (id_pegawai_peminjam, id_pegawai_pemberi, tgl_pinjam, tgl_kembali_rencana, status_peminjaman, catatan)
                VALUES (?, ?, ?, ?, 'Proses', ?)
            ");
            $stmt->execute([
                $id_peminjam,
                $id_pemberi,
                $tgl_pinjam,
                $tgl_kembali ?: null,
                $catatan
            ]);

            $id_pinjam = $pdo->lastInsertId();

            // Insert detail per aset
            $stmtDetail = $pdo->prepare("INSERT INTO peminjaman_detail (id_pinjam, id_aset) VALUES (?, ?)");
            $stmtUpdateAset = $pdo->prepare("UPDATE aset SET status_aset = 'Dipinjam' WHERE id_aset = ?");

            foreach ($aset_ids as $id_aset) {
                $stmtDetail->execute([$id_pinjam, $id_aset]);
                $stmtUpdateAset->execute([$id_aset]);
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