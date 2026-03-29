<?php
// View: kpinjam/detail
require_once 'views/components/card.php';

$no_pinjam = 'PJM-' . str_pad($pinjam['id_pinjam'], 4, '0', STR_PAD_LEFT);

// Status config
$status_config = match($pinjam['status_peminjaman']) {
    'Proses'    => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
    'Aktif'     => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
    'Kembali'   => ['class' => 'bg-info',    'text' => 'text-info',    'icon' => 'bi-arrow-return-left'],
    'Terlambat' => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-exclamation-triangle-fill'],
    default     => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
};
?>

<?php
// Flash message dari update status
$msg_status = $_GET['status'] ?? '';
$msg_text = $_GET['msg'] ?? '';
if ($msg_status === 'success' && $msg_text): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= htmlspecialchars($msg_text, ENT_QUOTES) ?>',
        timer: 2000,
        showConfirmButton: false,
        customClass: { popup: 'rounded-4' }
    });
});
</script>
<?php endif; ?>

<div class="row g-4">
    <!-- Left Column: Info & Actions -->
    <div class="col-lg-4">
        <?php renderCardStart($no_pinjam); ?>

        <!-- Badge Status -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle <?= $status_config['class'] ?> bg-opacity-10 mb-3" style="width: 72px; height: 72px;">
                <i class="bi <?= $status_config['icon'] ?> <?= $status_config['text'] ?> fs-2"></i>
            </div>
            <div>
                <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-3 py-2 fs-6">
                    <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $pinjam['status_peminjaman'] ?>
                </span>
            </div>
        </div>

        <!-- Info Peminjam -->
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Informasi Peminjam</h6>
            
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $pinjam['nama_peminjam'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($pinjam['nama_peminjam'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars($pinjam['hp_peminjam'] ?? '-') ?></div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $pinjam['nama_pemberi'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($pinjam['nama_pemberi'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Penanggung Jawab</div>
                </div>
            </div>
        </div>

        <!-- Tanggal -->
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Timeline</h6>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-success bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-check text-success"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal Pinjam</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($pinjam['tgl_pinjam'])) ?> WIB</div>
                </div>
            </div>
            <div class="d-flex gap-3 align-items-start">
                <div class="rounded-circle bg-warning bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-event text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold small">Rencana Kembali</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <?= $pinjam['tgl_kembali_rencana'] ? date('d F Y, H:i', strtotime($pinjam['tgl_kembali_rencana'])) . ' WIB' : 'Belum ditentukan' ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="border-top pt-3 mt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Aksi</h6>
            <div class="d-grid gap-2">
                <?php if($pinjam['status_peminjaman'] === 'Proses'): ?>
                <form method="POST">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="new_status" value="Aktif">
                    <button type="submit" class="btn btn-success btn-sm rounded-pill w-100">
                        <i class="bi bi-check-circle me-2"></i>Setujui (Aktifkan)
                    </button>
                </form>
                <?php endif; ?>

                <?php if($pinjam['status_peminjaman'] === 'Aktif'): ?>
                <form method="POST">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="new_status" value="Kembali">
                    <button type="submit" class="btn btn-info btn-sm rounded-pill w-100 text-white">
                        <i class="bi bi-arrow-return-left me-2"></i>Proses Pengembalian
                    </button>
                </form>
                <?php endif; ?>

                <a href="?pg=kpinjam&fl=list" class="btn btn-light btn-sm rounded-pill border">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>

    <!-- Right Column: Detail Aset -->
    <div class="col-lg-8">
        <?php renderCardStart('Daftar Aset Dipinjam (' . count($pinjam_items) . ' item)'); ?>

        <?php if(!empty($pinjam['catatan'])): ?>
        <div class="alert alert-light border small mb-4">
            <i class="bi bi-chat-left-text me-2 text-primary"></i>
            <strong>Catatan:</strong> <?= nl2br(htmlspecialchars($pinjam['catatan'])) ?>
        </div>
        <?php endif; ?>

        <div class="row g-3">
            <?php foreach($pinjam_items as $item): 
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
            $total_nilai = array_sum(array_column($pinjam_items, 'harga_perolehan'));
        ?>
        <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center">
            <span class="text-muted small">Total <?= count($pinjam_items) ?> aset dipinjam</span>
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
