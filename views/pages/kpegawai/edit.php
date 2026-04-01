<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

renderCardStart('Edit Pegawai');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Data pegawai berhasil diperbarui.',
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
        renderInput('Nama Lengkap', 'nama_lengkap', 'text', $pegawai['nama_lengkap'], true);
        renderInput('Username', 'username', 'text', $pegawai['username'], false, ['attr' => 'readonly disabled', 'placeholder' => 'Username tidak dapat diubah']);
        ?>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label small fw-bold text-secondary">Role</label>
            <select name="id_role" class="form-select shadow-none" required>
                <option value="">-- Pilih Role --</option>
                <?php foreach($rolesArr as $r): ?>
                    <option value="<?= $r['id_role'] ?>" <?= $pegawai['id_role'] == $r['id_role'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nama_role']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php 
        renderInput('Email', 'email', 'email', $pegawai['email'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Gender', 'gender', ['L' => 'Laki-laki', 'P' => 'Perempuan'], $pegawai['gender'], true, ['placeholder' => '-- Pilih Gender --']);
        renderInput('No. HP', 'no_hp', 'text', $pegawai['no_hp'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Tempat Lahir', 'tempat_lahir', 'text', $pegawai['tempat_lahir'] ?? '');
        renderInput('Tanggal Lahir', 'tanggal_lahir', 'date', $pegawai['tanggal_lahir'] ?? '');
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Alamat', 'alamat', 'text', $pegawai['alamat'] ?? '', false, ['col' => 'col-md-12']);
        ?>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">Simpan Perubahan</button>
        <a href="?pg=kpegawai&fl=list" class="btn btn-outline-secondary px-4">Batal</a>
        <a href="?pg=kpegawai&fl=reset&id=<?= $pegawai['id_pegawai'] ?>" class="btn btn-warning px-4">Reset Password</a>
    </div>
</form>

<?php renderCardEnd(); ?>
