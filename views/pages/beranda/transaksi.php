<div class="card-premium p-0 overflow-hidden shadow-sm">
    <div class="p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white">
        <h6 class="fw-bold mb-0">Dokumen BAST Terakhir</h6>
        <div class="d-flex gap-2">
            <a href="?pg=bast&fl=list" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm d-flex align-items-center gap-2">
                <i data-lucide="eye" size="14"></i> Lihat Semua
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No BAST</th>
                    <th>Tipe Transaksi</th>
                    <th>Petugas / Pembuat</th>
                    <th>Status BAST</th>
                    <th class="text-end pe-4">Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bast_latest)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted small py-4">Belum ada dokumen BAST.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($bast_latest as $bl): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold small text-dark"><?= htmlspecialchars($bl['no_bast']) ?></span>
                        </td>
                        <td>
                            <?php 
                            $badge_color = match($bl['tipe_bast']) {
                                'Peminjaman' => 'bg-info',
                                'Penghapusan' => 'bg-danger',
                                'Penyerahan' => 'bg-primary',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge-soft <?= str_replace('bg-', 'bg-soft-', $badge_color) ?>"><?= $bl['tipe_bast'] ?></span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted fw-bold" style="width:32px; height:32px; font-size: 0.7rem;">
                                    <?php
                                    $words = explode(' ', $bl['nama_petugas'] ?? 'SYS');
                                    echo strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                    ?>
                                </div>
                                <div class="small fw-semibold"><?= htmlspecialchars($bl['nama_petugas'] ?? 'Sistem Otomatis') ?></div>
                            </div>
                        </td>
                        <td>
                            <?php 
                            $status_color = match($bl['status_bast']) {
                                'Menunggu' => 'bg-soft-warning',
                                'Disetujui' => 'bg-soft-success',
                                'Ditolak' => 'bg-soft-danger',
                                default => 'bg-soft-secondary'
                            };
                            ?>
                            <span class="badge-soft <?= $status_color ?>"><?= $bl['status_bast'] ?></span>
                        </td>
                        <td class="text-end pe-4">
                            <span class="text-muted small"><?= date('d M Y, H:i', strtotime($bl['tgl_dibuat'])) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>