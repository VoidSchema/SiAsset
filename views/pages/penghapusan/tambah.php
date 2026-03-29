<?php
// View: penghapusan/tambah
// Halaman form tambah penghapusan baru (mirror kpinjam/tambah)
require_once 'views/components/alert.php';
require_once 'views/components/card.php';

// Data $pegawai_list, $aset_hapus, $errors, $success sudah disiapkan oleh controller

renderCardStart('Ajukan Penghapusan Aset');

if (!empty($errors)) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Penghapusan berhasil diajukan! Status saat ini: Pengajuan.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url'   => '?pg=penghapusan&fl=list'
            ]
        ]
    );
}
?>

<form method="POST">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Eksekutor (Pengaju) <span class="text-danger">*</span></label>
            <select name="id_pegawai_eksekutor" class="form-select shadow-none" required>
                <option value="">-- Pilih Eksekutor --</option>
                <?php foreach($pegawai_list as $p): ?>
                    <option value="<?= $p['id_pegawai'] ?>" <?= (($_POST['id_pegawai_eksekutor'] ?? '') == $p['id_pegawai']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-bold text-secondary">Alasan Umum <span class="text-danger">*</span></label>
            <input type="text" name="alasan_umum" class="form-control shadow-none" placeholder="Misal: Pembersihan Gudang Akhir Tahun" value="<?= htmlspecialchars($_POST['alasan_umum'] ?? '') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-bold text-secondary">Aset yang Dihapus <span class="text-danger">*</span></label>
            <?php if(empty($aset_hapus)): ?>
                <div class="alert alert-warning small py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i> Tidak ada aset yang tersedia untuk dihapus saat ini.
                </div>
            <?php else: ?>
                <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 small mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Perhatian: Penghapusan aset yang disetujui akan mengubah status aset menjadi 'Dihapuskan'. Pastikan data sudah benar.
                </div>
                <select name="aset_ids[]" class="form-select shadow-none" multiple size="5" required id="asetSelect">
                    <?php foreach($aset_hapus as $a): ?>
                        <option value="<?= $a['id_aset'] ?>" <?= in_array($a['id_aset'], $_POST['aset_ids'] ?? []) ? 'selected' : '' ?>>[<?= $a['kode_aset'] ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">Tahan <kbd>Ctrl</kbd> untuk memilih beberapa aset</div>
            <?php endif; ?>
        </div>

        <!-- Detail per aset (kondisi akhir & catatan) -->
        <div class="col-12" id="detailContainer" style="display: none;">
            <div class="border rounded-3 p-3 bg-light">
                <h6 class="fw-bold small text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">Detail Per Aset</h6>
                <div id="detailFields"></div>
            </div>
        </div>
        
    </div>

    <div class="mt-4 d-flex gap-2 justify-content-end">
        <a href="?pg=penghapusan&fl=list" class="btn btn-light px-4 rounded-3 border">
            <i class="bi bi-arrow-left me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-danger px-4 rounded-3 fw-bold shadow-sm">
            <i class="bi bi-trash3 me-1"></i> Ajukan Penghapusan
        </button>
    </div>
</form>

<?php renderCardEnd(); ?>

<script>
// Dynamic detail fields based on selected assets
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
                <div class="row g-2 mb-3 pb-3 ${idx < selected.length - 1 ? 'border-bottom' : ''}">
                    <div class="col-12">
                        <div class="fw-bold small text-dark"><i class="bi bi-box me-1"></i>${opt.text}</div>
                    </div>
                    <div class="col-md-6">
                        <select name="kondisi_akhir[${idx}]" class="form-select form-select-sm shadow-none">
                            <option value="">-- Kondisi Akhir --</option>
                            <option value="Rusak Total">Rusak Total</option>
                            <option value="Hilang">Hilang</option>
                            <option value="Dijual">Dijual</option>
                            <option value="Hibah">Hibah</option>
                            <option value="Dimusnahkan">Dimusnahkan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="catatan_detail[${idx}]" class="form-control form-control-sm shadow-none" placeholder="Catatan (opsional)">
                    </div>
                </div>
            `;
            detailFields.insertAdjacentHTML('beforeend', html);
        });
    });
}
</script>
