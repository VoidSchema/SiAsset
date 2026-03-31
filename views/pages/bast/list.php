<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

// Data $bast_list sudah disiapkan oleh controller
?>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Dokumen BAST</div>
                    <div class="fs-4 fw-800 text-dark mt-1"><?= $total_bast ?></div>
                </div>
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">BAST Peminjaman</div>
                    <div class="fs-4 fw-800 text-info mt-1"><?= $bast_peminjaman ?></div>
                </div>
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">BAST Penghapusan</div>
                    <div class="fs-4 fw-800 text-danger mt-1"><?= $bast_penghapusan ?></div>
                </div>
                <div class="stat-icon-wrapper bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-trash3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">BAST Penyerahan</div>
                    <div class="fs-4 fw-800 text-success mt-1"><?= $bast_penyerahan ?></div>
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
    <?php renderTableSearch('searchBast', 'Cari Dokumen BAST...'); ?>
    <?php if ($is_admin): ?>
    <a href="?pg=bast&fl=tambah" class="btn btn-primary d-flex align-items-center gap-2 rounded-3 shadow-sm px-3">
        <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Buat BAST</span>
    </a>
    <?php endif; ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Arsip Berita Acara Serah Terima (BAST)', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('bastTable', [
    ['label' => 'No. BAST', 'class' => 'ps-4'],
    ['label' => 'Tipe'],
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
        <?php
        $tipe_config = match($b['tipe_bast']) {
            'Peminjaman'  => ['class' => 'bg-info',   'text' => 'text-info',   'icon' => 'bi-arrow-left-right'],
            'Penghapusan' => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-trash3'],
            'Penyerahan'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-box-seam'],
            default       => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
        };
        ?>
        <span class="badge <?= $tipe_config['class'] ?> bg-opacity-10 <?= $tipe_config['text'] ?> border border-<?= str_replace('text-', '', $tipe_config['text']) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.7rem;">
            <i class="bi <?= $tipe_config['icon'] ?> me-1"></i><?= $b['tipe_bast'] ?>
        </span>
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
        <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2 action-btn" title="Lihat Dokumen">
            <i class="bi bi-eye"></i>
        </a>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <strong class="text-primary"><?= $total_bast ?></strong> Dokumen BAST</span>
    <nav>
        <ul class="pagination pagination-sm mb-0" id="paginationControls">
            <!-- Pagination will be generated by JS -->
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
    const rowsPerPage = 10;
    let currentPage = 1;
    let filteredRows = [...rows];

    function renderTable() {
        rows.forEach(row => row.style.display = 'none');
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        filteredRows.slice(start, end).forEach(row => {
            row.style.display = '';
        });
        updatePagination();
    }

    function updatePagination() {
        if (!paginationControls) return;
        paginationControls.innerHTML = '';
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

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            filteredRows = rows.filter(row => {
                const text = row.innerText.toLowerCase();
                return text.includes(filter);
            });
            currentPage = 1;
            renderTable();
        });
    }

    renderTable();
}
</script>
