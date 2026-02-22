<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

$stmt = $pdo->query("
    SELECT a.*, k.nama_kategori, l.nama_lokasi 
    FROM aset a
    LEFT JOIN kategori_aset k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
    ORDER BY a.id_aset DESC
");
$assets = $stmt->fetchAll();

// Header content
ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchAsset', 'Cari Aset...'); ?>
    <a href="?pg=kaset&fl=tambah" class="btn btn-primary btn-sm px-3 shadow-sm">Tambah Aset</a>

</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Daftar Aset Information System', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('assetTable', [
    ['label' => 'Aset', 'class' => 'ps-4'],
    ['label' => 'Kategori & Lokasi'],
    ['label' => 'Status'],
    ['label' => 'Kondisi'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($assets as $a): 
    $img = !empty($a['img']) ? $a['img'] : 'assets/img/no-image.png';
?>
<tr>
    <td class="ps-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 overflow-hidden border" style="width: 48px; height: 48px;">
                <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
            </div>
            <div>
                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($a['nama_aset']) ?></div>
                <div class="text-muted small"><?= htmlspecialchars($a['kode_aset']) ?></div>
            </div>
        </div>
    </td>
    <td>
        <div class="text-dark small fw-medium"><?= htmlspecialchars($a['nama_kategori'] ?? 'Tanpa Kategori') ?></div>
        <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($a['nama_lokasi'] ?? 'Tanpa Lokasi') ?></div>
    </td>
    <td>
        <?php
        $status_class = match($a['status_aset']) {
            'Tersedia' => 'bg-success',
            'Dipinjam' => 'bg-warning',
            'Maintenance' => 'bg-info',
            'Dihapuskan' => 'bg-danger',
            default => 'bg-secondary'
        };
        ?>
        <span class="badge <?= $status_class ?> bg-opacity-10 text-<?= str_replace('bg-', '', $status_class) ?> border border-<?= str_replace('bg-', '', $status_class) ?> border-opacity-10 rounded-pill px-3">
            <?= $a['status_aset'] ?>
        </span>
    </td>
    <td>
        <?php
        $kondisi_class = match($a['kondisi_aset']) {
            'Sangat Baik', 'Baik' => 'text-success',
            'Rusak Ringan' => 'text-warning',
            'Rusak Berat' => 'text-danger',
            default => 'text-muted'
        };
        ?>
        <div class="small fw-bold <?= $kondisi_class ?>"><?= $a['kondisi_aset'] ?></div>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=kaset&fl=edit&id=<?= $a['id_aset'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
            <a href="?pg=kaset&fl=hapus&id=<?= $a['id_aset'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus aset ini?')"><i class="bi bi-trash"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <?= count($assets) ?> Aset</span>
</div>

<?php renderCardEnd(); ?>

<script>
const searchInput = document.getElementById('searchAsset');
const table = document.getElementById('assetTable');
const rows = table.tBodies[0].rows;

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    for (let row of rows) {
        const nama = row.cells[0].innerText.toLowerCase();
        const code = row.cells[0].innerText.toLowerCase();
        const kategori = row.cells[1].innerText.toLowerCase();
        if (nama.includes(filter) || code.includes(filter) || kategori.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
});
</script>
