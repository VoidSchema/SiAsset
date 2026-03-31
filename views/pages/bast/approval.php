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
        <?php if($b['action_needed']): ?>
            <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm px-3" style="font-size: 0.75rem;">
                <i class="bi bi-check-circle me-1"></i><?= $b['action_label'] ?>
            </a>
        <?php else: ?>
            <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-secondary bg-light border rounded-pill px-3" style="font-size: 0.75rem;">
                <i class="bi bi-eye"></i> Detail
            </a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>
<?php renderCardEnd(); ?>

<script>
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
