<?php
// View: kaset/detail
require_once 'views/components/card.php';

$img = !empty($asset['img']) ? $asset['img'] : 'assets/img/no-image.png';
$qr_url = "index.php?pg=kaset&fl=detail&id=" . $asset['id_aset'];
$full_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/" . $qr_url;
?>

<style>
    .extra-small { font-size: 0.7rem; }
    .min-h-100 { min-height: 100px; }

    /* Pengaturan Khusus Cetak */
    @media print {
        /* Sembunyikan semua elemen di halaman kecuali printArea */
        body * { 
            visibility: hidden; 
        }
        
        #printArea, #printArea * { 
            visibility: visible; 
        }

        /* Membuat body menjadi container flex agar konten di tengah kertas */
        body {
            display: flex !important;
            justify-content: center; /* Tengah horizontal */
            align-items: center;     /* Tengah vertikal */
            height: 100vh;           /* Tinggi penuh satu halaman */
            margin: 0;
            background: white;
        }

        #printArea {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: block !important;
            width: auto !important;
        }

        /* Menghilangkan header/footer otomatis dari browser */
        @page {
            margin: 0;
        }
    }
</style>

<div class="row g-4">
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

        <?php renderCardEnd(); ?>
    </div>
</div> <!-- End of row g-4 -->

<!-- Tambahan Riwayat BAST (Full Width) -->
<div class="row mt-4">
    <div class="col-12">
        <?php renderCardStart('Riwayat Serah Terima (BAST)'); ?>
        <?php if (empty($riwayat_bast)): ?>
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                Belum ada riwayat serah terima (BAST) Peminjaman/Penempatan untuk aset ini.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle table-sm">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 py-3">No. BAST</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Tipe</th>
                            <th class="py-3">Pihak Terlibat</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_bast as $rb): ?>
                            <tr>
                                <td class="ps-3 py-2"><span class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($rb['no_bast']) ?></span></td>
                                <td class="text-muted" style="font-size: 0.85rem;"><?= date('d M Y, H:i', strtotime($rb['tgl_dibuat'])) ?></td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill px-2" style="font-size: 0.75rem;">
                                        <?= htmlspecialchars($rb['tipe_bast']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="small" style="font-size: 0.8rem;">
                                        <div class="text-muted mb-1"><span class="d-inline-block text-center" style="width: 16px;"><i class="bi bi-box-arrow-up-right text-warning"></i></span> Diserahkan: <span class="text-dark fw-medium"><?= htmlspecialchars($rb['nama_serah'] ?? 'Sistem') ?></span></div>
                                        <div class="text-muted"><span class="d-inline-block text-center" style="width: 16px;"><i class="bi bi-box-arrow-in-down-left text-info"></i></span> Diterima: <span class="text-dark fw-medium"><?= htmlspecialchars($rb['nama_terima'] ?? 'Sistem') ?></span></div>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                    $statusClass = match($rb['status_bast']) {
                                        'Menunggu' => 'bg-warning text-dark',
                                        'Disetujui' => 'bg-success text-white',
                                        'Ditolak' => 'bg-danger text-white',
                                        default => 'bg-secondary text-white'
                                    };
                                    ?>
                                    <span class="badge <?= $statusClass ?> rounded-pill px-3" style="font-size: 0.75rem; font-weight: 500; font-family: 'Inter', sans-serif;"><?= htmlspecialchars($rb['status_bast']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <?php renderCardEnd(); ?>
    </div>
</div>

<!-- Tombol Kembali Paling Bawah -->
<div class="mt-4 mb-2 text-end">
    <a href="?pg=kaset&fl=list" class="btn btn-secondary bg-white text-dark rounded-pill px-4 shadow-sm border fw-medium">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Aset
    </a>
</div>

<div id="printArea" class="d-none">
    <div style="text-align: center; padding: 40px; border: 3px dashed #333; border-radius: 30px; width: 380px; background: white; margin: 0 auto;">
        <h2 style="font-family: sans-serif; margin-bottom: 25px; color: #000; font-weight: bold;"><?= htmlspecialchars($asset['nama_aset']) ?></h2>
        
        <div style="display: flex; justify-content: center; margin-bottom: 20px;">
            <div id="print-qrcode"></div>
        </div>
        
        <p style="font-family: 'Courier New', Courier, monospace; font-size: 1.5rem; font-weight: bold; margin: 10px 0; letter-spacing: 2px;"><?= $asset['kode_aset'] ?></p>
        <hr style="border: 1px solid #eee; margin: 15px 0;">
        <p style="font-family: sans-serif; font-size: 0.8rem; color: #666; text-transform: uppercase; letter-spacing: 1px;">SmartAsset Management System</p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    // Data URL untuk QR
    const qrText = "<?= $full_url ?>";
    
    // QR di layar Detail
    new QRCode(document.getElementById("qrcode"), {
        text: qrText,
        width: 180,
        height: 180,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    // QR di area Cetak
    new QRCode(document.getElementById("print-qrcode"), {
        text: qrText,
        width: 250,
        height: 250,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });

    function printQR() {
        const printContent = document.getElementById('printArea');
        const originalContent = document.body.innerHTML;

        // Gunakan metode clone agar elemen asli tidak rusak
        const contentClone = printContent.cloneNode(true);
        contentClone.classList.remove('d-none');

        // Ganti isi body sementara untuk printing
        document.body.innerHTML = '';
        document.body.appendChild(contentClone);

        window.print();

        // Kembalikan ke tampilan semula
        document.body.innerHTML = originalContent;
        
        // Reload diperlukan untuk re-inisialisasi event listener JavaScript
        location.reload(); 
    }
</script>