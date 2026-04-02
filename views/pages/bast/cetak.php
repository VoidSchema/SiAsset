<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak BAST - <?= htmlspecialchars($bast['no_bast']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fff; color: #000; }
        .signature-space { height: 100px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="container my-4" style="max-width: 900px;">
        <div class="text-end mb-4 no-print">
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Dokumen</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
        </div>

        <div class="text-center mb-4 border-bottom pb-3">
            <h3 class="fw-bold mb-1">BERITA ACARA SERAH TERIMA (BAST)</h3>
            <h5 class="text-uppercase text-secondary mb-2"><?= htmlspecialchars($bast['tipe_bast']) ?></h5>
            <h6 class="mb-0">Nomor: <?= htmlspecialchars($bast['no_bast']) ?></h6>
        </div>

        <div class="row mb-4">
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
                        <th class="text-center" width="5%">No</th>
                        <th width="20%">Kode Aset</th>
                        <th width="35%">Nama Aset</th>
                        <th width="20%">Lokasi</th>
                        <th width="20%">Kondisi</th>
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

        <div class="mt-5 pt-3 row text-center">
            <?php if($is_peminjaman && $bast_ref): ?>
                <div class="col-6">
                    <p>Pihak Penerima,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_peminjam'] ?? '-') ?></p>
                </div>
                <div class="col-6">
                    <p>Pihak Penyerah,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_pemberi'] ?? '-') ?></p>
                </div>
            <?php elseif($is_penghapusan && $bast_ref): ?>
                <div class="col-6">
                    <p>Eksekutor Penghapusan,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_eksekutor'] ?? '-') ?></p>
                </div>
                <div class="col-6">
                    <p>Pihak Penyetuju,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast_ref['nama_penyetuju'] ?? '-') ?></p>
                </div>
            <?php elseif($is_penyerahan): ?>
                <div class="col-6">
                    <p>Pihak Penerima,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast['nama_terima'] ?? '-') ?></p>
                </div>
                <div class="col-6">
                    <p>Pihak Penyerah,</p><br><br>
                    <div class="signature-space"></div>
                    <p class="fw-bold text-decoration-underline mb-0"><?= htmlspecialchars($bast['nama_serah'] ?? '-') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
