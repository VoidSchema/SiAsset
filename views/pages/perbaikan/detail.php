<?php
// View: perbaikan/detail
require_once 'views/components/card.php';

$status_config = match($perbaikan['status_maintenance']) {
    'Dalam Perbaikan' => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-gear-wide-connected'],
    'Selesai'         => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
    'Gagal'           => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
    default           => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
};

$img = !empty($perbaikan['img']) ? $perbaikan['img'] : 'assets/img/no-image.png';
$kondisi_class = match($perbaikan['kondisi_aset'] ?? '') {
    'Sangat Baik', 'Baik' => 'text-success',
    'Rusak Ringan' => 'text-warning',
    'Rusak Berat' => 'text-danger',
    default => 'text-muted'
};
?>

<div class="row g-4 mb-4">
    <!-- Left Column: Info Perbaikan -->
    <div class="col-lg-4">
        <?php renderCardStart('Detail Perbaikan #' . $perbaikan['id_maintenance']); ?>

        <!-- Badge Tipe & Status -->
        <div class="text-center mb-4 mt-2">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-wrench-adjustable-circle text-warning fs-2"></i>
            </div>
            <div class="mb-2">
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-10 rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    <i class="bi bi-tools me-1"></i>Maintenance Report
                </span>
            </div>
            <div>
                <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-3 py-2 fs-6">
                    <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= htmlspecialchars($perbaikan['status_maintenance']) ?>
                </span>
            </div>
        </div>

        <!-- Teknisi Penanggung Jawab -->
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Teknisi Penanggung Jawab</h6>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words_p = explode(' ', $perbaikan['nama_teknisi'] ?? 'N/A');
                        $initials_p = strtoupper(substr($words_p[0], 0, 1) . (isset($words_p[1]) ? substr($words_p[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials_p ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($perbaikan['nama_teknisi'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-person-badge me-1"></i>Teknisi Utama</div>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Periode Maintenance</h6>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-info bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-minus text-info"></i>
                </div>
                <div>
                    <div class="fw-bold small">Mulai Perbaikan</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y', strtotime($perbaikan['tgl_mulai'])) ?></div>
                </div>
            </div>
            
            <?php if($perbaikan['tgl_selesai']): ?>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-check text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small">Selesai Perbaikan</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y', strtotime($perbaikan['tgl_selesai'])) ?></div>
                </div>
            </div>
            
            <?php 
                $days = (new DateTime($perbaikan['tgl_selesai']))->diff(new DateTime($perbaikan['tgl_mulai']))->days;
            ?>
            <div class="alert alert-light border small py-2 px-3 mt-2 mb-0">
                <i class="bi bi-clock-history me-1 text-secondary"></i> Durasi maintenance: <strong><?= $days ?> hari</strong>
            </div>
            <?php else: ?>
            <div class="alert alert-warning border border-warning bg-opacity-10 border-opacity-25 small py-2 px-3 mt-2 mb-0 text-warning">
                <i class="bi bi-wrench-adjustable me-1"></i> Masih dalam proses perbaikan
            </div>
            <?php endif; ?>
        </div>

        <!-- Navigasi & Action -->
        <div class="border-top pt-3 mt-3">
            <div class="d-grid gap-2">
                <?php if($perbaikan['status_maintenance'] === 'Dalam Perbaikan'): ?>
                    <form method="POST" action="?pg=perbaikan&fl=selesai&id=<?= $perbaikan['id_maintenance'] ?>" class="w-100 m-0">
                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill shadow-sm mb-2" onclick="return confirm('Selesaikan perbaikan in?');">
                            <i class="bi bi-check-lg me-1"></i>Tandai Selesai
                        </button>
                    </form>
                <?php endif; ?>
                
                <a href="?pg=perbaikan&fl=list" class="btn btn-light btn-sm rounded-pill border">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>

    <!-- Right Column: Detail Aset & Laporan -->
    <div class="col-lg-8">
        <?php renderCardStart('Laporan Perbaikan & Detail Aset'); ?>

        <div class="alert alert-light border small mb-4">
            <h6 class="fw-bold mb-2"><i class="bi bi-clipboard-pulse me-2 text-danger"></i>Keterangan Kerusakan</h6>
            <p class="mb-0 text-dark"><?= nl2br(htmlspecialchars($perbaikan['keterangan_kerusakan'] ?? '-')) ?></p>
        </div>

        <div class="border rounded-3 p-4 bg-light bg-opacity-50 hover-shadow" style="transition: all 0.2s;">
            <h6 class="fw-bold mb-3 pb-2 border-bottom">Informasi Aset</h6>
            
            <div class="d-flex align-items-center gap-4 mb-4">
                <div class="rounded-3 overflow-hidden border shadow-sm bg-white" style="width: 100px; height: 100px;">
                    <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/200x200?text=No+Image'">
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary text-white" style="font-size: 0.7rem;"><?= htmlspecialchars($perbaikan['kode_aset'] ?? '-') ?></span>
                        <span class="badge bg-light text-dark border" style="font-size: 0.7rem;"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($perbaikan['nama_kategori'] ?? '') ?></span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($perbaikan['nama_aset'] ?? '-') ?></h5>
                    <div class="text-muted small">
                        <i class="bi bi-geo-alt me-1 text-danger"></i><?= htmlspecialchars($perbaikan['nama_lokasi'] ?? '') ?>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="bg-white p-3 rounded border h-100">
                        <div class="text-muted small mb-1">Status Aset Sekarang</div>
                        <?php
                            $status_aset_class = match($perbaikan['status_aset'] ?? '') {
                                'Tersedia' => 'text-success',
                                'Dipinjam' => 'text-warning',
                                'Maintenance' => 'text-info',
                                'Dihapuskan' => 'text-danger',
                                default => 'text-secondary'
                            };
                        ?>
                        <div class="fw-bold <?= $status_aset_class ?>"><?= $perbaikan['status_aset'] ?? '-' ?></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="bg-white p-3 rounded border h-100">
                        <div class="text-muted small mb-1">Kondisi Aset</div>
                        <div class="fw-bold <?= $kondisi_class ?>"><?= $perbaikan['kondisi_aset'] ?? '-' ?></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="bg-white p-3 rounded border h-100">
                        <div class="text-muted small mb-1">Nilai Perolehan</div>
                        <div class="fw-bold text-dark">Rp <?= number_format($perbaikan['harga_perolehan'] ?? 0, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="bg-white border-primary border-opacity-50 p-3 rounded border h-100 position-relative">
                        <div class="position-absolute top-0 end-0 mt-3 me-3 text-primary opacity-25">
                            <i class="bi bi-cash-stack fs-3"></i>
                        </div>
                        <div class="text-muted small mb-1">Biaya Maintenance</div>
                        <div class="fw-bold text-primary fs-5">Rp <?= number_format($perbaikan['biaya'] ?? 0, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>
</div>

<style>
    .hover-shadow:hover { 
        box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
    }
</style>
