<?php
// View: kpinjam/tambah
// Halaman form tambah peminjaman baru (pola kaset)
require_once 'views/components/alert.php';
require_once 'views/components/card.php';

// Data $pegawai_list, $aset_tersedia, $errors, $success sudah disiapkan oleh controller

renderCardStart('Ajukan Peminjaman Baru');

if (!empty($errors)) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Peminjaman berhasil diajukan! Status saat ini: Proses.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url'   => '?pg=kpinjam&fl=list'
            ]
        ]
    );
}
?>

<form method="POST">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Peminjam <span class="text-danger">*</span></label>
            <select name="id_pegawai_peminjam" class="form-select shadow-none" required>
                <option value="">-- Pilih Peminjam --</option>
                <?php foreach($pegawai_list as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (($_POST['id_pegawai_peminjam'] ?? '') == $p['id_pegawai']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Penanggung Jawab <span class="text-danger">*</span></label>
            <select name="id_pegawai_pemberi" class="form-select shadow-none" required>
                <option value="">-- Pilih PJ --</option>
                <?php foreach($pegawai_list as $p): ?>
                    <?php $default_pemberi = $_POST['id_pegawai_pemberi'] ?? $_SESSION['id_pegawai'] ?? ''; ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= ($default_pemberi == $p['id_pegawai']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Tanggal Pinjam <span class="text-danger">*</span></label>
            <input type="datetime-local" name="tgl_pinjam" class="form-control shadow-none" value="<?= htmlspecialchars($_POST['tgl_pinjam'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Rencana Kembali</label>
            <input type="datetime-local" name="tgl_kembali_rencana" class="form-control shadow-none" value="<?= htmlspecialchars($_POST['tgl_kembali_rencana'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label small fw-bold text-secondary">Aset yang Dipinjam <span class="text-danger">*</span></label>
            <?php if(empty($aset_tersedia)): ?>
                <div class="alert alert-warning small py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i> Tidak ada aset yang tersedia untuk dipinjam saat ini.
                </div>
            <?php else: ?>
                <select name="aset_ids[]" class="form-select shadow-none" multiple size="5" required>
                    <?php foreach($aset_tersedia as $a): ?>
                        <option value="<?= $a['id_aset'] ?>" <?= in_array($a['id_aset'], $_POST['aset_ids'] ?? []) ? 'selected' : '' ?>>[<?= $a['kode_aset'] ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Tahan <kbd>Ctrl</kbd> untuk memilih beberapa aset</div>
            <?php endif; ?>
        </div>
        <div class="col-12">
            <label class="form-label small fw-bold text-secondary">Catatan</label>
            <textarea name="catatan" class="form-control shadow-none" rows="3" placeholder="Catatan tambahan (opsional)..."><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2 justify-content-end">
        <a href="?pg=kpinjam&fl=list" class="btn btn-light px-4 rounded-3 border">
            <i class="bi bi-arrow-left me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold shadow-sm">
            <i class="bi bi-clipboard-plus me-1"></i> Ajukan Peminjaman
        </button>
    </div>
</form>

<?php renderCardEnd(); ?>
