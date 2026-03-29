<?php
// View: bast/detail
// Arsip dokumen BAST — dinamis berdasarkan tipe_bast
require_once 'views/components/card.php';

$is_peminjaman = $bast['tipe_bast'] === 'Peminjaman';
$is_penghapusan = $bast['tipe_bast'] === 'Penghapusan';

// Tipe config
$tipe_config = match($bast['tipe_bast']) {
    'Peminjaman'  => ['color' => 'info',   'icon' => 'bi-arrow-left-right', 'label' => 'BAST Peminjaman'],
    'Penghapusan' => ['color' => 'danger',  'icon' => 'bi-trash3',           'label' => 'BAST Penghapusan'],
    default       => ['color' => 'secondary','icon' => 'bi-question-circle', 'label' => 'BAST']
};

// Status config 
if ($is_peminjaman && $bast_ref) {
    $status_val = $bast_ref['status_peminjaman'];
    $status_config = match($status_val) {
        'Proses'    => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
        'Aktif'     => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
        'Kembali'   => ['class' => 'bg-info',    'text' => 'text-info',    'icon' => 'bi-arrow-return-left'],
        'Terlambat' => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-exclamation-triangle-fill'],
        default     => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
    };
} elseif ($is_penghapusan && $bast_ref) {
    $status_val = $bast_ref['status_penghapusan'];
    $status_config = match($status_val) {
        'Pengajuan'  => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
        'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
        'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
        default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
    };
} else {
    $status_val = '-';
    $status_config = ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle'];
}
?>

<div class="row g-4">
    <!-- Left Column: Info Dokumen -->
    <div class="col-lg-4">
        <?php renderCardStart($bast['no_bast']); ?>

        <!-- Badge Tipe & Status -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-<?= $tipe_config['color'] ?> bg-opacity-10 mb-3" style="width: 72px; height: 72px;">
                <i class="bi <?= $tipe_config['icon'] ?> text-<?= $tipe_config['color'] ?> fs-2"></i>
            </div>
            <div class="mb-2">
                <span class="badge bg-<?= $tipe_config['color'] ?> bg-opacity-10 text-<?= $tipe_config['color'] ?> border border-<?= $tipe_config['color'] ?> border-opacity-10 rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    <i class="bi <?= $tipe_config['icon'] ?> me-1"></i><?= $tipe_config['label'] ?>
                </span>
            </div>
            <div>
                <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-3 py-2 fs-6">
                    <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $status_val ?>
                </span>
            </div>
            <div class="mt-2">
                <span class="badge bg-light text-muted border rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    <i class="bi bi-file-earmark-text me-1"></i>Dokumen Arsip
                </span>
            </div>
        </div>

        <!-- Petugas BAST -->
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Petugas BAST</h6>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words_p = explode(' ', $bast['nama_petugas'] ?? 'N/A');
                        $initials_p = strtoupper(substr($words_p[0], 0, 1) . (isset($words_p[1]) ? substr($words_p[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials_p ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast['nama_petugas'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Petugas Pemroses</div>
                </div>
            </div>
        </div>

        <!-- Pihak Terkait (dinamis) -->
        <?php if($bast_ref): ?>
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Pihak Terkait</h6>
            
            <?php if($is_peminjaman): ?>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $bast_ref['nama_peminjam'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast_ref['nama_peminjam'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-person me-1"></i>Penerima Aset</div>
                </div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $bast_ref['nama_pemberi'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast_ref['nama_pemberi'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Penyerah Aset</div>
                </div>
            </div>
            <?php elseif($is_penghapusan): ?>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $bast_ref['nama_eksekutor'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast_ref['nama_eksekutor'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-person me-1"></i>Eksekutor</div>
                </div>
            </div>
            <?php if(!empty($bast_ref['nama_penyetuju'])): ?>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $bast_ref['nama_penyetuju'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast_ref['nama_penyetuju'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Penyetuju</div>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Timeline -->
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Timeline</h6>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-primary bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-check text-primary"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal BAST Dibuat</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast['tgl_dibuat'])) ?> WIB</div>
                </div>
            </div>
            <?php if($is_peminjaman && $bast_ref): ?>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-event text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal Pinjam</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast_ref['tgl_pinjam'])) ?> WIB</div>
                </div>
            </div>
            <?php if($bast_ref['tgl_kembali_rencana']): ?>
            <div class="d-flex gap-3 align-items-start">
                <div class="rounded-circle bg-warning bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-event text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold small">Rencana Pengembalian</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast_ref['tgl_kembali_rencana'])) ?> WIB</div>
                </div>
            </div>
            <?php endif; ?>
            <?php elseif($is_penghapusan && $bast_ref): ?>
            <div class="d-flex gap-3 align-items-start">
                <div class="rounded-circle bg-danger bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-x text-danger"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal Penghapusan</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast_ref['tgl_penghapusan'])) ?> WIB</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Navigasi -->
        <div class="border-top pt-3 mt-3">
            <div class="d-grid gap-2">
                <?php if($is_peminjaman): ?>
                <a href="?pg=kpinjam&fl=detail&id=<?= $bast_ref['id_pinjam'] ?? '' ?>" class="btn btn-info btn-sm rounded-pill text-white">
                    <i class="bi bi-pencil-square me-2"></i>Kelola di Peminjaman
                </a>
                <?php elseif($is_penghapusan): ?>
                <a href="?pg=penghapusan&fl=detail&id=<?= $bast_ref['id_hapus'] ?? '' ?>" class="btn btn-danger btn-sm rounded-pill">
                    <i class="bi bi-pencil-square me-2"></i>Kelola di Penghapusan
                </a>
                <?php endif; ?>
                <a href="?pg=bast&fl=list" class="btn btn-light btn-sm rounded-pill border">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Arsip
                </a>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>

    <!-- Right Column: Detail Aset -->
    <div class="col-lg-8">
        <?php 
        $item_label = $is_peminjaman ? 'Daftar Aset Diserahkan' : 'Daftar Aset Dihapus';
        renderCardStart($item_label . ' (' . count($bast_items) . ' item)'); 
        ?>

        <?php if($is_peminjaman && !empty($bast_ref['catatan'])): ?>
        <div class="alert alert-light border small mb-4">
            <i class="bi bi-chat-left-text me-2 text-primary"></i>
            <strong>Catatan:</strong> <?= nl2br(htmlspecialchars($bast_ref['catatan'])) ?>
        </div>
        <?php endif; ?>

        <?php if($is_penghapusan && !empty($bast_ref['alasan_umum'])): ?>
        <div class="alert alert-light border small mb-4">
            <i class="bi bi-chat-left-text me-2 text-danger"></i>
            <strong>Alasan:</strong> <?= nl2br(htmlspecialchars($bast_ref['alasan_umum'])) ?>
        </div>
        <?php endif; ?>

        <?php if(!empty($bast['catatan_kondisi'])): ?>
        <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 small mb-4">
            <i class="bi bi-clipboard-check me-2"></i>
            <strong>Catatan BAST:</strong> <?= nl2br(htmlspecialchars($bast['catatan_kondisi'])) ?>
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
                        <?php // Peminjaman specific ?>
                        <?php if($is_peminjaman && !empty($item['tgl_kembali_aktual'])): ?>
                        <div class="text-success mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-check-circle-fill me-1"></i>Dikembalikan: <?= date('d M Y H:i', strtotime($item['tgl_kembali_aktual'])) ?>
                        </div>
                        <?php endif; ?>
                        <?php // Penghapusan specific ?>
                        <?php if($is_penghapusan && !empty($item['kondisi_akhir'])): ?>
                        <div class="text-danger mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-tag me-1"></i>Kondisi Akhir: <strong><?= htmlspecialchars($item['kondisi_akhir']) ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if($is_penghapusan && !empty($item['catatan_detail'])): ?>
                        <div class="text-muted mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-chat-left-text me-1"></i><?= htmlspecialchars($item['catatan_detail']) ?>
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
            <span class="text-muted small">Total <?= count($bast_items) ?> aset dalam dokumen</span>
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
