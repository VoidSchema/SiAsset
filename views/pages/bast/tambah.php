<?php
// View: bast/tambah
require_once 'views/components/alert.php';
require_once 'views/components/card.php';

renderCardStart('Buat Berita Acara Serah Terima (BAST)');

if (!empty($errors)) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Dokumen BAST berhasil dibuat! Menunggu persetujuan penyerah & penerima.',
        [
            ['label' => 'Kembali ke Arsip', 'url' => '?pg=bast&fl=list']
        ]
    );
}
?>

<form method="POST">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Pihak Pertama (Penyerah) <span class="text-danger">*</span></label>
            <select name="id_user_serah" class="form-select shadow-none" required>
                <option value="">-- Pilih Penyerah --</option>
                <?php foreach($pegawai_list as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (($_POST['id_user_serah'] ?? '') == $p['id_pegawai']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Pihak Kedua (Penerima) <span class="text-danger">*</span></label>
            <select name="id_user_terima" class="form-select shadow-none" required>
                <option value="">-- Pilih Penerima --</option>
                <?php foreach($pegawai_list as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (($_POST['id_user_terima'] ?? '') == $p['id_pegawai']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label small fw-bold text-secondary">Catatan / Tujuan BAST</label>
            <input type="text" name="catatan_kondisi" class="form-control shadow-none" placeholder="Misal: Penyerahan Laptop untuk Karyawan Baru" value="<?= htmlspecialchars($_POST['catatan_kondisi'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label small fw-bold text-secondary">Aset yang Diserahkan <span class="text-danger">*</span></label>
            <?php if(empty($aset_list)): ?>
                <div class="alert alert-warning small py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i> Tidak ada aset yang tersedia.
                </div>
            <?php else: ?>
                <select name="aset_ids[]" class="form-select shadow-none" multiple size="6" required id="asetSelect">
                    <?php foreach($aset_list as $a): ?>
                        <option value="<?= $a['id_aset'] ?>" <?= in_array($a['id_aset'], $_POST['aset_ids'] ?? []) ? 'selected' : '' ?>>[<?= htmlspecialchars($a['kode_aset']) ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Tahan <kbd>Ctrl</kbd> untuk memilih beberapa aset</div>
            <?php endif; ?>
        </div>

        <!-- Detail per aset (kondisi saat penyerahan) -->
        <div class="col-12" id="detailContainer" style="display: none;">
            <div class="border rounded-3 p-3 bg-light">
                <h6 class="fw-bold small text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">Kondisi Aset Saat Penyerahan</h6>
                <div id="detailFields"></div>
            </div>
        </div>
        
    </div>

    <div class="mt-4 d-flex gap-2 justify-content-end">
        <a href="?pg=bast&fl=list" class="btn btn-light px-4 rounded-3 border">
            <i class="bi bi-arrow-left me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-success px-4 rounded-3 fw-bold shadow-sm">
            <i class="bi bi-box-seam me-1"></i> Simpan & Ajukan
        </button>
    </div>
</form>

<?php renderCardEnd(); ?>

<script>
const asetSelect = document.getElementById('asetSelect');
const detailContainer = document.getElementById('detailContainer');
const detailFields = document.getElementById('detailFields');

if (asetSelect) {
    asetSelect.addEventListener('change', function() {
        const selected = Array.from(this.selectedOptions);
        detailFields.innerHTML = '';
        
        if (selected.length === 0) {
            detailContainer.style.display = 'none';
            return;
        }
        
        detailContainer.style.display = '';
        
        selected.forEach((opt, idx) => {
            const html = `
                <div class="row mb-2 align-items-center">
                    <div class="col-md-7">
                        <div class="small fw-semibold text-dark"><i class="bi bi-check2-square text-success me-1"></i> ${opt.text}</div>
                    </div>
                    <div class="col-md-5">
                        <select name="kondisi_awal[${opt.value}]" class="form-select form-select-sm shadow-none">
                            <option value="Sangat Baik">Sangat Baik</option>
                            <option value="Baik" selected>Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                        </select>
                    </div>
                </div>
            `;
            detailFields.insertAdjacentHTML('beforeend', html);
        });
    });
}
</script>
