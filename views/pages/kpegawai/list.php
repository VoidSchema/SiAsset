<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $pegawai diambil dari view_profil_pegawai melalui controller

// Header content: Search & Add Button
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchPegawai', 'Cari Pegawai...'); ?>
    <?php renderButton("?pg=kpegawai&fl=tambah", "Tambah") ?>
    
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
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Pegawai</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_pegawai ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Status Aktif</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $aktif_pegawai ?></div>
                </div>
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Tim Pengelola</div>
                    <div class="fs-4 fw-800 text-info mt-1"><?= $pengelola_pegawai ?></div>
                </div>
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Tidak Aktif</div>
                    <div class="fs-4 fw-800 text-secondary mt-1"><?= $nonaktif_pegawai ?></div>
                </div>
                <div class="stat-icon-wrapper bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-person-x-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
renderCardStart('Kelola Pegawai', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('pegawaiTable', [
    ['label' => 'ID', 'class' => 'ps-4'],
    ['label' => 'Nama Pegawai'],
    ['label' => 'Alamat'],
    ['label' => 'Gender'],
    ['label' => 'Kontak'],
    ['label' => 'Role'],
    ['label' => 'Status'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($pegawai as $p): 
    // Logika Inisial Avatar
    $words = explode(" ", $p['nama_lengkap']);
    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ""));
    
    // Warna badge dinamis berdasarkan Role
    $badgeClass = match($p['jabatan']) {
        'Admin'   => 'bg-danger',
        'Pengelola_asset' => 'bg-success',
        'Teknisi' => 'bg-warning text-dark',
        default   => 'bg-primary'
    };

    // Logika Gender
    $isMale = ($p['gender'] == 'L');
    $genderIcon = $isMale ? 'bi-gender-male' : 'bi-gender-female';
    $genderText = $isMale ? 'Laki-laki' : 'Perempuan';
    $genderColor = $isMale ? 'text-info' : 'text-danger';
?>

<tr>
    <td class="ps-4"><span class="fw-bold small text-dark"><?= $p['id_pegawai'] ?></span></td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <div class="<?= $badgeClass ?> bg-opacity-10 <?= str_contains($badgeClass, 'text-dark') ? '' : 'text-primary' ?> rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                 style="width:32px; height:32px; font-size: 0.7rem; min-width: 32px;">
                <?= $initials ?>
            </div>
            <div>
                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                <small class="text-primary font-monospace">@<?= htmlspecialchars($p['username']) ?></small>
            </div>
        </div>
        
    </td>

    <td class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
     <td>
        <div class="d-flex align-items-center gap-1 small fw-medium <?= $genderColor ?>">
            <i class="bi <?= $genderIcon ?>"></i>
            <span><?= $genderText ?></span>
        </div>
    </td>
    <td class="text-secondary small">
        <div class="d-flex flex-column gap-1">
            <span><i class="bi bi-telephone text-muted me-1"></i><?= htmlspecialchars($p['no_hp'] ?? '-') ?></span>
            <?php if(!empty($p['email'])): ?>
            <span><i class="bi bi-envelope text-muted me-1"></i><?= htmlspecialchars($p['email']) ?></span>
            <?php endif; ?>
        </div>
    </td>
    <td>
        <span class="badge <?= $badgeClass ?> bg-opacity-10 <?= str_contains($badgeClass, 'text-dark') ? 'text-dark' : 'text-primary' ?> border border-opacity-10 rounded-pill px-3">
            <?= htmlspecialchars($p['jabatan']) ?>
        </span>
    </td>
    <td>
        <?php
            $isAktif = ($p['status_pegawai'] ?? 'Aktif') === 'Aktif';
            $statusBadge = $isAktif ? 'bg-success' : 'bg-secondary';
            $statusText = $isAktif ? 'Aktif' : 'Tidak Aktif';
        ?>
        <span class="badge <?= $statusBadge ?> bg-opacity-10 <?= $isAktif ? 'text-success' : 'text-secondary' ?> border border-opacity-10 rounded-pill px-3">
            <i class="bi <?= $isAktif ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> me-1"></i><?= $statusText ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=kpegawai&fl=edit&id=<?= $p['id_pegawai'] ?>" 
               class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" 
               title="Edit"><i class="bi bi-pencil-square"></i></a>
            
            <a href="?pg=kpegawai&fl=reset&id=<?= $p['id_pegawai'] ?>" 
               class="btn btn-sm text-warning bg-warning bg-opacity-10 border-0 rounded-2 action-btn" 
               title="Reset Password"><i class="bi bi-key-fill"></i></a>
            
            <?php if ($isAktif): ?>
                <?php if ($p['id_pegawai'] == $_SESSION['id_pegawai']): ?>
                <button type="button"
                   class="btn btn-sm text-muted bg-secondary bg-opacity-10 border-0 rounded-2" 
                   disabled
                   title="Tidak bisa menonaktifkan akun sendiri"><i class="bi bi-trash"></i></button>
                <?php else: ?>
                <button type="button"
                   class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
                   onclick="hapusPegawai(<?= $p['id_pegawai'] ?>, '<?= htmlspecialchars(addslashes($p['nama_lengkap']), ENT_QUOTES) ?>')" 
                   title="Nonaktifkan"><i class="bi bi-trash"></i></button>
                <?php endif; ?>
            <?php else: ?>
            <button type="button"
               class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" 
               onclick="restorePegawai(<?= $p['id_pegawai'] ?>, '<?= htmlspecialchars(addslashes($p['nama_lengkap']), ENT_QUOTES) ?>')" 
               title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>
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
    <span class="text-muted small ms-md-auto d-none d-md-inline">Menampilkan <strong><?= count($pegawai) ?></strong> Data Pegawai</span>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationControls">
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<style>
    .action-btn {
        width: 32px; 
        height: 32px; 
        display: inline-flex; 
        align-items: center; 
        justify-content: center;
        transition: all 0.2s;
    }
    .action-btn:hover {
        transform: translateY(-2px);
        filter: brightness(0.9);
    }
</style>

<script>
// Pagination and Search Client-side yang efisien
const table = document.getElementById('pegawaiTable');
const tbody = table ? table.querySelector('tbody') : null;
if (tbody) {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('searchPegawai');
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

// Nonaktifkan pegawai dengan SweetAlert2
function hapusPegawai(id, nama) {
    Swal.fire({
        title: 'Nonaktifkan Pegawai?',
        html: `Status pegawai <strong>${nama}</strong> akan diubah menjadi <span class="badge bg-secondary">Tidak Aktif</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Nonaktifkan!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=kpegawai&fl=hapus&id=' + id;
        }
    });
}

// Restore pegawai dengan SweetAlert2
function restorePegawai(id, nama) {
    Swal.fire({
        title: 'Restore Pegawai?',
        html: `Status pegawai <strong>${nama}</strong> akan diubah menjadi <span class="badge bg-success">Aktif</span>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-arrow-counterclockwise me-1"></i> Ya, Restore!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '?pg=kpegawai&fl=restore&id=' + id;
        }
    });
}
</script>