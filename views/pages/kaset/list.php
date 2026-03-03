<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $assets sudah disiapkan oleh controller

// Header content
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchAsset', 'Cari Aset...'); ?>
    <a href="?pg=kaset&fl=tambah" class="btn btn-primary btn-sm px-3 shadow-sm rounded-pill">
        <i class="bi bi-plus-lg me-1"></i>Tambah Aset
    </a>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Manajemen Aset Inventaris', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('assetTable', [
    ['label' => 'Aset & Identitas', 'class' => 'ps-4'],
    ['label' => 'Kategori & Lokasi'],
    ['label' => 'Status & Kondisi'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($assets as $a): 
    $img = !empty($a['img']) ? $a['img'] : 'assets/img/no-image.png';
    $detail_url = "index.php?pg=kaset&fl=detail&id=" . $a['id_aset'];
?>
<tr>
    <td class="ps-4 py-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 52px; height: 52px;">
                <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
            </div>
            <div>
                <a href="<?= $detail_url ?>" class="fw-bold text-dark text-decoration-none hover-primary fs-6"><?= htmlspecialchars($a['nama_aset']) ?></a>
                <div class="text-muted small d-flex align-items-center">
                    <span class="badge bg-light text-dark border me-2"><?= htmlspecialchars($a['kode_aset']) ?></span>
                </div>
            </div>
        </div>
    </td>
    <td>
        <div class="text-dark small fw-semibold"><?= htmlspecialchars($a['nama_kategori'] ?? 'Tanpa Kategori') ?></div>
        <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($a['nama_lokasi'] ?? 'Tanpa Lokasi') ?></div>
    </td>
    <td>
        <div class="mb-1">
            <?php
            $status_class = match($a['status_aset']) {
                'Tersedia' => 'bg-success',
                'Dipinjam' => 'bg-warning',
                'Maintenance' => 'bg-info',
                'Dihapuskan' => 'bg-danger',
                default => 'bg-secondary'
            };
            ?>
            <span class="badge <?= $status_class ?> bg-opacity-10 text-<?= str_replace('bg-', '', $status_class) ?> border border-<?= str_replace('bg-', '', $status_class) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
                <?= $a['status_aset'] ?>
            </span>
        </div>
        <?php
        $kondisi_class = match($a['kondisi_aset']) {
            'Sangat Baik', 'Baik' => 'text-success',
            'Rusak Ringan' => 'text-warning',
            'Rusak Berat' => 'text-danger',
            default => 'text-muted'
        };
        ?>
        <div class="extra-small fw-bold <?= $kondisi_class ?>"><?= $a['kondisi_aset'] ?></div>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-sm text-info bg-info bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Quick QR View"
                    onclick="showQR('<?= $a['nama_aset'] ?>', '<?= $detail_url ?>', '<?= $a['kode_aset'] ?>')">
                <i class="bi bi-qr-code"></i>
            </button>
            <a href="<?= $detail_url ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" title="View Detail">
                <i class="bi bi-eye"></i>
            </a>
            <a href="?pg=kaset&fl=edit&id=<?= $a['id_aset'] ?>" class="btn btn-sm text-warning bg-warning bg-opacity-10 border-0 rounded-2 action-btn" title="Edit">
                <i class="bi bi-pencil"></i>
            </a>
            <a href="?pg=kaset&fl=hapus&id=<?= $a['id_aset'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" title="Delete" onclick="return confirm('Hapus aset ini?')">
                <i class="bi bi-trash"></i>
            </a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <span class="fw-bold text-primary"><?= count($assets) ?></span> Aset terdaftar</span>
</div>

<?php renderCardEnd(); ?>

<!-- QR Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" id="qrModalTitle">Asset QR</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="modal-qrcode" class="d-inline-block p-3 bg-white rounded-3 shadow-sm border mb-3"></div>
                <div id="qrModalCode" class="small text-muted fw-bold"></div>
                <div class="mt-4">
                    <a id="qrDetailBtn" href="#" class="btn btn-primary btn-sm rounded-pill w-100">Cek Detail Lengkap</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const searchInput = document.getElementById('searchAsset');
const table = document.getElementById('assetTable');
const rows = table.tBodies[0].rows;
let qrGenerator = null;

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    for (let row of rows) {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    }
});

function showQR(name, url, code) {
    const modal = new bootstrap.Modal(document.getElementById('qrModal'));
    document.getElementById('qrModalTitle').innerText = name;
    document.getElementById('qrModalCode').innerText = code;
    document.getElementById('qrDetailBtn').href = url;
    
    // Clear previous QR
    document.getElementById('modal-qrcode').innerHTML = "";
    
    // Generate new QR (Absolute URL for scanning)
    const absoluteUrl = window.location.origin + window.location.pathname.replace('index.php', '') + url;
    
    new QRCode(document.getElementById("modal-qrcode"), {
        text: absoluteUrl,
        width: 160,
        height: 160,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    
    modal.show();
}
</script>

<style>
    .hover-primary:hover { color: var(--bs-primary) !important; }
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .action-btn:hover { transform: translateY(-2px); filter: brightness(0.9); }
    .extra-small { font-size: 0.7rem; }
</style>
