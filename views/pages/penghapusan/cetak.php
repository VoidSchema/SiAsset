<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Dokumen Penghapusan HPS-<?= str_pad($hapus['id_hapus'], 4, '0', STR_PAD_LEFT) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fff; color: #000; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .info-table td:first-child { font-weight: bold; width: 150px; }
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .item-table th, .item-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .item-table th { background-color: #f0f0f0; }
        .signature-table { width: 100%; margin-top: 50px; text-align: center; }
        .signature-space { height: 100px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="text-end mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Dokumen</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
        </div>

        <div class="header">
            <h3>DOKUMEN PENGHAPUSAN ASET</h3>
            <p class="mb-0">Nomor Registrasi: HPS-<?= str_pad($hapus['id_hapus'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>

        <table class="info-table">
            <tr>
                <td>Tanggal Request</td>
                <td>: <?= date('d F Y', strtotime($hapus['tgl_penghapusan'])) ?></td>
                <td>Status Penghapusan</td>
                <td>: <?= htmlspecialchars($hapus['status_penghapusan']) ?></td>
            </tr>
            <tr>
                <td>Eksekutor Aset</td>
                <td>: <?= htmlspecialchars($hapus['nama_eksekutor'] ?? '-') ?></td>
                <td>Disahkan Oleh</td>
                <td>: <?= htmlspecialchars($hapus['nama_penyetuju'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Alasan Umum</td>
                <td colspan="3">: <?= htmlspecialchars($hapus['alasan_umum'] ?? '-') ?></td>
            </tr>
        </table>

        <h5 class="mb-3">Daftar Aset:</h5>
        <table class="item-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Kode Aset</th>
                    <th width="30%">Nama Aset</th>
                    <th width="25%">Kondisi Akhir</th>
                    <th width="20%">Catatan Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($hapus_items as $item): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($item['kode_aset']) ?></td>
                    <td><?= htmlspecialchars($item['nama_aset']) ?></td>
                    <td><?= htmlspecialchars($item['kondisi_akhir']) ?></td>
                    <td><?= htmlspecialchars($item['catatan_detail'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <table class="signature-table">
            <tr>
                <td width="50%">
                    <p>Mengetahui / Menyetujui,</p>
                    <div class="signature-space"></div>
                    <p><strong><?= htmlspecialchars($hapus['nama_penyetuju'] ?? '(......................)') ?></strong></p>
                </td>
                <td width="50%">
                    <p>Eksekutor Penghapusan,</p>
                    <div class="signature-space"></div>
                    <p><strong><?= htmlspecialchars($hapus['nama_eksekutor'] ?? '(......................)') ?></strong></p>
                </td>
            </tr>
        </table>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
