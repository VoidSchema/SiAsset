<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $roles_options, $errors, $success sudah disiapkan oleh controller
// (controllers/pages/kpegawai/tambah.php)

renderCardStart('Tambah Pegawai');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Pegawai berhasil ditambahkan.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url' => '?pg=kpegawai&fl=list'
            ]
        ]
    );
}
?>

<form method="POST">
    <div class="row">
        <?php 
        renderInput('Nama Lengkap', 'nama_lengkap', 'text', $_POST['nama_lengkap'] ?? '', true);
        renderInput('Username', 'username', 'text', $_POST['username'] ?? '', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Password', 'password', 'password', '', true);
        renderSelect('Role', 'id_role', $roles_options, $_POST['id_role'] ?? '', true, ['placeholder' => '-- Pilih Role --']);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Gender', 'gender', ['L' => 'Laki-laki', 'P' => 'Perempuan'], $_POST['gender'] ?? '', true, ['placeholder' => '-- Pilih Gender --']);
        renderInput('No. HP', 'no_hp', 'text', $_POST['no_hp'] ?? '');
        ?>
    </div>

    <div class="mb-0">
        <?php renderInput('Email', 'email', 'email', $_POST['email'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Pegawai', '?pg=kpegawai&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>