<?php
// View: bast/detail
// Arsip dokumen BAST — dinamis berdasarkan tipe_bast
require_once 'views/components/card.php';

$is_peminjaman = $bast['tipe_bast'] === 'Peminjaman';
$is_penghapusan = $bast['tipe_bast'] === 'Penghapusan';
$is_penyerahan = $bast['tipe_bast'] === 'Penyerahan';

// Tipe config
$tipe_config = match($bast['tipe_bast']) {
    'Peminjaman'  => ['color' => 'info',   'icon' => 'bi-arrow-left-right', 'label' => 'BAST Peminjaman'],
    'Penghapusan' => ['color' => 'danger',  'icon' => 'bi-trash3',           'label' => 'BAST Penghapusan'],
    'Penyerahan'  => ['color' => 'success', 'icon' => 'bi-box-seam',         'label' => 'BAST Penyerahan'],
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
} elseif ($is_penyerahan) {
    $status_val = $bast['status_bast'] ?? 'Menunggu';
    $status_config = match($status_val) {
        'Menunggu'   => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
        'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
        'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
        default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
    };
} else {
    $status_val = '-';
    $status_config = ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle'];
}
?>

<style>
    /* Pengaturan Khusus Cetak */
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        
        body {
            display: block !important;
            margin: 0;
            background: white;
            padding: 0;
        }

        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        @page { margin: 1cm; }
    }
</style>

<div class="row g-4" id="mainContentArea">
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
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Pihak Terkait</h6>
            
            <?php if($is_peminjaman && $bast_ref): ?>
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
            <?php elseif($is_penghapusan && $bast_ref): ?>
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
            <?php elseif($is_penyerahan): ?>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $bast['nama_serah'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast['nama_serah'] ?? '-') ?></div>
                    <div class="text-muted small">
                        <i class="bi bi-arrow-down-right me-1"></i>Pihak Penyerah
                        <?php if($bast['tgl_approve_serah']): ?>
                            <span class="badge bg-success ms-1"><i class="bi bi-check"></i> Disetujui</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark ms-1"><i class="bi bi-clock"></i> Menunggu</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $bast['nama_terima'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($bast['nama_terima'] ?? '-') ?></div>
                    <div class="text-muted small">
                        <i class="bi bi-arrow-up-right me-1"></i>Pihak Penerima
                        <?php if($bast['tgl_approve_terima']): ?>
                            <span class="badge bg-success ms-1"><i class="bi bi-check"></i> Disetujui</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark ms-1"><i class="bi bi-clock"></i> Menunggu</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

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
            
            <?php 
            $lbl_serah = match($bast['tipe_bast']) {
                'Peminjaman' => 'Disetujui Pemberi',
                'Penghapusan' => 'Disetujui Eksekutor',
                default => 'Disetujui Penyerah'
            };
            $lbl_terima = match($bast['tipe_bast']) {
                'Peminjaman' => 'Disetujui Peminjam',
                'Penghapusan' => 'Disetujui Penyetuju',
                default => 'Disetujui Penerima'
            };
            ?>
            <?php if(!empty($bast['tgl_approve_serah'])): ?>
            <div class="d-flex gap-3 align-items-start mb-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-check2 text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small"><?= $lbl_serah ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast['tgl_approve_serah'])) ?> WIB</div>
                </div>
            </div>
            <?php endif; ?>
            <?php if(!empty($bast['tgl_approve_terima'])): ?>
            <div class="d-flex gap-3 align-items-start mb-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-check2-all text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small"><?= $lbl_terima ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($bast['tgl_approve_terima'])) ?> WIB</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Navigasi & Action -->
        <div class="border-top pt-3 mt-3">
            <div class="d-grid gap-2">
                <div class="d-flex gap-2">
                    <?php if ($bast['status_bast'] === 'Disetujui'): ?>
                        <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill w-50">
                            <i class="bi bi-printer me-2"></i>Cetak (PDF)
                        </button>
                        <a href="?pg=bast&fl=export&id=<?= $bast['id_bast'] ?>" class="btn btn-outline-success btn-sm rounded-pill w-50" target="_blank">
                            <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                        </a>
                    <?php else: ?>
                        <button class="btn btn-outline-secondary btn-sm rounded-pill w-50" disabled title="Menunggu persetujuan">
                            <i class="bi bi-printer me-2"></i>Cetak (PDF)
                        </button>
                        <button class="btn btn-outline-secondary btn-sm rounded-pill w-50" disabled title="Menunggu persetujuan">
                            <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                        </button>
                    <?php endif; ?>
                </div>
                
                <hr class="my-1">
                <?php 
                $btn_serah = match($bast['tipe_bast']) {
                    'Peminjaman' => 'Approve sebagai Pemberi',
                    'Penghapusan' => 'Approve sebagai Eksekutor',
                    default => 'Approve sebagai Penyerah'
                };
                $btn_terima = match($bast['tipe_bast']) {
                    'Peminjaman' => 'Approve sebagai Peminjam',
                    'Penghapusan' => 'Approve sebagai Penyetuju',
                    default => 'Approve sebagai Penerima'
                };
                ?>
                <?php if($bast['status_bast'] === 'Menunggu'): // Berlaku untuk semua tipe BAST ?>
                    <?php 
                    $session_id = $_SESSION['id_pegawai'] ?? 0;
                    if ($session_id == $bast['id_user_serah'] && empty($bast['tgl_approve_serah'])): ?>
                    <form method="POST" class="mb-2">
                        <input type="hidden" name="action" value="approve">
                        <input type="hidden" name="role_as" value="serah">
                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill shadow-sm"><i class="bi bi-check-circle me-2"></i><?= $btn_serah ?></button>
                    </form>
                    <?php endif; ?>
                    <?php if ($session_id == $bast['id_user_terima'] && empty($bast['tgl_approve_terima'])): ?>
                    <form method="POST" class="mb-2">
                        <input type="hidden" name="action" value="approve">
                        <input type="hidden" name="role_as" value="terima">
                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill shadow-sm"><i class="bi bi-check-circle me-2"></i><?= $btn_terima ?></button>
                    </form>
                    <?php endif; ?>
                <?php endif; ?>
                
                <hr class="my-1">
                <?php if($is_peminjaman): ?>
                <a href="?pg=kpinjam&fl=detail&id=<?= $bast_ref['id_pinjam'] ?? '' ?>" class="btn btn-info btn-sm rounded-pill text-white mt-1">
                    <i class="bi bi-pencil-square me-2"></i>Kelola di Peminjaman
                </a>
                <?php elseif($is_penghapusan): ?>
                <a href="?pg=penghapusan&fl=detail&id=<?= $bast_ref['id_hapus'] ?? '' ?>" class="btn btn-danger btn-sm rounded-pill mt-1">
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
        $item_label = $is_peminjaman ? 'Daftar Aset Diserahkan' : ($is_penghapusan ? 'Daftar Aset Dihapus' : 'Daftar Aset');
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

<!-- PRINT AREA BAST -->
<div id="printArea" class="d-none d-print-block p-4 bg-white text-dark">
    <div class="text-center mb-4 border-bottom pb-3">
        <h3 class="fw-bold mb-1">BERITA ACARA SERAH TERIMA (BAST)</h3>
        <h5 class="text-uppercase text-secondary mb-2"><?= htmlspecialchars($bast['tipe_bast']) ?></h5>
        <h6 class="mb-0">Nomor: <?= htmlspecialchars($bast['no_bast']) ?></h6>
    </div>

    <div class="row mb-5">
        <div class="col-6">
            <table class="table table-sm table-borderless">
                <tr><td width="150" class="fw-bold">Tanggal Dibuat</td><td>: <?= date('d F Y', strtotime($bast['tgl_dibuat'])) ?></td></tr>
                <tr><td class="fw-bold">Petugas BAST</td><td>: <?= htmlspecialchars($bast['nama_petugas'] ?? '-') ?></td></tr>
                <tr><td class="fw-bold">Status BAST</td><td>: <?= htmlspecialchars($bast['status_bast']) ?></td></tr>
            </table>
        </div>
        <div class="col-6">
            <table class="table table-sm table-borderless">
            <?php if($is_peminjaman && $bast_ref): ?>
                <tr><td width="150" class="fw-bold">Penerima Aset</td><td>: <?= htmlspecialchars($bast_ref['nama_peminjam'] ?? '-') ?></td></tr>
                <tr><td class="fw-bold">Penyerah Aset</td><td>: <?= htmlspecialchars($bast_ref['nama_pemberi'] ?? '-') ?></td></tr>
            <?php elseif($is_penghapusan && $bast_ref): ?>
                <tr><td width="150" class="fw-bold">Diserahkan Ke</td><td>: Eksekutor (<?= htmlspecialchars($bast_ref['nama_eksekutor'] ?? '-') ?>)</td></tr>
                <tr><td class="fw-bold">Disetujui Oleh</td><td>: <?= htmlspecialchars($bast_ref['nama_penyetuju'] ?? '-') ?></td></tr>
            <?php elseif($is_penyerahan): ?>
                <tr><td width="150" class="fw-bold">Pihak Penyerah</td><td>: <?= htmlspecialchars($bast['nama_serah'] ?? '-') ?></td></tr>
                <tr><td class="fw-bold">Pihak Penerima</td><td>: <?= htmlspecialchars($bast['nama_terima'] ?? '-') ?></td></tr>
            <?php endif; ?>
            </table>
        </div>
    </div>

    <div class="mb-4">
        <h6 class="fw-bold">Daftar Aset Terkait:</h6>
        <table class="table table-bordered border-dark table-sm">
            <thead class="table-light border-dark">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Aset</th>
                    <th>Nama Aset</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($bast_items as $item): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($item['kode_aset'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['nama_aset'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['nama_lokasi'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($item['kondisi_aset'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-5 pt-5 row text-center">
        <?php if($is_peminjaman && $bast_ref): ?>
            <div class="col-6">
                <p>Pihak Penerima,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_peminjam'] ?? '-') ?></p>
            </div>
            <div class="col-6">
                <p>Pihak Penyerah,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_pemberi'] ?? '-') ?></p>
            </div>
        <?php elseif($is_penghapusan && $bast_ref): ?>
            <div class="col-6">
                <p>Eksekutor Penghapusan,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_eksekutor'] ?? '-') ?></p>
            </div>
            <div class="col-6">
                <p>Pihak Penyetuju,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_penyetuju'] ?? '-') ?></p>
            </div>
        <?php elseif($is_penyerahan): ?>
            <div class="col-6">
                <p>Pihak Penerima,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast['nama_terima'] ?? '-') ?></p>
            </div>
            <div class="col-6">
                <p>Pihak Penyerah,</p><br><br><br>
                <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast['nama_serah'] ?? '-') ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .hover-shadow:hover { 
        box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
        transform: translateY(-1px); 
    }
</style>

<?php if(isset($_GET['print']) && $_GET['print'] == '1'): ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Beri waktu sebentar agar render CSS Kop Surat dan font selesai
        setTimeout(() => {
            window.print();
            // Setelah jendela print di-cancel atau di-save, tutup otomatis tab-nya
            window.onafterprint = function() {
                window.close();
            };
        }, 800);
    });
</script>
<?php endif; ?>
