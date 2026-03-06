<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $errors dan $success disiapkan oleh controller di atas

renderCardStart('Tambah Pegawai Baru');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Pegawai berhasil ditambahkan sebagai Staff.',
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
        renderSelect('Gender', 'gender', ['L' => 'Laki-laki', 'P' => 'Perempuan'], $_POST['gender'] ?? '', true, ['placeholder' => '-- Pilih Gender --']);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('No. HP', 'no_hp', 'text', $_POST['no_hp'] ?? '');
        renderInput('Email', 'email', 'email', $_POST['email'] ?? '');
        ?>
    </div>

    <div class="mt-3">
        <?php renderSubmitButton('Simpan Pegawai', '?pg=kpegawai&fl=list'); ?>
    </div>
    
</form>

<?php renderCardEnd(); ?>