<div class="row g-4 mb-4">
    <!-- Tabel Kiri: BAST Terakhir -->
    <div class="col-lg-7">
        <div class="card-premium p-0 overflow-hidden h-100">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="fw-bold mb-0">Dokumen BAST Terakhir</h6>
                <a href="?pg=bast&fl=list" class="btn btn-light btn-sm border fw-semibold">Lihat BAST</a>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover mb-0 align-middle">
                    <thead class="bg-light bg-opacity-50 border-bottom">
                        <tr>
                            <th class="ps-4 text-secondary small fw-bold">Nomor BAST</th>
                            <th class="text-secondary small fw-bold">Tipe</th>
                            <th class="text-secondary small fw-bold text-center">Status</th>
                            <th class="text-secondary small fw-bold text-end pe-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($bast_latest)): ?>
                        <tr><td colspan="4" class="text-center text-muted small py-4">Belum ada dokumen BAST.</td></tr>
                        <?php else: ?>
                            <?php foreach ($bast_latest as $bl): ?>
                            <tr>
                                <td class="ps-4 text-dark fw-semibold small">
                                    <i data-lucide="file-text" size="14" class="text-muted me-2"></i><?= htmlspecialchars($bl['no_bast']) ?>
                                </td>
                                <td>
                                    <?php 
                                    $badge_color = match($bl['tipe_bast']) {
                                        'Peminjaman' => 'info',
                                        'Penghapusan' => 'danger',
                                        'Penyerahan' => 'primary',
                                        default => 'secondary'
                                    };
                                    ?>
                                    <span class="badge bg-soft-<?= $badge_color ?> text-<?= $badge_color ?> border-0">
                                        <?= $bl['tipe_bast'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php 
                                    $status_color = match($bl['status_bast']) {
                                        'Menunggu' => 'warning',
                                        'Disetujui' => 'success',
                                        'Ditolak' => 'danger',
                                        default => 'secondary'
                                    };
                                    ?>
                                    <span class="badge bg-soft-<?= $status_color ?> text-<?= $status_color ?> border-0">
                                        <?= $bl['status_bast'] ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4 text-muted" style="font-size: 0.75rem;">
                                    <?= date('d M Y', strtotime($bl['tgl_dibuat'])) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Kanan: Perbaikan Berjalan -->
    <div class="col-lg-5">
        <div class="card-premium p-0 overflow-hidden h-100">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="fw-bold mb-0">Prioritas Perbaikan (WIP)</h6>
                <a href="?pg=perbaikan&fl=list" class="btn btn-light btn-sm border fw-semibold">Kelola</a>
            </div>
            <div class="p-0">
                <?php if (empty($maintenance_berjalan)): ?>
                <div class="text-center text-muted small py-4">Tidak ada aset dalam perbaikan saat ini.</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                    <?php foreach ($maintenance_berjalan as $m): ?>
                        <li class="list-group-item px-4 py-3 border-bottom-0 border-top bg-transparent hover-bg">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-soft-warning text-warning p-2 rounded-circle">
                                    <i data-lucide="wrench" size="16"></i>
                                </div>
                                <div class="flex-grow-1 min-vw-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-semibold text-truncate text-dark" style="font-size: 0.85rem;" title="<?= htmlspecialchars($m['nama_aset']) ?>">
                                            <?= htmlspecialchars($m['nama_aset']) ?>
                                        </h6>
                                        <span class="badge bg-light text-dark border ms-2">
                                            <?= date('d M', strtotime($m['tgl_mulai'])) ?>
                                        </span>
                                    </div>
                                    <p class="mb-0 text-muted text-truncate" style="font-size: 0.75rem;" title="<?= htmlspecialchars($m['keterangan_kerusakan'] ?? 'Tanpa deskripsi') ?>">
                                        <strong><?= htmlspecialchars($m['kode_aset']) ?></strong> &middot; 
                                        <?= htmlspecialchars($m['keterangan_kerusakan'] ?? 'Tanpa deskripsi') ?>
                                    </p>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.hover-bg:hover {
    background-color: var(--bs-light) !important;
}
.min-vw-0 {
    min-width: 0;
}
</style>