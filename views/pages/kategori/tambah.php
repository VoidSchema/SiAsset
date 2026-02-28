<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_kategori = trim($_POST['kode_kategori']);
    $nama_kategori = trim($_POST['nama_kategori']);
    $deskripsi = trim($_POST['deskripsi']);

    if (!$kode_kategori)
        $errors[] = "Kode Kategori wajib diisi.";
    if (!$nama_kategori)
        $errors[] = "Nama Kategori wajib diisi.";

    // Cek kode unik
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ?");
    $stmt->execute([$kode_kategori]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO kategori_aset (kode_kategori, nama_kategori, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi]);
        $success = true;
    }
}

renderCardStart('Tambah Kategori Aset');

if ($errors)
    renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Kategori berhasil ditambahkan.',
    [
        [
            'label' => 'Kembali ke daftar',
            'url' => '?pg=kategori&fl=list'
        ]
    ]
    );
}
?>

<form method="POST">
    <div class="row">
        <?php
renderInput('Kode Kategori', 'kode_kategori', 'text', $_POST['kode_kategori'] ?? '', true, ['placeholder' => 'Contoh: KAT001']);
renderInput('Nama Kategori', 'nama_kategori', 'text', $_POST['nama_kategori'] ?? '', true);
?>
    </div>

    <div class="mb-0">
        <?php renderInput('Deskripsi', 'deskripsi', 'text', $_POST['deskripsi'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Kategori', '?pg=kategori&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>
