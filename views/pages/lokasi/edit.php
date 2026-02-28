<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Lokasi tidak valid.");
}

// Ambil data lokasi
$stmt = $pdo->prepare("SELECT * FROM lokasi_aset WHERE id_lokasi = ?");
$stmt->execute([$id]);
$lokasi = $stmt->fetch();

if (!$lokasi) {
    die("Lokasi tidak ditemukan.");
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_lokasi = trim($_POST['kode_lokasi']);
    $nama_lokasi = trim($_POST['nama_lokasi']);
    $deskripsi = trim($_POST['deskripsi']);

    if (!$kode_lokasi)
        $errors[] = "Kode Lokasi wajib diisi.";
    if (!$nama_lokasi)
        $errors[] = "Nama Lokasi wajib diisi.";

    // Cek kode unik (kecuali diri sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lokasi_aset WHERE kode_lokasi = ? AND id_lokasi != ?");
    $stmt->execute([$kode_lokasi, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Lokasi sudah digunakan oleh lokasi lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE lokasi_aset SET kode_lokasi = ?, nama_lokasi = ?, deskripsi = ? WHERE id_lokasi = ?");
        $stmt->execute([$kode_lokasi, $nama_lokasi, $deskripsi, $id]);
        $success = true;

        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM lokasi_aset WHERE id_lokasi = ?");
        $stmt->execute([$id]);
        $lokasi = $stmt->fetch();
    }
}

renderCardStart('Edit Lokasi Aset');

if ($errors)
    renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Lokasi berhasil diperbarui.',
    [
        [
            'label' => 'Kembali ke daftar',
            'url' => '?pg=lokasi&fl=list'
        ]
    ]
    );
}
?>

<form method="POST">
    <div class="row">
        <?php
renderInput('Kode Lokasi', 'kode_lokasi', 'text', $lokasi['kode_lokasi'] ?? '', true);
renderInput('Nama Lokasi', 'nama_lokasi', 'text', $lokasi['nama_lokasi'] ?? '', true);
?>
    </div>

    <div class="mb-0">
        <?php renderInput('Deskripsi', 'deskripsi', 'text', $lokasi['deskripsi'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Perubahan', '?pg=lokasi&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>
