<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $pinjam_list sudah disiapkan oleh controller

// Flash messages
$flash_status = $_GET['status'] ?? '';
$flash_msg = $_GET['msg'] ?? '';
$session_errors = $_SESSION['kpinjam_errors'] ?? [];
if (isset($_SESSION['kpinjam_errors'])) unset($_SESSION['kpinjam_errors']);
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Peminjaman</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_pinjam ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-clipboard-data"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Proses</div>
                    <div class="fs-4 fw-800 text-warning mt-1"><?= $pinjam_proses ?></div>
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
                    <div class="fs-4 fw-800 text-success mt-1"><?= $pinjam_aktif ?></div>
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
                    <div class="fs-4 fw-800 text-info mt-1"><?= $pinjam_kembali ?></div>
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
    <?php renderTableSearch('searchPinjam', 'Cari Peminjaman...'); ?>
    <?php renderButton("?pg=kpinjam&fl=tambah", "Tambah Peminjaman") ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Manajemen Peminjaman Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('pinjamTable', [
    ['label' => 'No. Peminjaman', 'class' => 'ps-4'],
    ['label' => 'Peminjam'],
    ['label' => 'Penanggung Jawab'],
    ['label' => 'Tanggal Pinjam'],
    ['label' => 'Rencana Kembali'],
    ['label' => 'Jumlah Aset'],
    ['label' => 'Status'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($pinjam_list)): ?>
<tr>
    <td colspan="8" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada data peminjaman</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($pinjam_list as $b): ?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary bg-opacity-10 text-primary rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; min-width: 36px;">
                <i class="bi bi-clipboard-check" style="font-size: 0.85rem;"></i>
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;">PJM-<?= str_pad($b['id_pinjam'], 4, '0', STR_PAD_LEFT) ?></div>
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
        <div class="d-flex justify-content-end gap-1">
            <?php if($b['status_peminjaman'] === 'Proses'): ?>
            <form method="POST" action="?pg=kpinjam&fl=list" class="d-inline m-0 p-0">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="new_status" value="Aktif">
                <input type="hidden" name="id_pinjam" value="<?= $b['id_pinjam'] ?>">
                <button type="submit" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" title="Setujui (Aktifkan)">
                    <i class="bi bi-check-lg"></i>
                </button>
            </form>
            <?php endif; ?>
            <a href="?pg=kpinjam&fl=detail&id=<?= $b['id_pinjam'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Detail">
                <i class="bi bi-eye"></i>
            </a>
            <a href="?pg=kpinjam&fl=cetak&id=<?= $b['id_pinjam'] ?>" target="_blank" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Cetak Bukti Peminjaman">
                <i class="bi bi-printer"></i>
            </a>
            <button type="button" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Hapus" onclick="hapusPinjam(<?= $b['id_pinjam'] ?>, 'PJM-<?= str_pad($b['id_pinjam'], 4, '0', STR_PAD_LEFT) ?>')">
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
    <span class="text-muted small ms-md-auto d-none d-md-inline">Total <strong class="text-primary"><?= $total_pinjam ?></strong> Peminjaman terdaftar</span>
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
const table = document.getElementById('pinjamTable');
const tbody = table ? table.querySelector('tbody') : null;
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchPinjam');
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

// Hapus Peminjaman
function hapusPinjam(id, noPinjam) {
    Swal.fire({
        title: 'Hapus Peminjaman?',
        html: `Anda akan menghapus <strong>${noPinjam}</strong>. Data yang sudah dihapus tidak dapat dikembalikan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=kpinjam&fl=hapus&id=' + id;
        }
    });
}
</script>
