<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Data $asset, $kat_options, $loc_options, $errors, $success sudah disiapkan oleh controller

renderCardStart('Edit Aset: ' . $asset['nama_aset']);

if ($errors) renderAlert('danger', $errors);
if ($success) renderAlert('success', ["Aset berhasil diperbarui."]);
?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <?php 
        renderInput('Kode Aset', 'kode_aset', 'text', $asset['kode_aset'], true);
        renderInput('Nama Aset', 'nama_aset', 'text', $asset['nama_aset'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Kategori', 'id_kategori', $kat_options, $asset['id_kategori'], true);
        renderSelect('Lokasi', 'id_lokasi', $loc_options, $asset['id_lokasi'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Status Aset', 'status_aset', [
            'Tersedia' => 'Tersedia',
            'Dipinjam' => 'Dipinjam',
            'Maintenance' => 'Maintenance',
            'Dihapuskan' => 'Dihapuskan',
            'Diserahkan' => 'Diserahkan'
        ], $asset['status_aset'], true);
        
        renderSelect('Kondisi Aset', 'kondisi_aset', [
            'Baik' => 'Baik',
            'Rusak Ringan' => 'Rusak Ringan',
            'Rusak Berat' => 'Rusak Berat',
            'Hilang/Dipindahkan' => 'Hilang/Dipindahkan'
        ], $asset['kondisi_aset'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Harga Perolehan', 'harga_perolehan', 'number', $asset['harga_perolehan'] ?? '', false);
        renderInput('Tanggal Perolehan', 'tgl_perolehan', 'date', $asset['tgl_perolehan'] ?? '');
        ?>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">Spesifikasi</label>
        <textarea name="spesifikasi" class="form-control shadow-none" rows="3"><?= htmlspecialchars($asset['spesifikasi'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <div class="row align-items-center">
            <div class="col-md-10">
                <?php renderInput('Ubah Foto Aset', 'img', 'file', '', false, ['col' => 'col-md-12']); ?>
            </div>
            <?php if ($asset['img']): ?>
            <div class="col-md-2 mt-3">
                <div class="rounded-3 overflow-hidden border" style="width: 80px; height: 80px;">
                    <img src="<?= $asset['img'] ?>" class="w-100 h-100 object-fit-cover">
                </div>
                <div class="small text-muted mt-1">Foto Saat Ini</div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php renderSubmitButton('Simpan Perubahan', '?pg=kaset&fl=list'); ?>

</form>

<?php renderCardEnd(); ?>
