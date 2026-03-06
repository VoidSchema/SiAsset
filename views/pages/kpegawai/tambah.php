<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $errors, $success, dan $generated_username disiapkan oleh controller

renderCardStart('Tambah Pegawai Baru');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Pegawai berhasil ditambahkan. Username: ' . '<strong>' . htmlspecialchars($generated_username) . '</strong>',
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
        renderInput('Password', 'password', 'password', '', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Gender', 'gender', ['L' => 'Laki-laki', 'P' => 'Perempuan'], $_POST['gender'] ?? '', true, ['placeholder' => '-- Pilih Gender --']);
        renderInput('No. HP', 'no_hp', 'text', $_POST['no_hp'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Tempat Lahir', 'tempat_lahir', 'text', $_POST['tempat_lahir'] ?? '');
        renderInput('Tanggal Lahir', 'tanggal_lahir', 'date', $_POST['tanggal_lahir'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Alamat', 'alamat', 'text', $_POST['alamat'] ?? '', false, ['col' => 'col-md-12']);
        ?>
    </div>

    <div class="mt-1 mb-3">
        <small class="text-muted"><i class="bi bi-info-circle"></i> Username akan di-generate otomatis oleh sistem.</small>
    </div>

    <div class="mt-3">
        <?php renderSubmitButton('Simpan Pegawai', '?pg=kpegawai&fl=list'); ?>
    </div>
    
</form>

<?php renderCardEnd(); ?>