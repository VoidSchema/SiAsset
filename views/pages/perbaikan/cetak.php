<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Bukti Perbaikan PBK-<?= str_pad($perbaikan['id_maintenance'], 4, '0', STR_PAD_LEFT) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; background-color: #fff; color: #000; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 8px; vertical-align: top; border-bottom: 1px dotted #ccc; }
        .info-table td:first-child { font-weight: bold; width: 250px; }
        .signature-table { width: 100%; margin-top: 50px; text-align: center; }
        .signature-space { height: 100px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="container my-4" style="max-width: 800px;">
        <div class="text-end mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Dokumen</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
        </div>

        <div class="header">
            <h3>BUKTI PERBAIKAN ASET</h3>
            <p class="mb-0">Nomor: PBK-<?= str_pad($perbaikan['id_maintenance'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>

        <table class="info-table">
            <tr>
                <td>Keterangan Aset</td>
                <td>: <?= htmlspecialchars($perbaikan['nama_aset'] . ' (' . $perbaikan['kode_aset'] . ')') ?></td>
            </tr>
            <tr>
                <td>Tanggal Laporan / Mulai</td>
                <td>: <?= date('d F Y', strtotime($perbaikan['tgl_mulai'])) ?></td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>: <?= $perbaikan['tgl_selesai'] ? date('d F Y', strtotime($perbaikan['tgl_selesai'])) : '-' ?></td>
            </tr>
            <tr>
                <td>Teknisi Bertugas</td>
                <td>: <?= htmlspecialchars($perbaikan['nama_teknisi'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Keterangan Kerusakan</td>
                <td>: <?= nl2br(htmlspecialchars($perbaikan['keterangan_kerusakan'] ?? '-')) ?></td>
            </tr>
            <tr>
                <td>Status Akhir Perbaikan</td>
                <td>: <strong><?= htmlspecialchars($perbaikan['status_maintenance']) ?></strong></td>
            </tr>
            <tr>
                <td>Kondisi Aset</td>
                <td>: <?= htmlspecialchars($perbaikan['kondisi_aset'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Total Estimasi / Biaya</td>
                <td>: Rp <?= number_format($perbaikan['biaya'], 0, ',', '.') ?></td>
            </tr>
        </table>

        <table class="signature-table">
            <tr>
                <td width="30%"></td>
                <td width="40%"></td>
                <td width="30%">
                    <p>Teknisi Penanggung Jawab,</p>
                    <div class="signature-space"></div>
                    <p><strong><?= htmlspecialchars($perbaikan['nama_teknisi'] ?? '(......................)') ?></strong></p>
                </td>
            </tr>
        </table>
    </div>
    <script>
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
