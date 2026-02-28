<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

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

    // Cek kode unik
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lokasi_aset WHERE kode_lokasi = ?");
    $stmt->execute([$kode_lokasi]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Lokasi sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO lokasi_aset (kode_lokasi, nama_lokasi, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_lokasi, $nama_lokasi, $deskripsi]);
        $success = true;
    }
}

renderCardStart('Tambah Lokasi Aset');

if ($errors)
    renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Lokasi berhasil ditambahkan.',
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
renderInput('Kode Lokasi', 'kode_lokasi', 'text', $_POST['kode_lokasi'] ?? '', true, ['placeholder' => 'Contoh: LOK001']);
renderInput('Nama Lokasi', 'nama_lokasi', 'text', $_POST['nama_lokasi'] ?? '', true);
?>
    </div>

    <div class="mb-0">
        <?php renderInput('Deskripsi', 'deskripsi', 'text', $_POST['deskripsi'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Lokasi', '?pg=lokasi&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>
