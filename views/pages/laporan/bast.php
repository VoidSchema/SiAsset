<?php
// View: laporan/bast
require_once 'views/components/card.php';
require_once 'views/components/table.php';
?>

<style>
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        body { display: block !important; margin: 0; padding: 0; background: white; }
        #printArea { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
        @page { margin: 1.5cm; size: portrait; }
    }
</style>

<div class="row g-4" id="mainContentArea">
    <div class="col-12">
        <?php renderCardStart('Laporan & Monitoring BAST', ['padding' => 'p-4']); ?>
        
        <!-- Filter Form -->
        <form method="GET" action="index.php" class="mb-4 bg-light p-3 rounded-3 border">
            <input type="hidden" name="pg" value="laporan">
            <input type="hidden" name="fl" value="bast">
            
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Tipe BAST</label>
                    <select name="tipe_bast" class="form-select form-select-sm shadow-none">
                        <option value="">-- Semua Tipe --</option>
                        <option value="Peminjaman" <?= $filter_tipe=='Peminjaman'?'selected':'' ?>>Peminjaman</option>
                        <option value="Penghapusan" <?= $filter_tipe=='Penghapusan'?'selected':'' ?>>Penghapusan</option>
                        <option value="Penyerahan" <?= $filter_tipe=='Penyerahan'?'selected':'' ?>>Penyerahan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Status BAST</label>
                    <select name="status_bast" class="form-select form-select-sm shadow-none">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" <?= $filter_status=='Menunggu'?'selected':'' ?>>Menunggu</option>
                        <option value="Disetujui" <?= $filter_status=='Disetujui'?'selected':'' ?>>Disetujui</option>
                        <option value="Ditolak" <?= $filter_status=='Ditolak'?'selected':'' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                        <a href="?pg=laporan&fl=bast" class="btn btn-light border btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </div>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-bold">Daftar <?= count($laporan_bast) ?> Dokumen Ditemukan</h6>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill"><i class="bi bi-printer me-2"></i>Cetak PDF</button>
                <?php 
                    $exportUrl = "?pg=laporan&fl=bast&export=excel&tipe_bast=$filter_tipe&status_bast=$filter_status";
                ?>
                <a href="<?= $exportUrl ?>" class="btn btn-outline-success btn-sm rounded-pill" target="_blank"><i class="bi bi-file-earmark-excel me-2"></i>Export Excel</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-nowrap rounded-3 overflow-hidden">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>No BAST</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if(empty($laporan_bast)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Data dokumen tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    
                    <?php $no=1; foreach($laporan_bast as $b): 
                        $status_class = match($b['status_bast']) {
                            'Disetujui' => 'bg-success',
                            'Menunggu' => 'bg-warning',
                            'Ditolak' => 'bg-danger',
                            default => 'bg-secondary'
                        };
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="fw-bold text-dark"><?= htmlspecialchars($b['no_bast']) ?></td>
                        <td><?= htmlspecialchars($b['tipe_bast']) ?></td>
                        <td><span class="badge <?= $status_class ?> bg-opacity-10 text-<?= str_replace('bg-','',$status_class) ?> border border-<?= str_replace('bg-','',$status_class) ?> border-opacity-25"><?= $b['status_bast'] ?></span></td>
                        <td><?= date('d M Y, H:i', strtotime($b['tgl_dibuat'])) ?></td>
                        <td class="text-center">
                            <a href="?pg=bast&fl=detail&id=<?= $b['id_bast'] ?>" class="btn btn-sm btn-light border rounded-circle" title="Lihat Detail"><i class="bi bi-eye text-primary"></i></a>
                        </td>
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
        <h3 class="fw-bold mb-1">LAPORAN DOKUMEN BAST</h3>
        <p class="mb-0 text-muted">Tanggal Cetak: <?= date('d F Y H:i:s') ?></p>
    </div>

    <table class="table table-bordered border-dark table-sm">
        <thead class="table-light border-dark">
            <tr>
                <th class="text-center">No</th>
                <th>No BAST</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($laporan_bast as $b): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($b['no_bast']) ?></td>
                <td><?= htmlspecialchars($b['tipe_bast']) ?></td>
                <td><?= htmlspecialchars($b['status_bast']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($b['tgl_dibuat'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
