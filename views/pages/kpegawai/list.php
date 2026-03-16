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

renderCardStart('Kelola Pegawai', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('pegawaiTable', [
    ['label' => 'ID', 'class' => 'ps-4'],
    ['label' => 'Nama Pegawai'],
    ['label' => 'Alamat'],
    ['label' => 'Gender'],
    ['label' => 'No. HP'],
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
    <td class="text-secondary small"><?= htmlspecialchars($p['no_hp'] ?? '-') ?></td>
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
            <button type="button"
               class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2 action-btn" 
               onclick="hapusPegawai(<?= $p['id_pegawai'] ?>, '<?= htmlspecialchars($p['nama_lengkap'], ENT_QUOTES) ?>')" 
               title="Nonaktifkan"><i class="bi bi-trash"></i></button>
            <?php else: ?>
            <button type="button"
               class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2 action-btn" 
               onclick="restorePegawai(<?= $p['id_pegawai'] ?>, '<?= htmlspecialchars($p['nama_lengkap'], ENT_QUOTES) ?>')" 
               title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>
            <?php endif; ?>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php renderTableEnd(); ?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Menampilkan <strong><?= count($pegawai) ?></strong> Data Pegawai</span>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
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
// Search Client-side yang efisien
document.getElementById('searchPegawai').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#pegawaiTable tbody tr');
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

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