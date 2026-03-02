<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $kategori, $errors, $success sudah disiapkan oleh controller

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
