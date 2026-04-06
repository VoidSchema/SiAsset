<?php
// View: laporan/aset
require_once 'views/components/card.php';
require_once 'views/components/table.php';

function renderDropdownFilter($name, $options, $selected, $defaultText, $idField, $valField) {
    echo "<select name='$name' class='form-select form-select-sm shadow-none'>";
    echo "<option value=''>$defaultText</option>";
    foreach($options as $opt) {
        $sel = ($selected == $opt[$idField]) ? 'selected' : '';
        echo "<option value='{$opt[$idField]}' $sel>" . htmlspecialchars($opt[$valField]) . "</option>";
    }
    echo "</select>";
}
?>

<style>
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { 
            visibility: visible; 
            color: #000 !important; 
        }
        body { display: block !important; margin: 0; padding: 0; background: #fff !important; }
        #printArea { position: absolute; left: 0; top: 0; width: 100%; background: #fff !important; }
        #printArea table th, #printArea table td { border-color: #000 !important; }
        .no-print { display: none !important; }
        @page { margin: 1.5cm; size: landscape; }
    }
</style>

<div class="row g-4" id="mainContentArea">
    <div class="col-12">
        <?php renderCardStart('Laporan & Monitoring Aset', ['padding' => 'p-4']); ?>
        
        <!-- Filter Form -->
        <form method="GET" action="index.php" class="mb-4 bg-light p-3 rounded-3 border">
            <input type="hidden" name="pg" value="laporan">
            <input type="hidden" name="fl" value="aset">
            
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Kategori Filter</label>
                    <?php renderDropdownFilter('kategori', $kategori_list, $filter_kategori, '-- Semua Kategori --', 'id_kategori', 'nama_kategori'); ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Lokasi Filter</label>
                    <?php renderDropdownFilter('lokasi', $lokasi_list, $filter_lokasi, '-- Semua Lokasi --', 'id_lokasi', 'nama_lokasi'); ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status Aset</label>
                    <select name="status_aset" class="form-select form-select-sm shadow-none">
                        <option value="">-- Semua Status --</option>
                        <option value="Tersedia" <?= $filter_status=='Tersedia'?'selected':'' ?>>Tersedia</option>
                        <option value="Dipinjam" <?= $filter_status=='Dipinjam'?'selected':'' ?>>Dipinjam</option>
                        <option value="Maintenance" <?= $filter_status=='Maintenance'?'selected':'' ?>>Maintenance</option>
                        <option value="Dihapuskan" <?= $filter_status=='Dihapuskan'?'selected':'' ?>>Dihapuskan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Kondisi</label>
                    <select name="kondisi_aset" class="form-select form-select-sm shadow-none">
                        <option value="">-- Semua Kondisi --</option>
                        <option value="Baik" <?= isset($filter_kondisi) && $filter_kondisi=='Baik'?'selected':'' ?>>Baik</option>
                        <option value="Kurang Baik" <?= isset($filter_kondisi) && $filter_kondisi=='Kurang Baik'?'selected':'' ?>>Kurang Baik</option>
                        <option value="Rusak Berat" <?= isset($filter_kondisi) && $filter_kondisi=='Rusak Berat'?'selected':'' ?>>Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                        <a href="?pg=laporan&fl=aset" class="btn btn-light border btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </div>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold">Daftar <?= count($laporan_aset) ?> Aset Ditemukan</h6>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-printer me-2"></i>Cetak PDF</button>
                <?php 
                    $exportUrl = "?pg=laporan&fl=aset&export=excel&kategori=$filter_kategori&lokasi=$filter_lokasi&status_aset=$filter_status&kondisi_aset=" . (isset($filter_kondisi) ? $filter_kondisi : '');
                ?>
                <a href="<?= $exportUrl ?>" class="btn btn-outline-success btn-sm rounded-pill" target="_blank"><i class="bi bi-file-earmark-excel me-2"></i>Export Excel</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-nowrap rounded-3 overflow-hidden">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if(empty($laporan_aset)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    
                    <?php $no=1; foreach($laporan_aset as $a): 
                        $status_class = match($a['status_aset']) {
                            'Tersedia' => 'bg-success',
                            'Dipinjam' => 'bg-warning',
                            'Maintenance' => 'bg-info',
                            'Dihapuskan' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                        $kat = ''; foreach($kategori_list as $k) { if($k['id_kategori'] == $a['id_kategori']) $kat = $k['nama_kategori'];}
                        $lok = ''; foreach($lokasi_list as $l) { if($l['id_lokasi'] == $a['id_lokasi']) $lok = $l['nama_lokasi'];}
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($a['kode_aset']) ?></span></td>
                        <td class="fw-bold"><?= htmlspecialchars($a['nama_aset']) ?></td>
                        <td><?= htmlspecialchars($kat) ?></td>
                        <td><?= htmlspecialchars($lok) ?></td>
                        <td><span class="badge <?= $status_class ?> bg-opacity-10 text-<?= str_replace('bg-','',$status_class) ?> border border-<?= str_replace('bg-','',$status_class) ?> border-opacity-25"><?= $a['status_aset'] ?></span></td>
                        <td><?= htmlspecialchars($a['kondisi_aset']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php renderCardEnd(); ?>
    </div>
</div>

<!-- PRINT AREA LAPORAN -->
<div id="printArea" class="d-none d-print-block p-4 bg-white text-dark">
    <div class="text-center mb-4 border-bottom pb-3">
        <h3 class="fw-bold mb-1">LAPORAN MONITORING ASET</h3>
        <p class="mb-0 text-muted">Tanggal Cetak: <?= date('d F Y H:i:s') ?></p>
    </div>

    <table class="table table-bordered border-dark table-sm">
        <thead class="table-light border-dark">
            <tr>
                <th class="text-center">No</th>
                <th>Kode Aset</th>
                <th>Nama Aset</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($laporan_aset as $a): 
                $kat = ''; foreach($kategori_list as $k) { if($k['id_kategori'] == $a['id_kategori']) $kat = $k['nama_kategori'];}
                $lok = ''; foreach($lokasi_list as $l) { if($l['id_lokasi'] == $a['id_lokasi']) $lok = $l['nama_lokasi'];}
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($a['kode_aset']) ?></td>
                <td><?= htmlspecialchars($a['nama_aset']) ?></td>
                <td><?= htmlspecialchars($kat) ?></td>
                <td><?= htmlspecialchars($lok) ?></td>
                <td><?= htmlspecialchars($a['status_aset']) ?></td>
                <td><?= htmlspecialchars($a['kondisi_aset']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
