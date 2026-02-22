<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

$stmt = $pdo->query("
    SELECT p.*, r.nama_role 
    FROM pegawai p 
    JOIN roles r ON p.id_role = r.id_role 
    ORDER BY p.id_pegawai ASC
");
$pegawai = $stmt->fetchAll();

// Header content with search and add button
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchPegawai', 'Cari Pegawai...'); ?>
    <a href="?pg=kpegawai&fl=tambah" class="btn btn-primary btn-sm px-3 shadow-sm">Tambah</a>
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
    ['label' => 'Username'],
    ['label' => 'Role'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($pegawai as $p): 
    $initials = strtoupper(substr($p['nama_lengkap'],0,1) . (isset(explode(" ",$p['nama_lengkap'])[1]) ? substr(explode(" ",$p['nama_lengkap'])[1],0,1) : ""));
?>
<tr>
    <td class="ps-4"><span class="fw-bold small text-dark"><?= $p['id_pegawai'] ?></span></td>
    <td>
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px; font-size: 0.7rem;"><?= $initials ?></div>
            <div>
                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($p['email'] ?? '-') ?></div>
            </div>
        </div>
    </td>
    <td class="text-secondary small"><?= htmlspecialchars($p['username']) ?></td>
    <td>
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill px-3">
            <?= htmlspecialchars($p['nama_role']) ?>
        </span>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=kpegawai&fl=edit&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
            <a href="?pg=kpegawai&fl=reset&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-warning bg-warning bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-key-fill"></i></a>
            <a href="?pg=kpegawai&fl=hapus&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus pegawai ini?')"><i class="bi bi-trash"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Menampilkan <?= count($pegawai) ?> Data</span>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
        </ul>
    </nav>
</div>

<?php renderCardEnd(); ?>

<script>
const searchInput = document.getElementById('searchPegawai');
const table = document.getElementById('pegawaiTable');
const rows = table.tBodies[0].rows;

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    for (let row of rows) {
        const nama = row.cells[1].innerText.toLowerCase();
        const username = row.cells[2].innerText.toLowerCase();
        if (nama.includes(filter) || username.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
});
</script>

