<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';

ob_start();
?>
<div class="d-flex gap-2">
    <?php renderTableSearch('searchBast', 'Cari BAST...'); ?>
</div>
<?php
$header_content = ob_get_clean();

renderCardStart('Berita Acara Serah Terima (BAST)', [
    'padding' => 'p-0',
    'header_content' => $header_content
]);

renderTableStart('bastTable', [
    ['label' => 'ID', 'class' => 'ps-4'],
    ['label' => 'Tanggal Pinjam'],
    ['label' => 'Peminjam'],
    ['label' => 'Penyerah'],
    ['label' => 'Status'],
    ['label' => 'Kontak'],
    ['label' => 'Aksi', 'class' => 'text-end pe-4']
]);
?>

<?php foreach($bast as $b): ?>
<tr>
    <td class="ps-4"><span class="fw-bold small text-dark"><?= $b['id_pinjam'] ?></span></td>
    <td class="text-secondary small"><?= date('d M Y, H:i', strtotime($b['tgl_pinjam'])) ?></td>
    <td>
        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($b['nama_peminjam'] ?? '-') ?></div>
    </td>
    <td>
        <div class="text-secondary small"><?= htmlspecialchars($b['nama_penyerah'] ?? '-') ?></div>
    </td>
    <td>
        <?php 
        $statusClass = 'bg-secondary';
        if ($b['status_peminjaman'] == 'Aktif') $statusClass = 'bg-success';
        if ($b['status_peminjaman'] == 'Proses') $statusClass = 'bg-warning';
        if ($b['status_peminjaman'] == 'Terlambat') $statusClass = 'bg-danger';
        ?>
        <span class="badge <?= $statusClass ?> bg-opacity-10 text-<?= str_replace('bg-', '', $statusClass) ?> rounded-pill px-3">
            <?= $b['status_peminjaman'] ?>
        </span>
    </td>
    <td>
        <div class="small text-muted">
            <i class="bi bi-phone me-1"></i><?= htmlspecialchars($b['hp_peminjam'] ?? '-') ?><br>
            <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($b['email_peminjam'] ?? '-') ?>
        </div>
    </td>
    <td class="text-end pe-4">
        <div class="d-flex justify-content-end gap-2">
            <a href="?pg=bast&fl=detail&id=<?= $b['id_pinjam'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" title="Detail BAST" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-eye"></i></a>
            <a href="?pg=bast&fl=cetak&id=<?= $b['id_pinjam'] ?>" target="_blank" class="btn btn-sm text-success bg-success bg-opacity-10 border-0 rounded-2" title="Cetak BAST" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-printer"></i></a>
        </div>
    </td>
</tr>
<?php endforeach; ?>

<?php 
renderTableEnd();
?>

<div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
    <span class="text-muted small ms-2">Total <?= count($bast) ?> Berita Acara</span>
</div>

<?php renderCardEnd(); ?>

<script>
const searchInput = document.getElementById('searchBast');
const table = document.getElementById('bastTable');
const rows = table.tBodies[0].rows;

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    for (let row of rows) {
        const peminjam = row.cells[2].innerText.toLowerCase();
        const penyerah = row.cells[3].innerText.toLowerCase();
        if (peminjam.includes(filter) || penyerah.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
});
</script>
