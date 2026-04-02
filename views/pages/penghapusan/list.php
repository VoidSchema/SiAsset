<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $penghapusan_list sudah disiapkan oleh controller

// Flash messages
$flash_status = $_GET['status'] ?? '';
$flash_msg = $_GET['msg'] ?? '';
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

<?php if ($flash_status === 'error'): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= htmlspecialchars($flash_msg, ENT_QUOTES) ?>',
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Penghapusan</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_penghapusan ?></div>
                </div>
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-trash3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Pengajuan</div>
                    <div class="fs-4 fw-800 text-warning mt-1"><?= $hapus_pengajuan ?></div>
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Disetujui</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $hapus_disetujui ?></div>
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Ditolak</div>
                    <div class="fs-4 fw-800 text-danger mt-1"><?= $hapus_ditolak ?></div>
                </div>
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-x-circle"></i>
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
    <?php renderTableSearch('searchHapus', 'Cari Penghapusan...'); ?>
    <?php renderButton("?pg=penghapusan&fl=tambah", "Tambah Penghapusan") ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Manajemen Penghapusan Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('hapusTable', [
    ['label' => 'No. Penghapusan', 'class' => 'ps-4'],
    ['label' => 'Eksekutor'],
    ['label' => 'Tanggal'],
    ['label' => 'Jumlah Aset'],
    ['label' => 'Status'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($penghapusan_list)): ?>
<tr>
    <td colspan="6" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada data penghapusan</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($penghapusan_list as $h): ?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-danger bg-opacity-10 text-danger rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; min-width: 36px;">
                <i class="bi bi-trash3" style="font-size: 0.85rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;">HPS-<?= str_pad($h['id_hapus'], 4, '0', STR_PAD_LEFT) ?></div>
                <div class="text-muted" style="font-size: 0.7rem;"><?= !empty($h['alasan_umum']) ? htmlspecialchars(substr($h['alasan_umum'], 0, 30)) . (strlen($h['alasan_umum']) > 30 ? '...' : '') : 'Tanpa alasan' ?></div>
            </div>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $words = explode(' ', $h['nama_eksekutor'] ?? 'N/A');
                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
            ?>
            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width: 30px; height: 30px; font-size: 0.65rem; min-width: 30px;">
                <?= $initials ?>
            </div>
            <span class="small fw-semibold text-dark"><?= htmlspecialchars($h['nama_eksekutor'] ?? 'N/A') ?></span>
        </div>
    </td>
    <td>
        <div class="small text-dark fw-medium"><?= date('d M Y', strtotime($h['tgl_penghapusan'])) ?></div>
        <div class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($h['tgl_penghapusan'])) ?> WIB</div>
    </td>
    <td>
        <span class="badge bg-light text-dark border fw-bold rounded-pill px-3"><?= $h['jumlah_aset'] ?> item</span>
    </td>
    <td>
        <?php
        $status_config = match($h['status_penghapusan']) {
            'Pengajuan'  => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
            'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
            default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
            <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $h['status_penghapusan'] ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-1">
            <a href="?pg=penghapusan&fl=detail&id=<?= $h['id_hapus'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Detail">
                <i class="bi bi-eye"></i>
            </a>
            
            <?php if (($h['status_penghapusan'] ?? '') === 'Disetujui'): ?>
                <a href="?pg=penghapusan&fl=cetak&id=<?= $h['id_hapus'] ?>" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn" title="Cetak Dokumen" target="_blank">
                    <i class="bi bi-printer"></i>
                </a>
            <?php else: ?>
                <button class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn opacity-50" title="Persetujuan Belum Selesai" disabled>
                    <i class="bi bi-printer"></i>
                </button>
            <?php endif; ?>

            <button type="button" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Hapus" onclick="hapusPenghapusan(<?= $h['id_hapus'] ?>, 'HPS-<?= str_pad($h['id_hapus'], 4, '0', STR_PAD_LEFT) ?>')">
                <i class="bi bi-trash"></i>
            </button>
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
    <span class="text-muted small ms-md-auto d-none d-md-inline">Total <strong class="text-danger"><?= $total_penghapusan ?></strong> Penghapusan terdaftar</span>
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
const table = document.getElementById('hapusTable');
const tbody = table ? table.querySelector('tbody') : null;
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchHapus');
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

// Hapus Penghapusan
function hapusPenghapusan(id, noHapus) {
    Swal.fire({
        title: 'Hapus Pengajuan?',
        html: `Anda akan menghapus <strong>${noHapus}</strong>. Data yang sudah dihapus tidak dapat dikembalikan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=penghapusan&fl=hapus&id=' + id;
        }
    });
}
</script>
