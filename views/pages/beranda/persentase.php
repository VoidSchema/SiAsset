<div class="row g-4 mb-5">
    <div class="col-lg-7">
        <div class="card-premium p-0 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                <h6 class="fw-bold mb-0">Breakdown Kondisi Aset</h6>
                <button class="btn btn-sm btn-light border"><i data-lucide="more-horizontal" size="16"></i></button>
            </div>
            <div class="p-4">
                <?php 
                $kondisi_list = [
                    ['label' => 'Sangat Baik', 'count' => $kondisi_dist['Sangat Baik'] ?? 0, 'color' => 'bg-success', 'text' => 'text-success', 'icon' => 'check-circle'],
                    ['label' => 'Baik', 'count' => $kondisi_dist['Baik'] ?? 0, 'color' => 'bg-primary', 'text' => 'text-primary', 'icon' => 'check'],
                    ['label' => 'Rusak Ringan', 'count' => $kondisi_dist['Rusak Ringan'] ?? 0, 'color' => 'bg-warning', 'text' => 'text-warning', 'icon' => 'alert-triangle'],
                    ['label' => 'Rusak Berat', 'count' => $kondisi_dist['Rusak Berat'] ?? 0, 'color' => 'bg-danger', 'text' => 'text-danger', 'icon' => 'x-octagon']
                ];
                
                foreach ($kondisi_list as $k): 
                    $pct = $total_aset > 0 ? round(($k['count'] / $total_aset) * 100) : 0;
                ?>
                <div class="d-flex align-items-center mb-4">
                    <div class="p-3 bg-light rounded-3 me-3 <?= $k['text'] ?>"><i data-lucide="<?= $k['icon'] ?>" size="24"></i></div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small"><?= $k['label'] ?> (<?= $k['count'] ?>)</span>
                            <span class="fw-bold small"><?= $pct ?>%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar <?= $k['color'] ?>" style="width: <?= $pct ?>%;"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-premium p-0 overflow-hidden h-100">
            <div class="p-4 border-bottom bg-white">
                <h6 class="fw-bold mb-0">Aktivitas Terkini</h6>
            </div>
            <div class="p-4">
                <?php if (empty($recent_events)): ?>
                <div class="text-center text-muted small py-4">Belum ada aktivitas.</div>
                <?php else: ?>
                    <?php foreach ($recent_events as $ev): 
                        $icon = $ev['tipe'] === 'Peminjaman' ? 'arrow-left-right' : 'trash-2';
                        $color = $ev['tipe'] === 'Peminjaman' ? 'primary' : 'danger';
                    ?>
                    <div class="d-flex gap-3 mb-4">
                        <div class="mt-1"><div class="bg-<?= $color ?> bg-opacity-10 text-<?= $color ?> p-2 rounded-circle"><i data-lucide="<?= $icon ?>" size="18"></i></div></div>
                        <div>
                            <p class="mb-1 small fw-bold">Pengajuan <?= $ev['tipe'] ?></p>
                            <p class="text-muted small mb-0">Oleh <?= htmlspecialchars($ev['aktor'] ?? 'Sistem') ?> - Status: <?= $ev['status'] ?></p>
                            <small class="text-muted" style="font-size: 0.7rem;"><?= date('d M Y, H:i', strtotime($ev['tgl'])) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>