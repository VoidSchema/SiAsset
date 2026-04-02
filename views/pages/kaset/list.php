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
    <?php renderButton("?pg=kaset&fl=tambah", "Tambah") ?>
</div>
<?php
$header_content = ob_get_clean();
?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Aset Inventaris</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_aset ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Tersedia & Siap Eksekusi</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $tersedia_aset ?></div>
                </div>
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check2-all"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Sedang Dipinjam</div>
                    <div class="fs-4 fw-800 text-warning mt-1"><?= $dipinjam_aset ?></div>
                </div>
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Kondisi Rusak / Perbaikan</div>
                    <div class="fs-4 fw-800 text-danger mt-1"><?= $rusak_aset + $maintenance_aset ?></div>
                </div>
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-wrench-adjustable"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
renderCardStart('Manajemen Aset Inventaris', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('assetTable', [
    ['label' => 'Aset & Identitas', 'class' => 'ps-4'],
    ['label' => 'Kategori & Lokasi'],
    ['label' => 'Status'],
    ['label' => 'Kondisi'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($assets as $a): 
    $img = !empty($a['foto_aset']) ? $a['foto_aset'] : 'assets/img/no-image.png';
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
       
    </td>
    <td>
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
            
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex flex-column flex-md-row justify-content-between align-items-center bg-white gap-3">
    <div class="d-flex align-items-center gap-2">
        <select class="form-select form-select-sm" id="rowsPerPageSelect" style="width: 75px;">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="all">Semua</option>
        </select>
        <span class="text-muted small">Menampilkan data</span>
    </div>
    <span class="text-muted small ms-md-auto d-none d-md-inline">Total <strong class="text-primary"><?= count($assets) ?></strong> data</span>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationControls">
        </ul>
    </nav>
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
// Pagination and Search Client-side yang efisien
const table = document.getElementById('assetTable');
const tbody = table.querySelector('tbody');
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchAsset');
    const paginationControls = document.getElementById('paginationControls');
    const rowsPerPageSelect = document.getElementById('rowsPerPageSelect');
    let rowsPerPage = 10;
    let currentPage = 1;
    let filteredRows = [...rows];

    function renderTable() {
        rows.forEach(row => row.style.display = 'none');
        rowsPerPage = rowsPerPageSelect && rowsPerPageSelect.value !== 'all' ? parseInt(rowsPerPageSelect.value) : -1;
        
        const start = (currentPage - 1) * (rowsPerPage === -1 ? filteredRows.length : rowsPerPage);
        const end = rowsPerPage === -1 ? filteredRows.length : start + rowsPerPage;
        
        filteredRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });
        updatePagination();
    }

    function updatePagination() {
        if (!paginationControls) return;
        paginationControls.innerHTML = '';
        if (rowsPerPage === -1 || filteredRows.length === 0) return;
        
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        if (totalPages <= 1) return;
        
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<a class="page-link border-0 bg-transparent" href="#" data-page="${currentPage - 1}">Prev</a>`;
        paginationControls.appendChild(prevLi);
        
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement('li');
            li.className = `page-item ${currentPage === i ? 'active' : ''}`;
            li.innerHTML = `<a class="page-link ${currentPage === i ? 'border rounded-2' : 'border-0 bg-transparent'}" href="#" data-page="${i}">${i}</a>`;
            paginationControls.appendChild(li);
        }
        
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        nextLi.innerHTML = `<a class="page-link border-0 bg-transparent" href="#" data-page="${currentPage + 1}">Next</a>`;
        paginationControls.appendChild(nextLi);
        
        paginationControls.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const parent = e.target.parentElement;
                if (parent.classList.contains('disabled') || parent.classList.contains('active')) return;
                currentPage = parseInt(e.target.getAttribute('data-page'));
                renderTable();
            });
        });
    }

    if (rowsPerPageSelect) {
        rowsPerPageSelect.addEventListener('change', function() {
            currentPage = 1;
            renderTable();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            filteredRows = rows.filter(row => {
                return row.innerText.toLowerCase().includes(filter);
            });
            currentPage = 1;
            renderTable();
        });
    }

    renderTable();
}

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
