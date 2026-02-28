<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

$stmt = $pdo->query("SELECT * FROM kategori_aset ORDER BY id_kategori ASC");
$kategori = $stmt->fetchAll();

// Header content with search and add button
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchKategori', 'Cari Kategori...'); ?>
    <a href="?pg=kategori&fl=tambah" class="btn btn-primary btn-sm px-3 shadow-sm">Tambah</a>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Kelola Kategori Aset', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('kategoriTable', [
    ['label' => 'ID', 'class' => 'ps-4'],
    ['label' => 'Kode'],
    ['label' => 'Nama Kategori'],
    ['label' => 'Deskripsi'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($kategori as $k): ?>
<tr>
    <td class="ps-4"><span class="fw-bold small text-dark"><?= $k['id_kategori'] ?></span></td>
    <td class="text-secondary small"><?= htmlspecialchars($k['kode_kategori']) ?></td>
    <td>
        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($k['nama_kategori']) ?></div>
    </td>
    <td class="text-muted small"><?= htmlspecialchars($k['deskripsi'] ?? '-') ?></td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=kategori&fl=edit&id=<?= $k['id_kategori'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
            <a href="?pg=kategori&fl=hapus&id=<?= $k['id_kategori'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Menampilkan <?= count($kategori) ?> Data</span>
</div>

<?php renderCardEnd(); ?>

<script>
const searchInput = document.getElementById('searchKategori');
const table = document.getElementById('kategoriTable');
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
