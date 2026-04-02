<?php
// View: penghapusan/detail
// Detail penghapusan aset (mirror kpinjam/detail)
require_once 'views/components/card.php';

$no_hapus = 'HPS-' . str_pad($hapus['id_hapus'], 4, '0', STR_PAD_LEFT);

// Status config
$status_config = match($hapus['status_penghapusan']) {
    'Pengajuan'  => ['class' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split'],
    'Disetujui'  => ['class' => 'bg-success', 'text' => 'text-success', 'icon' => 'bi-check-circle-fill'],
    'Ditolak'    => ['class' => 'bg-danger',  'text' => 'text-danger',  'icon' => 'bi-x-circle-fill'],
    default      => ['class' => 'bg-secondary','text' => 'text-secondary','icon' => 'bi-question-circle']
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
        <?php renderCardStart($no_hapus); ?>

        <!-- Badge Status -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle <?= $status_config['class'] ?> bg-opacity-10 mb-3" style="width: 72px; height: 72px;">
                <i class="bi <?= $status_config['icon'] ?> <?= $status_config['text'] ?> fs-2"></i>
            </div>
            <div>
                <span class="badge <?= $status_config['class'] ?> bg-opacity-10 <?= $status_config['text'] ?> border border-<?= str_replace('text-', '', $status_config['text']) ?> border-opacity-10 rounded-pill px-3 py-2 fs-6">
                    <i class="bi <?= $status_config['icon'] ?> me-1"></i><?= $hapus['status_penghapusan'] ?>
                </span>
            </div>
        </div>

        <!-- Info Pihak Terkait -->
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Pihak Terkait</h6>
            
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words = explode(' ', $hapus['nama_eksekutor'] ?? 'N/A');
                        $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                    ?>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($hapus['nama_eksekutor'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-person me-1"></i>Eksekutor (Pengaju)</div>
                </div>
            </div>

            <?php if($hapus['nama_penyetuju']): ?>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <?php 
                        $words2 = explode(' ', $hapus['nama_penyetuju'] ?? 'N/A');
                        $initials2 = strtoupper(substr($words2[0], 0, 1) . (isset($words2[1]) ? substr($words2[1], 0, 1) : ''));
                    ?>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 40px; height: 40px; font-size: 0.75rem;">
                        <?= $initials2 ?>
                    </div>
                </div>
                <div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($hapus['nama_penyetuju'] ?? '-') ?></div>
                    <div class="text-muted small"><i class="bi bi-shield-check me-1"></i>Penyetuju</div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Timeline -->
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Timeline</h6>
            <div class="d-flex gap-3 mb-3 align-items-start">
                <div class="rounded-circle bg-danger bg-opacity-10 p-2 flex-shrink-0">
                    <i class="bi bi-calendar-check text-danger"></i>
                </div>
                <div>
                    <div class="fw-bold small">Tanggal Pengajuan</div>
                    <div class="text-muted" style="font-size: 0.75rem;"><?= date('d F Y, H:i', strtotime($hapus['tgl_penghapusan'])) ?> WIB</div>
                </div>
            </div>
        </div>

        <!-- Alasan -->
        <?php if(!empty($hapus['alasan_umum'])): ?>
        <div class="border-top pt-3 mt-2">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Alasan Penghapusan</h6>
            <div class="alert alert-light border small mb-0">
                <i class="bi bi-chat-left-text me-2 text-danger"></i>
                <?= nl2br(htmlspecialchars($hapus['alasan_umum'])) ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="border-top pt-3 mt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.05em;">Aksi</h6>
            <div class="d-grid gap-2">
                <?php if($hapus['status_penghapusan'] === 'Pengajuan'): ?>
                <form method="POST">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="new_status" value="Disetujui">
                    <button type="submit" class="btn btn-success btn-sm rounded-pill w-100">
                        <i class="bi bi-check-circle me-2"></i>Setujui Penghapusan
                    </button>
                </form>
                <form method="POST">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="new_status" value="Ditolak">
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill w-100">
                        <i class="bi bi-x-circle me-2"></i>Tolak Penghapusan
                    </button>
                </form>
                <?php endif; ?>

                <a href="?pg=penghapusan&fl=list" class="btn btn-light btn-sm rounded-pill border">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>

        <?php renderCardEnd(); ?>
    </div>

    <!-- Right Column: Detail Aset -->
    <div class="col-lg-8">
        <?php renderCardStart('Daftar Aset Dihapus (' . count($hapus_items) . ' item)'); ?>

        <div class="row g-3">
            <?php foreach($hapus_items as $item): 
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
                        <?php if($item['kondisi_akhir']): ?>
                        <div class="text-danger mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-tag me-1"></i>Kondisi Akhir: <strong><?= htmlspecialchars($item['kondisi_akhir']) ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if($item['catatan_detail']): ?>
                        <div class="text-muted mt-1" style="font-size: 0.7rem;">
                            <i class="bi bi-chat-left-text me-1"></i><?= htmlspecialchars($item['catatan_detail']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if($item['harga_perolehan']): ?>
                        <div class="text-muted mt-1" style="font-size: 0.7rem;">
                            Nilai: <strong class="text-dark">Rp <?= number_format($item['harga_perolehan'], 0, ',', '.') ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Total Nilai -->
        <?php 
            $total_nilai = array_sum(array_column($hapus_items, 'harga_perolehan'));
        ?>
        <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center">
            <span class="text-muted small">Total <?= count($hapus_items) ?> aset dalam pengajuan</span>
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

<?php if(isset($_GET['print']) && $_GET['print'] == '1'): ?>
<style>
    @media print {
        @page { margin: 1cm; }
        header, #sidebar, .sidebar-overlay { 
            display: none !important; 
        }
        .main-content { 
            margin-left: 0 !important; 
            width: 100% !important; 
            padding: 0 !important;
        }
        body { 
            background-color: #fff !important; 
            color: #000 !important;
        }
        .card-premium {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
        form button, a.btn, .action-btn, .hover-shadow { 
            display: none !important; 
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Wait for icons and styles to apply securely before triggering the print
        setTimeout(() => {
            window.print();
            // Optional: Close tab automatically after printing/cancelling if opened in a new tab
            window.onafterprint = function() {
                window.close();
            };
        }, 800);
    });
</script>
<?php endif; ?>
