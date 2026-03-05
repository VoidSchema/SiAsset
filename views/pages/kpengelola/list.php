<div class="container mt-5 pb-5">

    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">Manajemen Hak Akses</h3>
            <p class="text-muted small">Kelola hierarki dan otoritas tim pengelola aset Anda.</p>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                            <i class="bi bi-person-plus-fill text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Promosi Role</h5>
                    </div>
                    <p class="text-muted small mb-0">Ubah level akses pegawai secara instan.</p>
                </div>

                <div class="card-body p-4">
                    <form method="post" class="needs-validation">
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">PEGAWAI TARGET</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-person small"></i></span>
                                <select name="pegawai_id" class="form-select bg-light border-0 rounded-end-3 py-2" required>
                                    <option value="">Cari username...</option>
                                    <?php foreach ($staffList as $s): ?>
                                        <option value="<?= $s['id_pegawai'] ?>">
                                            @<?= htmlspecialchars($s['username']) ?> — <?= htmlspecialchars($s['nama_role']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">LEVEL AKSES BARU</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-shield-check small"></i></span>
                                <select name="id_role" class="form-select bg-light border-0 rounded-end-3 py-2" required>
                                    <option value="">Pilih Otoritas...</option>
                                    <?php foreach ($allRoles as $r): ?>
                                        <?php if($r['id_role'] != 1): ?>
                                            <option value="<?= $r['id_role'] ?>">
                                                <?= htmlspecialchars(strtoupper($r['nama_role'])) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <button type="submit" name="assign" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm transition-all btn-hover-up">
                            <i class="bi bi-rocket-takeoff-fill me-2"></i> Update Akses
                        </button>

                    </form>
                </div>
            </div>
        </div>


        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                
                <div class="p-4 bg-white">
                    <div class="row align-items-center g-3">
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-people-fill text-primary me-2"></i>
                                Tim Pengelola
                            </h5>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="input-group input-group-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="searchUsername" class="form-control border-0 py-2" placeholder="Cari nama atau username...">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover border-top">
                        <thead class="bg-light">
                            <tr style="font-size: 0.75rem; letter-spacing: 1px;">
                                <th class="ps-4 py-3 text-secondary">IDENTITAS</th>
                                <th class="py-3 text-secondary">USERNAME</th>
                                <th class="py-3 text-secondary text-center">STATUS ROLE</th>
                                <th class="text-end pe-4 py-3 text-secondary">MANAJEMEN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pengelolaList) == 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3">
                                        <p class="text-muted small">Belum ada tim khusus yang ditunjuk.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($pengelolaList as $p): ?>
                                <tr class="pengelola-row transition-all">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-circle">
                                                <?= strtoupper(substr($p['nama_lengkap'], 0, 1)) ?>
                                            </div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small">
                                            @<?= htmlspecialchars($p['username']) ?>
                                        </code>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $color = 'primary';
                                            if (stripos($p['nama_role'], 'admin') !== false) $color = 'danger';
                                            elseif (stripos($p['nama_role'], 'pengelola') !== false) $color = 'success';
                                            elseif (stripos($p['nama_role'], 'teknisi') !== false) $color = 'info';
                                        ?>
                                        <span class="badge-custom bg-<?= $color ?>">
                                            <?= htmlspecialchars($p['nama_role']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="?pg=pengelola&hapus=<?= $p['id_pegawai'] ?>"
                                           class="btn-revoke"
                                           onclick="return confirm('Cabut akses khusus dan jadikan Staff biasa?')"
                                           data-bs-toggle="tooltip" title="Cabut Akses">
                                            <i class="bi bi-person-x-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-light border-0 p-3 px-4 d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan <b><?= count($pengelolaList) ?></b> personil inti</small>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-white border shadow-sm"><i class="bi bi-chevron-left small"></i></button>
                        <button class="btn btn-sm btn-white border shadow-sm"><i class="bi bi-chevron-right small"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Aesthetic Custom CSS */
    :root {
        --primary-soft: #f0f7ff;
    }

    .transition-all { transition: all 0.3s ease; }
    
    .btn-hover-up:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    /* Avatar Circle */
    .avatar-circle {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #6366f1, #a855f7);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.85rem;
    }

    /* Modern Badge */
    .badge-custom {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        background-color: rgba(var(--bs-primary-rgb), 0.1);
        color: var(--bs-primary);
        border: 1px solid rgba(0,0,0,0.05);
    }
    .bg-danger { background-color: #fff5f5 !important; color: #e53e3e !important; }
    .bg-success { background-color: #f0fff4 !important; color: #38a169 !important; }
    .bg-info { background-color: #ebf8ff !important; color: #3182ce !important; }

    /* Revoke Button */
    .btn-revoke {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff;
        color: #ed8936;
        border: 1px solid #feebc8;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-revoke:hover {
        background: #fff5f5;
        color: #e53e3e;
        border-color: #feb2b2;
        transform: scale(1.1);
    }

    .pengelola-row:hover {
        background-color: var(--primary-soft) !important;
    }

    .form-select, .form-control {
        font-size: 0.9rem;
    }
</style>

<script>
    // Search dengan feedback visual sederhana
    document.getElementById("searchUsername").addEventListener("keyup", function () {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll(".pengelola-row");

        rows.forEach(function (row) {
            let text = row.innerText.toLowerCase();
            if (text.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
</script>