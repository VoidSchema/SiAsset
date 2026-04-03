<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $perbaikan_list sudah disiapkan oleh controller
?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Perbaikan</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_perbaikan ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-wrench-adjustable-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Dalam Perbaikan</div>
                    <div class="fs-4 fw-800 text-warning mt-1"><?= $perbaikan_aktif ?></div>
                </div>
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Selesai</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $perbaikan_selesai ?></div>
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Biaya</div>
                    <div class="fs-6 fw-800 text-dark mt-1">Rp <?= number_format($total_biaya, 0, ',', '.') ?></div>
                </div>
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-cash-stack"></i>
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
    <?php renderTableSearch('searchPerbaikan', 'Cari perbaikan...'); ?>
    <?php if (in_array(strtolower($_SESSION['role'] ?? ''), ['teknisi', 'admin'])): ?>
    <button type="button" class="btn btn-primary btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahPerbaikanModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Perbaikan
    </button>
    <?php endif; ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Daftar Perbaikan / Maintenance Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('perbaikanTable', [
    ['label' => 'Aset', 'class' => 'ps-4'],
    ['label' => 'Teknisi PJ'],
    ['label' => 'Periode'],
    ['label' => 'Kerusakan'],
    ['label' => 'Biaya'],
    ['label' => 'Status'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php if(empty($perbaikan_list)): ?>
<tr>
    <td colspan="7" class="text-center py-5">
        <div class="text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <span class="small">Belum ada data perbaikan</span>
        </div>
    </td>
</tr>
<?php endif; ?>

<?php foreach($perbaikan_list as $m): 
    $img = !empty($m['img']) ? $m['img'] : 'assets/img/no-image.png';
?>
<tr>
    <td class="ps-4 py-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 overflow-hidden border shadow-sm" style="width: 44px; height: 44px;">
                <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
            </div>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($m['nama_aset'] ?? '-') ?></div>
                <div class="d-flex align-items-center gap-1">
                    <span class="badge bg-light text-dark border" style="font-size: 0.65rem;"><?= htmlspecialchars($m['kode_aset'] ?? '-') ?></span>
                    <?php
                    $kondisi_class = match($m['kondisi_aset'] ?? '') {
                        'Sangat Baik', 'Baik' => 'text-success',
                        'Rusak Ringan' => 'text-warning',
                        'Rusak Berat' => 'text-danger',
                        default => 'text-muted'
                    };
                    ?>
                    <span class="<?= $kondisi_class ?>" style="font-size: 0.65rem; font-weight: 600;"><?= $m['kondisi_aset'] ?? '-' ?></span>
                </div>
            </div>
        </div>
    </td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <?php 
                $words = explode(' ', $m['nama_teknisi'] ?? 'N/A');
                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
            ?>
            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width: 30px; height: 30px; font-size: 0.65rem; min-width: 30px;">
                <?= $initials ?>
            </div>
            <div>
                <span class="small fw-semibold text-dark"><?= htmlspecialchars($m['nama_teknisi'] ?? '-') ?></span>
                <div class="text-muted" style="font-size: 0.65rem;"><?= htmlspecialchars($m['nama_kategori'] ?? '') ?></div>
            </div>
        </div>
    </td>
    <td>
        <div class="small text-dark fw-medium"><?= $m['tgl_mulai'] ? date('d M Y', strtotime($m['tgl_mulai'])) : '-' ?></div>
        <?php if($m['tgl_selesai']): ?>
            <div class="text-muted" style="font-size: 0.7rem;">
                <i class="bi bi-arrow-right me-1"></i><?= date('d M Y', strtotime($m['tgl_selesai'])) ?>
            </div>
            <?php 
                $days = (new DateTime($m['tgl_selesai']))->diff(new DateTime($m['tgl_mulai']))->days;
            ?>
            <span class="badge bg-light text-dark border" style="font-size: 0.6rem;"><?= $days ?> hari</span>
        <?php else: ?>
            <div class="text-warning small" style="font-size: 0.7rem;">
                <i class="bi bi-clock me-1"></i>Masih berlangsung
            </div>
        <?php endif; ?>
    </td>
    <td>
        <div class="text-dark small" style="max-width: 200px;">
            <?= htmlspecialchars(substr($m['keterangan_kerusakan'] ?? '-', 0, 60)) ?><?= strlen($m['keterangan_kerusakan'] ?? '') > 60 ? '...' : '' ?>
        </div>
    </td>
    <td>
        <span class="fw-bold small text-dark">Rp <?= number_format($m['biaya'] ?? 0, 0, ',', '.') ?></span>
    </td>
    <td>
        <?php
        $status_config = match($m['status_maintenance']) {
            'Dalam Perbaikan' => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-gear-wide-connected'],
            'Selesai'         => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
            'Gagal'           => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
            default           => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
            <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $m['status_maintenance'] ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-1">
            <button type="button" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Detail" onclick="detailPerbaikan(<?= $m['id_maintenance'] ?>)">
                <i class="bi bi-eye"></i>
            </button>
            <?php if($m['status_maintenance'] === 'Dalam Perbaikan' && strtolower($_SESSION['role'] ?? '') === 'admin'): ?>
            <button type="button" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Selesaikan" onclick="selesaikanPerbaikan(<?= $m['id_maintenance'] ?>, '<?= htmlspecialchars($m['nama_aset'] ?? '', ENT_QUOTES) ?>')">
                <i class="bi bi-check-lg"></i>
            </button>
            <?php endif; ?>
            
            <!-- Tambahan: Print Button -->
            <?php if($m['status_maintenance'] === 'Selesai'): ?>
            <a href="?pg=perbaikan&fl=cetak&id=<?= $m['id_maintenance'] ?>" target="_blank" class="btn btn-sm text-secondary bg-secondary bg-opacity-10 border-0 rounded-2 action-btn" title="Cetak Surat Perbaikan">
                <i class="bi bi-printer"></i>
            </a>
            <?php endif; ?>

            <button type="button" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
                    title="Hapus" onclick="hapusPerbaikan(<?= $m['id_maintenance'] ?>, '<?= htmlspecialchars($m['nama_aset'] ?? '', ENT_QUOTES) ?>')">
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
    <span class="text-muted small ms-md-auto d-none d-md-inline">Total <strong class="text-primary"><?= $total_perbaikan ?></strong> Data perbaikan <?php if($perbaikan_aktif > 0): ?> · <span class="text-warning fw-bold"><?= $perbaikan_aktif ?></span> sedang berjalan<?php endif; ?></span>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationControls">
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<?php if (in_array(strtolower($_SESSION['role'] ?? ''), ['teknisi', 'admin'])): ?>
<!-- Modal Tambah Perbaikan -->
<div class="modal fade" id="tambahPerbaikanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-warning bg-opacity-10 px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-warning bg-opacity-25 rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-wrench-adjustable text-warning"></i>
                    </div>
                    <h6 class="modal-title fw-bold mb-0">Tambah Data Perbaikan</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="?pg=perbaikan&fl=tambah">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Aset yang Diperbaiki</label>
                            <select name="id_aset" class="form-select shadow-none" required>
                                <option value="">-- Pilih Aset --</option>
                                <?php foreach($aset_list as $a): ?>
                                    <option value="<?= $a['id_aset'] ?>">[<?= $a['kode_aset'] ?>] <?= htmlspecialchars($a['nama_aset']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Teknisi Penanggung Jawab</label>
                            <select name="id_pegawai_pj" class="form-select shadow-none" required>
                                <option value="">-- Pilih Teknisi --</option>
                                <?php foreach($pegawai_list as $p): ?>
                                    <option value="<?= $p['id_pegawai'] ?>"><?= htmlspecialchars($p['nama_lengkap']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" class="form-control shadow-none" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Estimasi Biaya</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted small">Rp</span>
                                <input type="number" name="biaya" class="form-control shadow-none border-start-0" placeholder="0" min="0">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary">Keterangan Kerusakan</label>
                            <textarea name="keterangan_kerusakan" class="form-control shadow-none" rows="3" placeholder="Deskripsikan kerusakan yang dialami aset..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-3 border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold shadow-sm">
                        <i class="bi bi-wrench me-1"></i> Simpan Perbaikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .action-btn:hover { transform: translateY(-2px); filter: brightness(0.9); }
    .fw-800 { font-weight: 800; }
</style>

<script>
// Pagination and Search Client-side
const table = document.getElementById('perbaikanTable');
const tbody = table ? table.querySelector('tbody') : null;
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchPerbaikan');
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

// Hapus Perbaikan
function hapusPerbaikan(id, namaAset) {
    Swal.fire({
        title: 'Hapus Data Perbaikan?',
        html: `Data perbaikan untuk <strong>${namaAset}</strong> akan dihapus permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=perbaikan&fl=hapus&id=' + id;
        }
    });
}

// Selesaikan Perbaikan
function selesaikanPerbaikan(id, namaAset) {
    Swal.fire({
        title: 'Selesaikan Perbaikan?',
        html: `Perbaikan untuk <strong>${namaAset}</strong> akan ditandai sebagai <span class="badge bg-success">Selesai</span>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-lg me-1"></i> Ya, Selesai!',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=perbaikan&fl=selesai&id=' + id;
        }
    });
}

// Detail Perbaikan
function detailPerbaikan(id) {
    window.location.href = '?pg=perbaikan&fl=detail&id=' + id;
}
</script>
