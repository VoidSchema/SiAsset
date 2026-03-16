<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $penghapusan_list sudah disiapkan oleh controller
?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Penghapusan</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_penghapusan ?></div>
                </div>
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-trash3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Nilai Aset</div>
                    <div class="fs-5 fw-800 text-dark mt-1">Rp <?= number_format($total_nilai, 0, ',', '.') ?></div>
                </div>
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-currency-exchange"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card-premium" style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border-color: #fca5a5;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; min-width: 48px;">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-danger" style="font-size: 0.85rem;">Aset Dihapuskan</div>
                    <div class="text-danger small" style="opacity: 0.7;">Data penghapusan bersifat permanen</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Header content
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchPenghapusan', 'Cari aset dihapus...'); ?>
    <button type="button" class="btn btn-danger btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahPenghapusanModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Penghapusan
    </button>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Daftar Penghapusan Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('penghapusanTable', [
    ['label' => 'Aset', 'class' => 'ps-4'],
    ['label' => 'Kategori & Lokasi'],
    ['label' => 'Tanggal Hapus'],
    ['label' => 'Alasan'],
    ['label' => 'Metode'],
    ['label' => 'Eksekutor'],
    ['label' => 'Nilai Aset'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($penghapusan_list)): ?>
<tr>
    <td colspan="8" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada data penghapusan</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($penghapusan_list as $h): 
    $img = !empty($h['img']) ? $h['img'] : 'assets/img/no-image.png';
?>
<tr>
    <td class="ps-4 py-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 44px; height: 44px;">
                <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($h['nama_aset'] ?? '-') ?></div>
                <span class="badge bg-light text-dark border" style="font-size: 0.65rem;"><?= htmlspecialchars($h['kode_aset'] ?? '-') ?></span>
            </div>
        </div>
    </td>
    <td>
        <div class="text-dark small fw-semibold"><?= htmlspecialchars($h['nama_kategori'] ?? '-') ?></div>
        <div class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($h['nama_lokasi'] ?? '-') ?></div>
    </td>
    <td>
        <?php if($h['tgl_penghapusan']): ?>
            <div class="small text-dark fw-medium"><?= date('d M Y', strtotime($h['tgl_penghapusan'])) ?></div>
        <?php else: ?>
            <span class="text-muted small">-</span>
        <?php endif; ?>
    </td>
    <td>
        <div class="text-dark small" style="max-width: 180px;">
            <?= htmlspecialchars($h['alasan_penghapusan'] ?? '-') ?>
        </div>
    </td>
    <td>
        <?php
        $metode = $h['metode_penghapusan'] ?? '-';
        $metode_class = match(strtolower($metode)) {
            'dijual'    => 'bg-soft-success',
            'hibah'     => 'bg-soft-primary',
            'dimusnahkan','musnah' => 'bg-soft-danger',
            default     => 'bg-soft-warning'
        };
        ?>
        <span class="badge-soft <?= $metode_class ?>"><?= htmlspecialchars($metode) ?></span>
    </td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $words = explode(' ', $h['nama_eksekutor'] ?? 'N/A');
                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
            ?>
            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width: 28px; height: 28px; font-size: 0.6rem; min-width: 28px;">
                <?= $initials ?>
            </div>
            <span class="small text-dark"><?= htmlspecialchars($h['nama_eksekutor'] ?? '-') ?></span>
        </div>
    </td>
    <td>
        <span class="fw-bold small text-dark">Rp <?= number_format($h['harga_perolehan'] ?? 0, 0, ',', '.') ?></span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Detail" onclick="detailPenghapusan(<?= $h['id_hapus'] ?>)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <strong class="text-danger"><?= $total_penghapusan ?></strong> Aset telah dihapuskan</span>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<!-- Modal Tambah Penghapusan -->
<div class="modal fade" id="tambahPenghapusanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-danger bg-opacity-10 px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-danger bg-opacity-25 rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-trash3 text-danger"></i>
                    </div>
                    <h6 class="modal-title fw-bold mb-0">Tambah Penghapusan Aset</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="?pg=penghapusan&fl=tambah">
                <div class="modal-body p-4">
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 small mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Perhatian: Penghapusan aset bersifat permanen. Pastikan data sudah benar sebelum menyimpan.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Aset yang Dihapus</label>
                            <select name="id_aset" class="form-select shadow-none" required>
                                <option value="">-- Pilih Aset --</option>
                                <?php foreach($aset_hapus as $a): ?>
                                    <option value="<?= $a['id_aset'] ?>">[<?= $a['kode_aset'] ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Eksekutor</label>
                            <select name="id_pegawai_eksekutor" class="form-select shadow-none" required>
                                <option value="">-- Pilih Eksekutor --</option>
                                <?php foreach($pegawai_list as $p): ?>
                                    <option value="<?= $p['id_pegawai'] ?>"><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal Penghapusan</label>
                            <input type="date" name="tgl_penghapusan" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Metode Penghapusan</label>
                            <select name="metode_penghapusan" class="form-select shadow-none" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Dijual">Dijual</option>
                                <option value="Hibah">Hibah</option>
                                <option value="Dimusnahkan">Dimusnahkan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Alasan Penghapusan</label>
                            <textarea name="alasan_penghapusan" class="form-control shadow-none" rows="3" placeholder="Jelaskan alasan penghapusan aset..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-3 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-3 fw-bold shadow-sm">
                        <i class="bi bi-trash3 me-1"></i> Hapus Aset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .action-btn:hover { transform: translateY(-2px); filter: brightness(0.9); }
    .fw-800 { font-weight: 800; }
</style>

<script>
// Search
document.getElementById('searchPenghapusan').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#penghapusanTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Detail
function detailPenghapusan(id) {
    Swal.fire({
        title: 'Detail Penghapusan',
        html: `<p class="text-muted">Menampilkan detail penghapusan #${id}</p>`,
        icon: 'info',
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#4f46e5',
        customClass: { popup: 'rounded-4' }
    });
}
</script>
