<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $errors, $success sudah disiapkan oleh controller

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
