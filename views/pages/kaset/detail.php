<?php
// View: kaset/detail
require_once 'views/components/card.php';

$img = !empty($asset['img']) ? $asset['img'] : 'assets/img/no-image.png';
$qr_url = "index.php?pg=kaset&fl=detail&id=" . $asset['id_aset'];
?>

<div class="row g-4">
    <!-- Quick Actions & QR Code -->
    <div class="col-lg-4">
        <?php renderCardStart('Aset QR Code'); ?>
        <div class="text-center mb-4">
            <div id="qrcode" class="d-inline-block p-3 bg-white rounded-3 shadow-sm border mb-3"></div>
            <div class="small text-muted mb-3"><?= htmlspecialchars($asset['kode_aset']) ?></div>
            <div class="d-grid gap-2">
                <button onclick="printQR()" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="bi bi-printer me-2"></i>Cetak QR Asset
                </button>
                <a href="?pg=kaset&fl=edit&id=<?= $asset['id_aset'] ?>" class="btn btn-primary btn-sm rounded-pill">
                    <i class="bi bi-pencil-square me-2"></i>Edit Informasi
                </a>
            </div>
        </div>
        
        <div class="border-top pt-3">
            <h6 class="fw-bold mb-3 small text-uppercase text-muted">Aktivitas Terakhir</h6>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-success bg-opacity-10 p-2">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold small">Status Diupdate</div>
                    <div class="text-muted extra-small"><?= date('d M Y, H:i', strtotime($asset['updated_at'])) ?></div>
                </div>
            </div>
            <div class="d-flex gap-3">
                <div class="flex-shrink-0">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-2">
                        <i class="bi bi-plus-circle text-primary fs-5"></i>
                    </div>
                </div>
                <div>
                    <div class="fw-bold small">Aset Terdaftar</div>
                    <div class="text-muted extra-small"><?= date('d M Y, H:i', strtotime($asset['created_at'])) ?></div>
                </div>
            </div>
        </div>
        <?php renderCardEnd(); ?>
    </div>

    <!-- Asset Main Information -->
    <div class="col-lg-8">
        <?php renderCardStart('Informasi Detail Aset'); ?>
        <div class="row align-items-center mb-4 pb-4 border-bottom">
            <div class="col-auto">
                <div class="rounded-4 overflow-hidden border shadow-sm" style="width: 120px; height: 120px;">
                    <img src="<?= $img ?>" class="w-100 h-100 object-fit-cover" onerror="this.src='https://placehold.co/200x200?text=No+Image'">
                </div>
            </div>
            <div class="col">
                <div class="badge bg-primary bg-opacity-10 text-primary mb-2 rounded-pill px-3">
                    ID: <?= str_pad($asset['id_aset'], 5, '0', STR_PAD_LEFT) ?>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= htmlspecialchars($asset['nama_aset']) ?></h3>
                <p class="text-muted mb-0"><i class="bi bi-tag-fill me-2"></i><?= htmlspecialchars($asset['kode_aset']) ?></p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border border-white">
                    <div class="text-muted small mb-1">Kategori</div>
                    <div class="fw-bold text-dark"><?= htmlspecialchars($asset['nama_kategori'] ?? 'N/A') ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border border-white">
                    <div class="text-muted small mb-1">Lokasi</div>
                    <div class="fw-bold text-dark"><i class="bi bi-geo-alt me-1 text-primary"></i><?= htmlspecialchars($asset['nama_lokasi'] ?? 'N/A') ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border border-white">
                    <div class="text-muted small mb-1">Status Aset</div>
                    <?php
                    $status_class = match($asset['status_aset']) {
                        'Tersedia' => 'bg-success',
                        'Dipinjam' => 'bg-warning',
                        'Maintenance' => 'bg-info',
                        'Dihapuskan' => 'bg-danger',
                        default => 'bg-secondary'
                    };
                    ?>
                    <span class="badge <?= $status_class ?> bg-opacity-10 text-<?= str_replace('bg-', '', $status_class) ?> border border-<?= str_replace('bg-', '', $status_class) ?> border-opacity-10 rounded-pill px-3">
                        <?= $asset['status_aset'] ?>
                    </span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border border-white">
                    <div class="text-muted small mb-1">Kondisi</div>
                    <?php
                    $kondisi_class = match($asset['kondisi_aset']) {
                        'Sangat Baik', 'Baik' => 'text-success',
                        'Rusak Ringan' => 'text-warning',
                        'Rusak Berat' => 'text-danger',
                        default => 'text-muted'
                    };
                    ?>
                    <div class="fw-bold <?= $kondisi_class ?>"><?= $asset['kondisi_aset'] ?></div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-3">Spesifikasi</h6>
            <div class="p-3 rounded-3 bg-light border border-white min-h-100">
                <?= nl2br(htmlspecialchars($asset['spesifikasi'] ?? '-')) ?>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="text-muted small mb-1">Harga Perolehan</div>
                <div class="fw-bold text-dark">Rp <?= number_format($asset['harga_perolehan'], 0, ',', '.') ?></div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small mb-1">Tanggal Perolehan</div>
                <div class="fw-bold text-dark"><?= date('d F Y', strtotime($asset['tgl_perolehan'])) ?></div>
            </div>
        </div>

        <div class="mt-5 pt-3 border-top text-end">
            <a href="?pg=kaset&fl=list" class="btn btn-light rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
            </a>
        </div>
        <?php renderCardEnd(); ?>
    </div>
</div>

<!-- Print Only QR Section -->
<div id="printArea" class="d-none">
    <div style="text-align: center; padding: 50px; border: 2px dashed #ccc; border-radius: 20px; width: 300px; margin: 0 auto;">
        <h2 style="font-family: sans-serif; margin-bottom: 20px;"><?= htmlspecialchars($asset['nama_aset']) ?></h2>
        <div id="print-qrcode" style="margin-bottom: 20px;"></div>
        <p style="font-family: monospace; font-size: 1.2rem; margin-top: 10px;"><?= $asset['kode_aset'] ?></p>
        <p style="font-family: sans-serif; font-size: 0.8rem; color: #666;">SmartAsset Management System</p>
    </div>
</div>

<!-- QR Code Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // Initialize QR Code
    const qrText = "<?= $full_url ?>";
    
    new QRCode(document.getElementById("qrcode"), {
        text: qrText,
        width: 180,
        height: 180,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    // Initialize Print QR Code
    new QRCode(document.getElementById("print-qrcode"), {
        text: qrText,
        width: 250,
        height: 250,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    function printQR() {
        const printContent = document.getElementById('printArea').innerHTML;
        const originalContent = document.body.innerHTML;
        
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContent;
        // Re-initialize scripts if needed or just reload
        location.reload(); 
    }
</script>

<style>
    .extra-small { font-size: 0.7rem; }
    .min-h-100 { min-height: 100px; }
    @media print {
        body * { visibility: hidden; }
        #printArea, #printArea * { visibility: visible; }
        #printArea { position: absolute; left: 0; top: 0; display: block !important; }
    }
</style>
