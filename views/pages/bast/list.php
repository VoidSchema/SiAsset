<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $bast_list sudah disiapkan oleh controller
?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Dokumen Serah Terima</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_bast ?></div>
                </div>
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Header content — hanya search, ditambah tombol Buat BAST untuk Admin
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchBast', 'Cari Dokumen...'); ?>
    <?php if ($is_admin): ?>
    <a href="?pg=bast&fl=tambah" class="btn btn-primary d-flex align-items-center gap-2 rounded-3 shadow-sm px-3">
        <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Buat Serah Terima</span>
    </a>
    <?php endif; ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Arsip Berita Acara Serah Terima Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('bastTable', [
    ['label' => 'No. BAST', 'class' => 'ps-4'],
    ['label' => 'Pihak Terkait'],
    ['label' => 'Petugas BAST'],
    ['label' => 'Tanggal'],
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
            <span class="small">Belum ada dokumen BAST.<br>BAST dibuat saat peminjaman disetujui atau penghapusan diproses.</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($bast_list as $b): ?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-2">
            <?php
            $icon_class = match($b['tipe_bast']) {
                'Peminjaman' => 'bg-info text-info',
                'Penghapusan' => 'bg-danger text-danger',
                'Penyerahan' => 'bg-success text-success',
                default => 'bg-secondary text-secondary'
            };
            $icon = match($b['tipe_bast']) {
                'Peminjaman' => 'bi-arrow-left-right',
                'Penghapusan' => 'bi-trash3',
                'Penyerahan' => 'bi-box-seam',
                default => 'bi-file-text'
            };
            ?>
            <div class="<?= $icon_class ?> bg-opacity-10 rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; min-width: 36px;">
                <i class="bi <?= $icon ?>" style="font-size: 0.85rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($b['no_bast']) ?></div>
                <div class="text-muted" style="font-size: 0.7rem;"><?= !empty($b['catatan_kondisi']) ? htmlspecialchars(substr($b['catatan_kondisi'], 0, 30)) . (strlen($b['catatan_kondisi']) > 30 ? '...' : '') : 'Tanpa catatan' ?></div>
            </div>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $words = explode(' ', $b['nama_pihak'] ?? 'N/A');
                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                $avatar_class = match($b['tipe_bast']) {
                    'Peminjaman' => 'bg-info text-info',
                    'Penghapusan' => 'bg-danger text-danger',
                    'Penyerahan' => 'bg-success text-success',
                    default => 'bg-secondary text-secondary'
                };
            ?>
            <div class="<?= $avatar_class ?> bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width: 30px; height: 30px; font-size: 0.65rem; min-width: 30px;">
                <?= $initials ?>
            </div>
            <span class="small fw-semibold text-dark"><?= htmlspecialchars($b['nama_pihak'] ?? 'N/A') ?></span>
        </div>
    </td>
    <td>
        <span class="small text-secondary"><?= htmlspecialchars($b['nama_petugas'] ?? 'N/A') ?></span>
    </td>
    <td>
        <div class="small text-dark fw-medium"><?= date('d M Y', strtotime($b['tgl_dibuat'])) ?></div>
        <div class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($b['tgl_dibuat'])) ?> WIB</div>
    </td>
    <td>
        <span class="badge bg-light text-dark border fw-bold rounded-pill px-3"><?= $b['jumlah_aset'] ?? 0 ?> item</span>
    </td>
    <td>
        <?php
        // Status dari referensi atau manual overrides
        $status_ref = $b['status_ref'] ?? '-';
        $status_config = match($status_ref) {
            'Proses'     => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Aktif'      => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Kembali'    => ['class' => 'bg-info',    'text' => 'text-info',    'icon' => 'bi-arrow-return-left'],
            'Terlambat'  => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-exclamation-triangle-fill'],
            'Pengajuan'  => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Menunggu'   => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
            default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
            <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $status_ref ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-1">
            <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" title="Lihat Dokumen">
                <i class="bi bi-eye"></i>
            </a>
            <?php if (($b['status_bast'] ?? '') === 'Disetujui'): ?>
                <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn" title="Cetak Dokumen (Buka detail lalu cetak)" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
                <a href="?pg=bast&fl=export&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" title="Export Excel" target="_blank">
                    <i class="bi bi-file-earmark-excel"></i>
                </a>
            <?php else: ?>
                <button class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn opacity-50" title="Menunggu persetujuan" disabled>
                    <i class="bi bi-printer"></i>
                </button>
                <button class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn opacity-50" title="Menunggu persetujuan" disabled>
                    <i class="bi bi-file-earmark-excel"></i>
                </button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>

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
    <span class="text-muted small ms-md-auto d-none d-md-inline">Total <strong class="text-primary"><?= $total_bast ?></strong> Dokumen BAST</span>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationControls">
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<style>
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .action-btn:hover { transform: translateY(-2px); filter: brightness(0.9); }
    .fw-800 { font-weight: 800; }
</style>

<script>
// Pagination and Search Client-side
const table = document.getElementById('bastTable');
const tbody = table ? table.querySelector('tbody') : null;
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchBast');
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
</script>
