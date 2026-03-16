<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $bast_list sudah disiapkan oleh controller

// Flash messages
$flash_status = $_GET['status'] ?? '';
$flash_msg = $_GET['msg'] ?? '';
$session_errors = $_SESSION['bast_errors'] ?? [];
if (isset($_SESSION['bast_errors'])) unset($_SESSION['bast_errors']);
?>

<?php if ($flash_status === 'success' && $flash_msg): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= htmlspecialchars($flash_msg, ENT_QUOTES) ?>',
        timer: 2500,
        showConfirmButton: false,
        customClass: { popup: 'rounded-4' }
    });
});
</script>
<?php endif; ?>

<?php if ($flash_status === 'error' || !empty($session_errors)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= htmlspecialchars($flash_msg ?: implode(", ", $session_errors), ENT_QUOTES) ?>',
        customClass: { popup: 'rounded-4' }
    });
});
</script>
<?php endif; ?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total BAST</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_bast ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Proses</div>
                    <div class="fs-4 fw-800 text-warning mt-1"><?= $bast_proses ?></div>
                </div>
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Aktif</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $bast_aktif ?></div>
                </div>
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Dikembalikan</div>
                    <div class="fs-4 fw-800 text-info mt-1"><?= $bast_kembali ?></div>
                </div>
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-arrow-return-left"></i>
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
    <?php renderTableSearch('searchBast', 'Cari BAST...'); ?>
    <button type="button" class="btn btn-primary btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahBastModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah BAST
    </button>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Berita Acara Serah Terima (BAST)', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('bastTable', [
    ['label' => 'No. BAST', 'class' => 'ps-4'],
    ['label' => 'Peminjam'],
    ['label' => 'Penanggung Jawab'],
    ['label' => 'Tanggal Pinjam'],
    ['label' => 'Rencana Kembali'],
    ['label' => 'Jumlah Aset'],
    ['label' => 'Status'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($bast_list)): ?>
<tr>
    <td colspan="8" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada data BAST</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($bast_list as $b): ?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; min-width: 36px;">
                <i class="bi bi-file-earmark-text" style="font-size: 0.85rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;">BAST-<?= str_pad($b['id_pinjam'], 4, '0', STR_PAD_LEFT) ?></div>
                <div class="text-muted" style="font-size: 0.7rem;"><?= !empty($b['catatan']) ? htmlspecialchars(substr($b['catatan'], 0, 30)) . (strlen($b['catatan']) > 30 ? '...' : '') : 'Tanpa catatan' ?></div>
            </div>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $words = explode(' ', $b['nama_peminjam'] ?? 'N/A');
                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
            ?>
            <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width: 30px; height: 30px; font-size: 0.65rem; min-width: 30px;">
                <?= $initials ?>
            </div>
            <span class="small fw-semibold text-dark"><?= htmlspecialchars($b['nama_peminjam'] ?? 'N/A') ?></span>
        </div>
    </td>
    <td>
        <span class="small text-secondary"><?= htmlspecialchars($b['nama_pemberi'] ?? 'N/A') ?></span>
    </td>
    <td>
        <div class="small text-dark fw-medium"><?= date('d M Y', strtotime($b['tgl_pinjam'])) ?></div>
        <div class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($b['tgl_pinjam'])) ?> WIB</div>
    </td>
    <td>
        <?php if($b['tgl_kembali_rencana']): ?>
            <div class="small text-dark"><?= date('d M Y', strtotime($b['tgl_kembali_rencana'])) ?></div>
        <?php else: ?>
            <span class="text-muted small">-</span>
        <?php endif; ?>
    </td>
    <td>
        <span class="badge bg-light text-dark border fw-bold rounded-pill px-3"><?= $b['jumlah_aset'] ?> item</span>
    </td>
    <td>
        <?php
        $status_config = match($b['status_peminjaman']) {
            'Proses'    => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Aktif'     => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Kembali'   => ['class' => 'bg-info',    'text' => 'text-info',    'icon' => 'bi-arrow-return-left'],
            'Terlambat' => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-exclamation-triangle-fill'],
            default     => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
            <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $b['status_peminjaman'] ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=bast&fl=detail&id=<?= $b['id_pinjam'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Detail">
                <i class="bi bi-eye"></i>
            </a>
            <button type="button" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Hapus" onclick="hapusBast(<?= $b['id_pinjam'] ?>, 'BAST-<?= str_pad($b['id_pinjam'], 4, '0', STR_PAD_LEFT) ?>')">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <strong class="text-primary"><?= $total_bast ?></strong> Berita Acara terdaftar</span>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<!-- Modal Tambah BAST -->
<div class="modal fade" id="tambahBastModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-primary bg-opacity-10 px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary bg-opacity-25 rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-file-earmark-plus text-primary"></i>
                    </div>
                    <h6 class="modal-title fw-bold mb-0">Buat BAST Baru</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="?pg=bast&fl=tambah">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Peminjam</label>
                            <select name="id_pegawai_peminjam" class="form-select shadow-none" required>
                                <option value="">-- Pilih Peminjam --</option>
                                <?php foreach($pegawai_list as $p): ?>
                                    <option value="<?= $p['id_pegawai'] ?>"><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Penanggung Jawab</label>
                            <select name="id_pegawai_pemberi" class="form-select shadow-none" required>
                                <option value="">-- Pilih PJ --</option>
                                <?php foreach($pegawai_list as $p): ?>
                                    <option value="<?= $p['id_pegawai'] ?>"><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal Pinjam</label>
                            <input type="datetime-local" name="tgl_pinjam" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Rencana Kembali</label>
                            <input type="datetime-local" name="tgl_kembali_rencana" class="form-control shadow-none">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Aset yang Dipinjam</label>
                            <select name="aset_ids[]" class="form-select shadow-none" multiple size="4" required>
                                <?php foreach($aset_tersedia as $a): ?>
                                    <option value="<?= $a['id_aset'] ?>">[<?= $a['kode_aset'] ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Tahan Ctrl untuk memilih beberapa aset</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Catatan</label>
                            <textarea name="catatan" class="form-control shadow-none" rows="2" placeholder="Catatan tambahan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-3 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold shadow-sm">
                        <i class="bi bi-file-earmark-plus me-1"></i> Buat BAST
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
document.getElementById('searchBast').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#bastTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Hapus BAST
function hapusBast(id, noBast) {
    Swal.fire({
        title: 'Hapus BAST?',
        html: `Anda akan menghapus <strong>${noBast}</strong>. Data yang sudah dihapus tidak dapat dikembalikan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=bast&fl=hapus&id=' + id;
        }
    });
}


</script>
