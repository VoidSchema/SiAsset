<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $errors, $success sudah disiapkan oleh controller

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
