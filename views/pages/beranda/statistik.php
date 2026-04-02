<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card-premium h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-primary text-primary">
                    <i data-lucide="box"></i>
                </div>
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Total Aset Fisik</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-800 mb-0"><?= number_format($total_aset ?? 0, 0, ',', '.') ?></h3>
                    <span class="text-muted small">Unit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-warning text-warning">
                    <i data-lucide="arrow-left-right"></i>
                </div>
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Peminjaman Aktif</p>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-800 mb-0"><?= number_format($aset_dipinjam ?? 0, 0, ',', '.') ?></h3>
                    <span class="text-muted small">Dipinjam</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="stat-icon-wrapper bg-soft-success text-success">
                    <i data-lucide="banknote"></i>
                </div>
            </div>
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase ls-wide">Valuasi Kapitalisasi</p>
                <h3 class="fw-800 mb-0" style="font-size: 1.45rem;">Rp <?= number_format($total_nilai ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card-premium border-0 position-relative overflow-hidden h-100" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <div class="position-absolute top-0 end-0 bg-white opacity-10 rounded-circle" style="width: 100px; height: 100px; transform: translate(30%, -30%);"></div>
            
            <div class="d-flex align-items-center justify-content-between mb-4 position-relative">
                <div class="stat-icon-wrapper bg-white bg-opacity-25 text-white border-0">
                    <i data-lucide="wrench"></i>
                </div>
                <span class="badge bg-white bg-opacity-25 text-white border-0">TOTAL COST</span>
            </div>
            <div class="position-relative">
                <p class="text-white text-opacity-75 small fw-bold mb-1 text-uppercase ls-wide">Akumulasi Biaya Perbaikan</p>
                <h3 class="fw-800 mb-0 text-white" style="font-size: 1.45rem;">Rp <?= number_format($total_repair_cost ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>