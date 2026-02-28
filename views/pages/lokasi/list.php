<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

$stmt = $pdo->query("SELECT * FROM lokasi_aset ORDER BY id_lokasi ASC");
$lokasi = $stmt->fetchAll();

// Header content with search and add button
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchLokasi', 'Cari Lokasi...'); ?>
    <a href="?pg=lokasi&fl=tambah" class="btn btn-primary btn-sm px-3 shadow-sm">Tambah</a>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Kelola Lokasi Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('lokasiTable', [
    ['label' => 'ID', 'class' => 'ps-4'],
    ['label' => 'Kode'],
    ['label' => 'Nama Lokasi'],
    ['label' => 'Deskripsi'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($lokasi as $l): ?>
<tr>
    <td class="ps-4"><span class="fw-bold small text-dark"><?= $l['id_lokasi'] ?></span></td>
    <td class="text-secondary small"><?= htmlspecialchars($l['kode_lokasi']) ?></td>
    <td>
        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($l['nama_lokasi']) ?></div>
    </td>
    <td class="text-muted small"><?= htmlspecialchars($l['deskripsi'] ?? '-') ?></td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=lokasi&fl=edit&id=<?= $l['id_lokasi'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
            <a href="?pg=lokasi&fl=hapus&id=<?= $l['id_lokasi'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus lokasi ini?')"><i class="bi bi-trash"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Menampilkan <?= count($lokasi) ?> Data</span>
</div>

<?php renderCardEnd(); ?>

<script>
const searchInput = document.getElementById('searchLokasi');
const table = document.getElementById('lokasiTable');
const rows = table.tBodies[0].rows;

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    for (let row of rows) {
        const kode = row.cells[1].innerText.toLowerCase();
        const nama = row.cells[2].innerText.toLowerCase();
        if (kode.includes(filter) || nama.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
});
</script>
