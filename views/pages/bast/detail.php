<?php
// View: bast/detail
// Arsip dokumen BAST — read-only (aksi dilakukan di KPinjam)
require_once 'views/components/card.php';

$no_bast = 'BAST-' . str_pad($bast['id_pinjam'], 4, '0', STR_PAD_LEFT);

// Status config
$status_config = match($bast['status_peminjaman']) {
    'Aktif'     => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
    'Kembali'   => ['class' => 'bg-info',    'text' => 'text-info',    'icon' => 'bi-arrow-return-left'],
    default     => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
};
?>

<div class="row g-4">
    <!-- Left Column: Info Dokumen -->
    <div class="col-lg-4">
        <?php renderCardStart($no_bast); ?>

        <!-- Badge Status -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle <?= $status_config['class'] ?> bg-opacity-10 mb-3" style="width: 72px; height: 72px;">
                <i class="bi <?= $status_config['icon'] ?> <?= $status_config['text'] ?> fs-2"></i>
            </div>
            <div>
                <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-3 py-2 fs-6">
                    <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $bast['status_peminjaman'] ?>
                </span>
            </div>
            <div class="mt-2">
                <span class="badge bg-light text-muted border rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    <i class="bi bi-file-earmark-text me-1"></i>Dokumen Arsip
                </span>
            </div>
        </div>

        <!-- Info Peminjam -->
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Pihak Terkait</h6>
            
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $bast['nama_peminjam'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast['nama_peminjam'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-person me-1"></i>Penerima Aset</div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $bast['nama_pemberi'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast['nama_pemberi'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Penyerah Aset</div>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Timeline Serah Terima</h6>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-check text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal Serah Terima</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast['tgl_pinjam'])) ?> WIB</div>
                </div>
            </div>
            <div class="d-flex gap-3 align-items-start">
                <div class="rounded-circle bg-warning bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-event text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold small">Rencana Pengembalian</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <?= $bast['tgl_kembali_rencana'] ? date('d F Y, H:i', strtotime($bast['tgl_kembali_rencana'])) . ' WIB' : 'Belum ditentukan' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigasi -->
        <div class="border-top pt-3 mt-3">
            <div class="d-grid gap-2">
                <a href="?pg=kpinjam&fl=detail&id=<?= $bast['id_pinjam'] ?>" class="btn btn-primary btn-sm rounded-pill">
                    <i class="bi bi-pencil-square me-2"></i>Kelola di Peminjaman
                </a>
                <a href="?pg=bast&fl=list" class="btn btn-light btn-sm rounded-pill border">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Arsip
                </a>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>

    <!-- Right Column: Detail Aset -->
    <div class="col-lg-8">
        <?php renderCardStart('Daftar Aset Diserahkan (' . count($bast_items) . ' item)'); ?>

        <?php if(!empty($bast['catatan'])): ?>
        <div class="alert alert-light border small mb-4">
            <i class="bi bi-chat-left-text me-2 text-primary"></i>
            <strong>Catatan:</strong> <?= nl2br(htmlspecialchars($bast['catatan'])) ?>
        </div>
        <?php endif; ?>

        <div class="row g-3">
            <?php foreach($bast_items as $item): 
                $img = !empty($item['img']) ? $item['img'] : 'assets/img/no-image.png';
                
                $kondisi_class = match($item['kondisi_aset'] ?? '') {
                    'Sangat Baik', 'Baik' => 'text-success',
                    'Rusak Ringan' => 'text-warning',
                    'Rusak Berat' => 'text-danger',
                    default => 'text-muted'
                };

                $status_aset_class = match($item['status_aset'] ?? '') {
                    'Tersedia' => 'bg-success',
                    'Dipinjam' => 'bg-warning',
                    'Maintenance' => 'bg-info',
                    'Dihapuskan' => 'bg-danger',
                    default => 'bg-secondary'
                };
            ?>
            <div class="col-12">
                <div class="border rounded-3 p-3 d-flex align-items-center gap-3 bg-white hover-shadow" style="transition: all 0.2s;">
                    <div class="rounded-3 overflow-hidden border shadow-sm flex-shrink-0" style="width: 60px; height: 60px;">
                        <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($item['nama_aset'] ?? '-') ?></div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <span class="badge bg-light text-dark border" style="font-size: 0.65rem;"><?= htmlspecialchars($item['kode_aset'] ?? '-') ?></span>
                                    <span class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($item['nama_kategori'] ?? '') ?></span>
                                    <span class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($item['nama_lokasi'] ?? '') ?></span>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge <?= $status_aset_class ?> bg-opacity-10 text-<?= str_replace('bg-', '', $status_aset_class) ?> border border-<?= str_replace('bg-', '', $status_aset_class) ?> border-opacity-10 rounded-pill px-2" style="font-size: 0.65rem;">
                                    <?= $item['status_aset'] ?>
                                </span>
                                <div class="<?= $kondisi_class ?> fw-bold mt-1" style="font-size: 0.7rem;"><?= $item['kondisi_aset'] ?? '-' ?></div>
                            </div>
                        </div>
                        <?php if($item['harga_perolehan']): ?>
                        <div class="text-muted mt-1" style="font-size: 0.7rem;">
                            Nilai: <strong class="text-dark">Rp <?= number_format($item['harga_perolehan'], 0, ',', '.') ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if($item['tgl_kembali_aktual']): ?>
                        <div class="text-success mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-check-circle-fill me-1"></i>Dikembalikan: <?= date('d M Y H:i', strtotime($item['tgl_kembali_aktual'])) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Total Nilai -->
        <?php 
            $total_nilai = array_sum(array_column($bast_items, 'harga_perolehan'));
        ?>
        <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center">
            <span class="text-muted small">Total <?= count($bast_items) ?> aset diserahkan</span>
            <div class="text-end">
                <div class="text-muted small">Total Nilai Aset</div>
                <div class="fw-bold text-dark fs-5">Rp <?= number_format($total_nilai, 0, ',', '.') ?></div>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>
</div>

<style>
    .hover-shadow:hover { 
        box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
        transform: translateY(-1px); 
    }
</style>
