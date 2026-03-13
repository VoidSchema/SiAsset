<?php
require_once 'views/components/modal.php';
?>

<div class="container mt-4 pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">Manajemen Lokasi Aset</h3>
            <p class="text-muted small">Kelola data lokasi penyimpanan aset secara terpusat.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT: FORM TAMBAH LOKASI -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box-lokasi bg-success bg-opacity-10 text-success">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Tambah Lokasi</h5>
                    </div>
                    <p class="text-muted small">Masukkan data lokasi baru untuk penyimpanan aset.</p>
                </div>

                <div class="card-body p-4">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger py-2 px-3 rounded-3 small">
                            <?php foreach ($errors as $e): ?>
                                <div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($e) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">KODE LOKASI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-hash"></i></span>
                                <input type="text" name="kode_lokasi" class="form-control border-0 shadow-none" placeholder="Contoh: LOK001" required value="<?= htmlspecialchars($_POST['kode_lokasi'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">NAMA LOKASI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-building"></i></span>
                                <input type="text" name="nama_lokasi" class="form-control border-0 shadow-none" placeholder="Nama lokasi..." required value="<?= htmlspecialchars($_POST['nama_lokasi'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">DESKRIPSI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="deskripsi" class="form-control border-0 shadow-none" placeholder="Opsional..." value="<?= htmlspecialchars($_POST['deskripsi'] ?? '') ?>">
                            </div>
                        </div>

                        <button type="submit" name="tambah_lokasi" class="btn btn-success w-100 rounded-3 py-2 fw-bold shadow-sm btn-hover-up-lokasi">
                            <i class="bi bi-plus-circle-fill me-2"></i>Simpan Lokasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-8">

            <!-- FORM EDIT LOKASI ASET (hidden by default) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4" id="editLokasiAsetCard" style="display: none;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box-lokasi bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Edit Lokasi Aset</h5>
                                <p class="text-muted small mb-0">Pindahkan aset ke lokasi yang berbeda.</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" onclick="closeEditLokasiAset()"></button>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="edit_lokasi_aset" value="1">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small text-secondary">PILIH ASET</label>
                                <div class="input-group border rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-box-seam"></i></span>
                                    <select name="id_aset" id="editLokasiAsetSelect" class="form-select border-0 shadow-none" required>
                                        <option value="" disabled selected>Pilih aset...</option>
                                        <?php foreach ($asetList as $a): ?>
                                            <option value="<?= $a['id_aset'] ?>">
                                                <?= htmlspecialchars($a['kode_aset']) ?> — <?= htmlspecialchars($a['nama_aset']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small text-secondary">LOKASI BARU</label>
                                <div class="input-group border rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt"></i></span>
                                    <select name="id_lokasi" id="editLokasiAsetLokasi" class="form-select border-0 shadow-none" required>
                                        <option value="" disabled selected>Pilih lokasi...</option>
                                        <?php foreach ($lokasi as $l): ?>
                                            <option value="<?= $l['id_lokasi'] ?>"><?= htmlspecialchars($l['nama_lokasi']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-warning w-100 rounded-3 py-2 fw-bold shadow-sm text-white">
                                    <i class="bi bi-check-lg"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABLE DAFTAR LOKASI -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="p-4 bg-white border-bottom">
                    <div class="row align-items-center g-3">
                        <div class="col-md-4">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-pin-map-fill text-success me-2"></i>Daftar Lokasi
                            </h5>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm rounded-3 border">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchLokasi" class="form-control border-0 shadow-none py-2" placeholder="Cari lokasi...">
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-warning btn-sm rounded-3 px-3 fw-bold" onclick="toggleEditLokasiAset()">
                                <i class="bi bi-arrow-left-right me-1"></i>Edit Lokasi Aset
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover" id="lokasiTable">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-secondary" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3">Lokasi</th>
                                <th class="py-3 text-center">Kode</th>
                                <th class="py-3">Deskripsi</th>
                                <th class="text-end pe-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lokasi)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-geo-alt fs-1 text-light"></i>
                                        <p class="text-muted mt-2">Belum ada lokasi terdaftar.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lokasi as $l): ?>
                                <tr class="lokasi-row">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="icon-sm-lokasi bg-success bg-opacity-10 text-success">
                                                <i class="bi bi-geo-alt-fill"></i>
                                            </div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($l['nama_lokasi']) ?></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-lokasi"><?= htmlspecialchars($l['kode_lokasi']) ?></span>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($l['deskripsi'] ?? '-') ?></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button class="btn-action-lokasi btn-action-edit-lokasi me-2"
                                                    onclick="openEditLokasi(<?= $l['id_lokasi'] ?>, '<?= addslashes($l['kode_lokasi']) ?>', '<?= addslashes($l['nama_lokasi']) ?>', '<?= addslashes($l['deskripsi'] ?? '') ?>')"
                                                    title="Edit Lokasi">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn-action-lokasi btn-action-delete-lokasi"
                                                    onclick="setDeleteLokasi(<?= $l['id_lokasi'] ?>, '<?= addslashes($l['nama_lokasi']) ?>')"
                                                    title="Hapus Lokasi">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
                    <span class="text-muted small ms-2">Menampilkan <?= count($lokasi) ?> lokasi</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT LOKASI -->
<div class="modal fade" id="modalEditLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="icon-box-lokasi bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Edit Lokasi</h6>
                    <p class="text-muted small" id="editLokasiMessage"></p>
                </div>

                <form method="POST" id="editLokasiForm">
                    <input type="hidden" name="edit_lokasi" value="1">
                    <input type="hidden" name="id_lokasi" id="editLokasiId">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">KODE LOKASI</label>
                        <input type="text" name="kode_lokasi" id="editLokasiKode" class="form-control bg-light border-0 py-2 rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">NAMA LOKASI</label>
                        <input type="text" name="nama_lokasi" id="editLokasiNama" class="form-control bg-light border-0 py-2 rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">DESKRIPSI</label>
                        <input type="text" name="deskripsi" id="editLokasiDeskripsi" class="form-control bg-light border-0 py-2 rounded-3">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success rounded-3">Simpan Perubahan</button>
                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HAPUS LOKASI -->
<div class="modal fade" id="modalHapusLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="bi bi-exclamation-octagon-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Hapus Lokasi?</h5>
                    <p class="text-muted small" id="modalHapusLokasiMessage"></p>
                    <input type="hidden" name="id_lokasi" id="modalHapusLokasiId">
                    <input type="hidden" name="hapus_lokasi" value="1">
                </div>
                <div class="modal-footer border-0 p-3 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .icon-box-lokasi {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.25rem;
    }

    .icon-sm-lokasi {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.8rem;
    }

    .badge-lokasi {
        font-size: 0.65rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        background-color: #f0fff4 !important;
        color: #38a169 !important;
        border: 1px solid #9ae6b4;
    }

    .btn-action-lokasi {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-action-edit-lokasi { background: #f0fff4; color: #38a169; }
    .btn-action-edit-lokasi:hover { background: #38a169; color: white; }
    .btn-action-delete-lokasi { background: #fff5f5; color: #e53e3e; }
    .btn-action-delete-lokasi:hover { background: #e53e3e; color: white; }

    .lokasi-row { transition: background 0.2s; }
    .lokasi-row:hover { background-color: #f0fff4 !important; }

    .btn-hover-up-lokasi:hover { transform: translateY(-2px); transition: 0.2s; }

    #editLokasiAsetCard {
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
function openEditLokasi(id, kode, nama, deskripsi) {
    document.getElementById('editLokasiId').value = id;
    document.getElementById('editLokasiKode').value = kode;
    document.getElementById('editLokasiNama').value = nama;
    document.getElementById('editLokasiDeskripsi').value = deskripsi;
    document.getElementById('editLokasiMessage').innerHTML = 'Ubah data lokasi <b>' + nama + '</b>';
    new bootstrap.Modal(document.getElementById('modalEditLokasi')).show();
}

function setDeleteLokasi(id, nama) {
    document.getElementById('modalHapusLokasiId').value = id;
    document.getElementById('modalHapusLokasiMessage').innerHTML = 'Lokasi <b>' + nama + '</b> akan dihapus secara permanen.';
    new bootstrap.Modal(document.getElementById('modalHapusLokasi')).show();
}

function toggleEditLokasiAset() {
    const card = document.getElementById('editLokasiAsetCard');
    if (card.style.display === 'none') {
        card.style.display = 'block';
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        card.style.display = 'none';
    }
}

function closeEditLokasiAset() {
    document.getElementById('editLokasiAsetCard').style.display = 'none';
}

document.getElementById('searchLokasi').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.lokasi-row');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
