<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $kat_options, $loc_options, $errors, $success sudah disiapkan oleh controller

renderCardStart('Tambah Aset Baru');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Aset berhasil ditambahkan.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url'   => '?pg=kaset&fl=list'
            ]
        ]
    );
}
?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <?php 
        renderInput('Kode Aset', 'kode_aset', 'text', $_POST['kode_aset'] ?? '', true, ['placeholder' => 'AST-001']);
        renderInput('Nama Aset', 'nama_aset', 'text', $_POST['nama_aset'] ?? '', true, ['placeholder' => 'Laptop MacBook Air M2']);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Kategori', 'id_kategori', $kat_options, $_POST['id_kategori'] ?? '', true);
        renderSelect('Lokasi', 'id_lokasi', $loc_options, $_POST['id_lokasi'] ?? '', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Status Aset', 'status_aset', [
            'Tersedia' => 'Tersedia',
            'Dipinjam' => 'Dipinjam',
            'Maintenance' => 'Maintenance',
            'Dihapuskan' => 'Dihapuskan'
        ], $_POST['status_aset'] ?? 'Tersedia', true);
        
        renderSelect('Kondisi Aset', 'kondisi_aset', [
            'Sangat Baik' => 'Sangat Baik',
            'Baik' => 'Baik',
            'Rusak Ringan' => 'Rusak Ringan',
            'Rusak Berat' => 'Rusak Berat'
        ], $_POST['kondisi_aset'] ?? 'Baik', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Harga Perolehan', 'harga_perolehan', 'number', $_POST['harga_perolehan'] ?? '', false, ['placeholder' => '0']);
        renderInput('Tanggal Perolehan', 'tgl_perolehan', 'date', $_POST['tgl_perolehan'] ?? '');
        ?>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">Spesifikasi</label>
        <textarea name="spesifikasi" class="form-control shadow-none" rows="3"><?= htmlspecialchars($_POST['spesifikasi'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <?php renderInput('Foto Aset', 'img', 'file', '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Aset', '?pg=kaset&fl=list'); ?>
</form>


<?php renderCardEnd(); ?>
