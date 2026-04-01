<div class="row g-4 mb-5">
    <div class="col-md-6 col-xl-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-primary text-primary">
                    <i data-lucide="box"></i>
                </div>
                <!-- Badge optional -->
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Total Aset</p>
                <h3 class="fw-800 mb-0"><?= number_format($total_aset, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-success text-success">
                    <i data-lucide="arrow-left-right"></i>
                </div>
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Aset Dipinjam</p>
                <h3 class="fw-800 mb-0"><?= number_format($aset_dipinjam, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-warning text-warning">
                    <i data-lucide="coins"></i>
                </div>
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Nilai Kapitalisasi</p>
                <h3 class="fw-800 mb-0">Rp <?= number_format($total_nilai, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium border-0 position-relative overflow-hidden" style="background: var(--accent);">
            <div class="position-absolute top-0 end-0 bg-white opacity-10 rounded-circle" style="width: 100px; height: 100px; transform: translate(30%, -30%);"></div>
            
            <div class="d-flex align-items-center justify-content-between mb-4 position-relative">
                <div class="stat-icon-wrapper bg-white bg-opacity-25 text-white">
                    <i data-lucide="heart-pulse"></i>
                </div>
                <span class="badge bg-white bg-opacity-25 text-white">HEALTH</span>
            </div>
            <div class="position-relative">
                <p class="text-white text-opacity-75 small fw-bold mb-1 text-uppercase ls-wide">Kesehatan Aset</p>
                <h3 class="fw-800 mb-0 text-white"><?= $persentase_sehat ?>%</h3>
            </div>
        </div>
    </div>
</div>