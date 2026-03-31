<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Aset | SiAsset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .scan-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .timeline-item {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: -1.5rem;
            width: 2px;
            background-color: #e9ecef;
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-icon {
            position: absolute;
            left: -0.4rem;
            top: 0;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            background-color: #0d6efd;
            border: 2px solid #fff;
        }
    </style>
</head>
<body class="py-5">

<div class="container scan-container">
    <div class="text-center mb-5">
        <div class="d-inline-flex align-items-center justify-content-center p-3 bg-white rounded-circle shadow-sm mb-3">
            <i class="bi bi-box-seam text-primary fs-1"></i>
        </div>
        <h2 class="fw-bold">Pelacakan Aset</h2>
        <p class="text-muted">SmartAsset Management System</p>
    </div>

    <?php if(empty($code)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center p-5">
            <i class="bi bi-qr-code-scan display-1 text-muted mb-3 d-block"></i>
            <h4 class="fw-bold">Scan QR Code</h4>
            <p class="text-muted">Arahkan kamera ke QR code aset untuk memindai, atau berikan parameter <code>?code=</code> di URL.</p>
            <!-- Here you can embed an HTML5 QR scanner if needed -->
            <form method="GET" class="mt-4">
                <input type="hidden" name="pg" value="tracking">
                <input type="hidden" name="fl" value="scan">
                <div class="input-group">
                    <input type="text" name="code" class="form-control form-control-lg bg-light" placeholder="Masukkan Kode Unik Aset...">
                    <button class="btn btn-primary btn-lg" type="submit">Lacak Aset</button>
                </div>
            </form>
        </div>
    <?php elseif(empty($asset)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center p-5">
            <i class="bi bi-x-circle display-1 text-danger mb-3 d-block"></i>
            <h4 class="fw-bold">Aset Tidak Ditemukan</h4>
            <p class="text-muted">Aset dengan kode <strong><?= htmlspecialchars($code) ?></strong> tidak terdaftar di dalam sistem kami.</p>
            <a href="?pg=tracking&fl=scan" class="btn btn-primary mt-3 rounded-pill px-4">Kembali Scan</a>
        </div>
    <?php else: ?>
        <!-- Aset Ditemukan -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="bg-primary text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-white text-primary rounded-pill mb-2"><?= htmlspecialchars($asset['kode_aset']) ?></span>
                        <h4 class="fw-bold mb-0"><?= htmlspecialchars($asset['nama_aset']) ?></h4>
                    </div>
                    <?php if(!empty($asset['img'])): ?>
                        <img src="<?= htmlspecialchars($asset['img']) ?>" class="rounded-3 object-fit-cover shadow" width="70" height="70" onerror="this.style.display='none'">
                    <?php else: ?>
                        <div class="bg-white bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="bi bi-image fs-1 opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-4 bg-white">
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="small text-muted mb-1">Kategori</div>
                        <div class="fw-semibold"><?= htmlspecialchars($asset['nama_kategori']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted mb-1">Lokasi Terkini</div>
                        <div class="fw-semibold"><i class="bi bi-geo-alt me-1 text-primary"></i><?= htmlspecialchars($asset['nama_lokasi']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted mb-1">Status Aset</div>
                        <?php
                        $status_class = match($asset['status_aset']) {
                            'Tersedia' => 'text-success',
                            'Dipinjam' => 'text-warning',
                            'Maintenance' => 'text-info',
                            'Dihapuskan' => 'text-danger',
                            default => 'text-secondary'
                        };
                        ?>
                        <div class="fw-bold <?= $status_class ?>"><?= $asset['status_aset'] ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted mb-1">Kondisi</div>
                        <div class="fw-semibold"><?= htmlspecialchars($asset['kondisi_aset']) ?></div>
                    </div>
                </div>

                <div class="border-top pt-4">
                    <h5 class="fw-bold mb-4">Riwayat Serah Terima (BAST)</h5>
                    
                    <?php if(empty($history)): ?>
                        <div class="text-center text-muted py-3">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada riwayat BAST.
                        </div>
                    <?php else: ?>
                        <div class="timeline ps-2">
                            <?php foreach($history as $h): ?>
                                <div class="timeline-item">
                                    <div class="timeline-icon bg-<?= $h['tipe']=='Penghapusan'?'danger':($h['tipe']=='Peminjaman'?'info':'success') ?>"></div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="fw-bold text-dark"><?= $h['tipe'] ?></div>
                                        <div class="small text-muted"><?= date('d M Y', strtotime($h['tanggal'])) ?></div>
                                    </div>
                                    <div class="small text-secondary mb-1">Pihak: <?= htmlspecialchars($h['pihak_terkait'] ?: '-') ?></div>
                                    <span class="badge bg-light text-dark border extra-small"><?= $h['status'] ?></span>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="timeline-item">
                                <div class="timeline-icon bg-primary"></div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-bold text-dark">Aset Didaftarkan</div>
                                    <div class="small text-muted"><?= date('d M Y', strtotime($asset['created_at'])) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="text-center">
            <a href="?pg=tracking&fl=scan" class="text-decoration-none p-2"><i class="bi bi-arrow-left me-1"></i> Scan Aset Lain</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
