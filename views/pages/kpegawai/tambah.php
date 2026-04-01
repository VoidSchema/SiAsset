<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $errors, $success, dan $generated_username disiapkan oleh controller

renderCardStart('Tambah Pegawai Baru');

if ($errors) { echo " <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: 'Pegawai gagal ditambahkan. Silakan coba lagi.',
                confirmButtonText: 'Kembali',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '?pg=kpegawai&fl=tambah';
                }
            });
        });
        </script>
        ";
};
if ($success) {
    $username = htmlspecialchars($generated_username); 
    echo "
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            html: 'Pegawai berhasil ditambahkan. Username: <strong>$username</strong>',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#0d6efd',
            showCloseButton: true,
            didClose: () => {
                const form = document.querySelector('form');
                if (form) form.reset(); 
            }
        });
    });
    </script>
    ";
}
?>

<form method="POST">
    
    <div class="row">
        <?php 
        renderInput('Nama Lengkap', 'nama_lengkap', 'text', $_POST['nama_lengkap'] ?? '', true);
        renderInput('Email', 'email', 'email', $_POST['email'] ?? '');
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
        renderInput('Tempat Lahir', 'tempat_lahir', 'text', $_POST['tempat_lahir'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Tanggal Lahir', 'tanggal_lahir', 'date', $_POST['tanggal_lahir'] ?? '');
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