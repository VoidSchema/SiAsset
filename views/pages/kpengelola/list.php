<?php
require_once 'views/components/card.php';
require_once 'views/components/table.php';
require_once 'views/components/search.php';
require_once 'views/components/modal.php';
?>

<div class="container mt-4 pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">Manajemen Hak Akses</h3>
            <p class="text-muted small">Kelola hierarki dan otoritas tim pengelola aset Anda secara terpusat.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Promosi Role</h5>
                    </div>
                    <p class="text-muted small">Ubah level akses pegawai menjadi pengelola.</p>
                </div>

                <div class="card-body p-4">
                    <form method="post" action="" class="needs-validation">
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">CARI PEGAWAI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-person"></i></span>
                                <select name="pegawai_id" class="form-select border-0 shadow-none" required>
                                    <option value="" disabled selected>Pilih username...</option>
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
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-shield-lock"></i></span>
                                <select name="id_role" class="form-select border-0 shadow-none" required>
                                    <option value="" disabled selected>Pilih otoritas...</option>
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

                        <button type="submit" name="assign" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm btn-hover-up">
                            <i class="bi bi-rocket-takeoff-fill me-2"></i>Update Akses
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="p-4 bg-white border-bottom">
                    <div class="row align-items-center g-3">
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-people-fill text-primary me-2"></i>Tim Pengelola
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-sm rounded-3 border">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchPengelola" class="form-control border-0 shadow-none py-2" placeholder="Cari nama atau username...">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover" id="pengelolaTable">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-secondary" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3">Identitas</th>
                                <th class="py-3 text-center">Status Role</th>
                                <th class="text-end pe-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pengelolaList)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <i class="bi bi-shield-slash fs-1 text-light"></i>
                                        <p class="text-muted mt-2">Belum ada tim pengelola yang ditunjuk.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pengelolaList as $p): 
                                    $words = explode(" ", $p['nama_lengkap']);
                                    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ""));
                                    
                                    $roleClass = 'bg-primary';
                                    if (stripos($p['nama_role'], 'admin') !== false) $roleClass = 'bg-danger';
                                    elseif (stripos($p['nama_role'], 'pengelola') !== false) $roleClass = 'bg-success';
                                ?>
                                <tr class="pengelola-row">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                           <div class="<?= $badgeClass ?> bg-opacity-10 <?= str_contains($badgeClass, 'text-dark') ? '' : 'text-primary' ?> rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                                                style="width:32px; height:32px; font-size: 0.7rem; min-width: 32px;">
                                                <?= $initials ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark mb-0"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                                                <small class="text-primary font-monospace">@<?= htmlspecialchars($p['username']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-role <?= $roleClass ?>">
                                            <?= htmlspecialchars($p['nama_role']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button class="btn-action btn-action-edit me-2" 
                                                    onclick="openEditRole(<?= $p['id_pegawai'] ?>, <?= $p['id_role'] ?>, '<?= addslashes($p['nama_lengkap']) ?>')"
                                                    title="Ubah Akses">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn-action btn-action-delete" 
                                                    onclick="setDeleteTarget(<?= $p['id_pegawai'] ?>, '<?= addslashes($p['nama_lengkap']) ?>')"
                                                    title="Cabut Akses">
                                                <i class="bi bi-person-x-fill"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="bi bi-exclamation-octagon-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Cabut Akses?</h5>
                    <p class="text-muted small" id="modalHapusRoleMessage"></p>
                    <input type="hidden" name="pegawai_id" id="modalHapusRolePegawaiId">
                    <input type="hidden" name="revoke_access" value="1">
                </div>
                <div class="modal-footer border-0 p-3 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Ya, Cabut</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Update Otoritas</h6>
                    <p class="text-muted small" id="editRoleMessage"></p>
                </div>
                
                <form method="POST" id="editRoleForm">
                    <input type="hidden" name="edit_role" value="1">
                    <input type="hidden" name="pegawai_id" id="editRolePegawaiId">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">PILIH ROLE BARU</label>
                        <select name="id_role" id="editRoleSelect" class="form-select bg-light border-0 py-2" required>
                            <?php foreach ($allRoles as $r): ?>
                                <?php if($r['id_role'] != 1): ?>
                                    <option value="<?= $r['id_role'] ?>"><?= strtoupper($r['nama_role']) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-3">Simpan Perubahan</button>
                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --bs-primary: #4361ee;
    }

    .icon-box {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.25rem;
    }

    .avatar-circle {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, var(--bs-primary), #3f37c9);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .badge-role {
        font-size: 0.65rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
    }

    /* Modifikasi warna badge agar lebih soft (Glassmorphism style) */
    .badge-role.bg-danger { background-color: #fff5f5 !important; color: #e53e3e !important; border: 1px solid #feb2b2; }
    .badge-role.bg-success { background-color: #f0fff4 !important; color: #38a169 !important; border: 1px solid #9ae6b4; }
    .badge-role.bg-primary { background-color: #f0f7ff !important; color: #4361ee !important; border: 1px solid #bfdbfe; }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-action-edit { background: #eef2ff; color: #4361ee; }
    .btn-action-edit:hover { background: #4361ee; color: white; }
    .btn-action-delete { background: #fff5f5; color: #e53e3e; }
    .btn-action-delete:hover { background: #e53e3e; color: white; }

    .pengelola-row { transition: background 0.2s; }
    .pengelola-row:hover { background-color: #f8faff !important; }
    
    .btn-hover-up:hover { transform: translateY(-2px); transition: 0.2s; }
</style>

<script>
function openEditRole(id, currentRoleId, nama) {
    document.getElementById('editRolePegawaiId').value = id;
    document.getElementById('editRoleMessage').innerHTML = 'Update akses untuk <b>' + nama + '</b>';
    document.getElementById('editRoleSelect').value = currentRoleId;
    new bootstrap.Modal(document.getElementById('modalEditRole')).show();
}

function setDeleteTarget(id, nama) {
    document.getElementById('modalHapusRolePegawaiId').value = id;
    document.getElementById('modalHapusRoleMessage').innerHTML = 'Akses <b>' + nama + '</b> akan dicabut. Pegawai tetap terdaftar namun kehilangan akses manajemen.';
    new bootstrap.Modal(document.getElementById('modalHapusRole')).show();
}

document.getElementById('searchPengelola').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.pengelola-row');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>