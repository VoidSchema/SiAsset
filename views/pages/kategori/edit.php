<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Kategori tidak valid.");
}

// Ambil data kategori
$stmt = $pdo->prepare("SELECT * FROM kategori_aset WHERE id_kategori = ?");
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    die("Kategori tidak ditemukan.");
}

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

    // Cek kode unik (kecuali diri sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM kategori_aset WHERE kode_kategori = ? AND id_kategori != ?");
    $stmt->execute([$kode_kategori, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Kode Kategori sudah digunakan oleh kategori lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE kategori_aset SET kode_kategori = ?, nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?");
        $stmt->execute([$kode_kategori, $nama_kategori, $deskripsi, $id]);
        $success = true;

        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM kategori_aset WHERE id_kategori = ?");
        $stmt->execute([$id]);
        $kategori = $stmt->fetch();
    }
}

renderCardStart('Edit Kategori Aset');

if ($errors)
    renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Kategori berhasil diperbarui.',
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
renderInput('Kode Kategori', 'kode_kategori', 'text', $kategori['kode_kategori'] ?? '', true);
renderInput('Nama Kategori', 'nama_kategori', 'text', $kategori['nama_kategori'] ?? '', true);
?>
    </div>

    <div class="mb-0">
        <?php renderInput('Deskripsi', 'deskripsi', 'text', $kategori['deskripsi'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Perubahan', '?pg=kategori&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>

