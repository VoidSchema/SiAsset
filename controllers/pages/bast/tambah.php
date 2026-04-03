<?php
// Controller: bast/tambah
// Proses tambah BAST Penyerahan (Manual)

$session_role = $_SESSION['role'] ?? '';
$is_admin = stripos($session_role, 'Admin') !== false;
if (!$is_admin) {
    echo "<script>alert('Akses Ditolak'); window.location.href='?pg=bast&fl=approval';</script>";
    exit;
}

// Ambil data pegawai untuk Serah & Terima
$stmt_pegawai = $pdo->query("SELECT id_pegawai, nama_lengkap FROM pegawai WHERE status_pegawai = 'Aktif' ORDER BY nama_lengkap ASC");
$pegawai_list = $stmt_pegawai->fetchAll();

// Ambil data aset yang bisa diserahkan (hanya yang Tersedia)
$stmt_aset = $pdo->query("SELECT id_aset, kode_aset, nama_aset FROM aset WHERE status_aset = 'Tersedia' AND is_active = TRUE ORDER BY nama_aset ASC");
$aset_list = $stmt_aset->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user_serah   = $_POST['id_user_serah'] ?? '';
    $id_user_terima  = $_POST['id_user_terima'] ?? '';
    $catatan_umum    = trim($_POST['catatan_kondisi'] ?? '');
    $aset_ids        = $_POST['aset_ids'] ?? [];
    $kondisi_awal    = $_POST['kondisi_awal'] ?? [];
    
    // Validasi
    if (!$id_user_serah) $errors[] = "Pihak Penyerah wajib dipilih.";
    if (!$id_user_terima) $errors[] = "Pihak Penerima wajib dipilih.";
    if ($id_user_serah === $id_user_terima && $id_user_serah !== '') $errors[] = "Pihak Penyerah dan Penerima tidak boleh orang yang sama.";
    if (empty($aset_ids)) $errors[] = "Minimal pilih 1 barang/aset.";

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $bulan = date('Y/m');
            $stmtSeq = $pdo->prepare("SELECT COUNT(*) FROM bast WHERE no_bast LIKE ?");
            $stmtSeq->execute(["BAST/$bulan/%"]);
            $seq = $stmtSeq->fetchColumn() + 1;
            $no_bast = "BAST/$bulan/" . str_pad($seq, 3, '0', STR_PAD_LEFT);

            $id_pembuat = $_SESSION['id_pegawai'] ?? null;

            $stmt = $pdo->prepare("
                INSERT INTO bast (no_bast, tipe_bast, id_pegawai_petugas, id_user_serah, id_user_terima, status_bast, catatan_kondisi)
                VALUES (?, 'Penyerahan', ?, ?, ?, 'Menunggu', ?)
            ");
            $stmt->execute([
                $no_bast,
                $id_pembuat,
                $id_user_serah,
                $id_user_terima,
                $catatan_umum
            ]);

            $id_bast = $pdo->lastInsertId();

            $stmtDetail = $pdo->prepare("INSERT INTO bast_detail (id_bast, id_aset, kondisi_aset_saat_ini) VALUES (?, ?, ?)");

            foreach ($aset_ids as $idx => $id_aset) {
                // Because multiple select doesn't guarantee idx match with array keys if not mapped properly,
                // we assume $_POST['kondisi_awal'][$id_aset] mapping in the view.
                $kondisi = $kondisi_awal[$id_aset] ?? 'Baik';
                $stmtDetail->execute([$id_bast, $id_aset, $kondisi]);
            }

            $pdo->commit();
            $success = true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Gagal menyimpan BAST: " . $e->getMessage();
        }
    }
}
?>
