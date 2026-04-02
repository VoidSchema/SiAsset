<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';
?>

<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-premium bg-primary text-white border-0" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 fw-bold">Persetujuan BAST Saya</h5>
                    <p class="mb-0 text-white-50 small">Dokumen Berita Acara Serah Terima yang melibatkan Anda sebagai Penyerah atau Penerima.</p>
                </div>
                <div class="text-end">
                    <div class="fs-2 fw-800"><?= $menunggu_count ?></div>
                    <div class="small text-white-50 text-uppercase" style="letter-spacing: 0.05em;">Perlu Respon</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchBast', 'Cari Dokumen...'); ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Daftar Dokumen BAST Anda', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('bastTable', [
    ['label' => 'No. BAST', 'class' => 'ps-4'],
    ['label' => 'Tipe'],
    ['label' => 'Pihak Terkait'],
    ['label' => 'Tanggal'],
    ['label' => 'Status Dokumen'],
    ['label' => 'Aksi Anda', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($bast_list)): ?>
<tr>
    <td colspan="6" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada dokumen BAST yang terkait dengan Anda.</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($bast_list as $b): ?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-2">
            <?php
            $icon = match($b['tipe_bast']) {
                'Peminjaman' => 'bi-arrow-left-right',
                'Penghapusan' => 'bi-trash3',
                'Penyerahan' => 'bi-box-seam',
                default => 'bi-file-text'
            };
            ?>
            <div class="bg-secondary bg-opacity-10 text-secondary rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; min-width: 36px;">
                <i class="bi <?= $icon ?>" style="font-size: 0.85rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($b['no_bast']) ?></div>
                <div class="text-muted" style="font-size: 0.7rem;"><?= !empty($b['catatan_kondisi']) ? htmlspecialchars(substr($b['catatan_kondisi'], 0, 30)) . (strlen($b['catatan_kondisi']) > 30 ? '...' : '') : 'Tanpa catatan' ?></div>
            </div>
        </div>
    </td>
    <td>
        <span class="badge bg-light text-dark border rounded-pill px-2" style="font-size: 0.7rem;">
            <?= $b['tipe_bast'] ?>
        </span>
    </td>
    <td>
        <span class="small fw-semibold text-dark"><?= htmlspecialchars($b['nama_pihak'] ?? 'N/A') ?></span>
    </td>
    <td>
        <div class="small text-dark fw-medium"><?= date('d M Y', strtotime($b['tgl_dibuat'])) ?></div>
    </td>
    <td>
        <?php
        $status_config = match($b['status_bast']) {
            'Menunggu'   => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
            default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-2">
            <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $b['status_bast'] ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-1">
            <?php if($b['action_needed']): ?>
                <button type="button" class="btn btn-sm btn-primary rounded-pill shadow-sm px-3" style="font-size: 0.75rem;" onclick="showApproveModal(<?= $b['id_bast'] ?>, '<?= $b['role_as'] ?>', '<?= htmlspecialchars($b['no_bast']) ?>', '<?= htmlspecialchars($b['action_label']) ?>')">
                    <i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($b['action_label']) ?>
                </button>
            <?php else: ?>
                <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-secondary bg-light border rounded-pill px-3" style="font-size: 0.75rem;">
                    <i class="bi bi-eye"></i> Detail
                </a>
            <?php endif; ?>

            <?php if (($b['status_bast'] ?? '') === 'Disetujui'): ?>
                <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2" style="width: 31px; height: 31px; padding:0; display: inline-flex; align-items: center; justify-content: center;" title="Cetak Dokumen" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
                <a href="?pg=bast&fl=export&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2" style="width: 31px; height: 31px; padding:0; display: inline-flex; align-items: center; justify-content: center;" title="Export Excel" target="_blank">
                    <i class="bi bi-file-earmark-excel"></i>
                </a>
            <?php else: ?>
                <button class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 opacity-50" style="width: 31px; height: 31px; padding:0; display: inline-flex; align-items: center; justify-content: center;" title="Menunggu persetujuan" disabled>
                    <i class="bi bi-printer"></i>
                </button>
                <button class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 opacity-50" style="width: 31px; height: 31px; padding:0; display: inline-flex; align-items: center; justify-content: center;" title="Menunggu persetujuan" disabled>
                    <i class="bi bi-file-earmark-excel"></i>
                </button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>
<?php renderCardEnd(); ?>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="approveModalLabel">Konfirmasi Persetujuan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
          <div class="modal-body">
            <p>Anda yakin ingin menyetujui dokumen BAST <strong id="approveModalNobast" class="text-primary"></strong>?</p>
            <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-1"></i>Tindakan ini akan mencatat tanggal dan nama Anda sebagai bukti persetujuan sah dari aksi ini.</p>
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="id_bast" id="approveModalIdBast" value="">
            <input type="hidden" name="role_as" id="approveModalRoleAs" value="">
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" id="approveModalBtnSubmit">
                <i class="bi bi-check-circle me-1"></i>Ya, Setujui
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function showApproveModal(id_bast, role_as, no_bast, action_label) {
    document.getElementById('approveModalIdBast').value = id_bast;
    document.getElementById('approveModalRoleAs').value = role_as;
    document.getElementById('approveModalNobast').innerText = no_bast;
    document.getElementById('approveModalBtnSubmit').innerHTML = '<i class="bi bi-check-circle me-1"></i> ' + action_label;
    
    var approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
    approveModal.show();
}

// Search Client-side
const table = document.getElementById('bastTable');
if (table) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchBast');

    if (searchInput && rows.length > 0) {
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            rows.forEach(row => {
                if(row.innerText.toLowerCase().includes(filter)) row.style.display = '';
                else row.style.display = 'none';
            });
        });
    }
}
</script>
