<?php
require_once 'views/components/modal.php';
?>

<div class="container mt-4 pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">Manajemen Kategori Aset</h3>
            <p class="text-muted small">Kelola kategori dan klasifikasi aset secara terpusat.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT: FORM TAMBAH KATEGORI -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="icon-box-kategori bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-tags-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Tambah Kategori</h5>
                    </div>
                    <p class="text-muted small">Masukkan data kategori baru untuk klasifikasi aset.</p>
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
                            <label class="form-label fw-semibold small text-secondary">KODE KATEGORI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-hash"></i></span>
                                <input type="text" name="kode_kategori" class="form-control border-0 shadow-none" placeholder="Contoh: KAT001" required value="<?= htmlspecialchars($_POST['kode_kategori'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">NAMA KATEGORI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-tag"></i></span>
                                <input type="text" name="nama_kategori" class="form-control border-0 shadow-none" placeholder="Nama kategori..." required value="<?= htmlspecialchars($_POST['nama_kategori'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">DESKRIPSI</label>
                            <div class="input-group border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="deskripsi" class="form-control border-0 shadow-none" placeholder="Opsional..." value="<?= htmlspecialchars($_POST['deskripsi'] ?? '') ?>">
                            </div>
                        </div>

                        <button type="submit" name="tambah_kategori" class="btn btn-primary w-100 rounded-3 py-2 fw-bold shadow-sm btn-hover-up-kategori">
                            <i class="bi bi-plus-circle-fill me-2"></i>Simpan Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="col-lg-8">

            <!-- FORM EDIT KATEGORI ASET (hidden by default) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4" id="editKategoriAsetCard" style="display: none;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-box-kategori bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Edit Kategori Aset</h5>
                                <p class="text-muted small mb-0">Ubah kategori/klasifikasi suatu aset.</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" onclick="closeEditKategoriAset()"></button>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="edit_kategori_aset" value="1">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small text-secondary">PILIH ASET</label>
                                <div class="input-group border rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-box-seam"></i></span>
                                    <select name="id_aset" id="editKategoriAsetSelect" class="form-select border-0 shadow-none" required>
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
                                <label class="form-label fw-semibold small text-secondary">KATEGORI BARU</label>
                                <div class="input-group border rounded-3 overflow-hidden">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-tag"></i></span>
                                    <select name="id_kategori" id="editKategoriAsetKategori" class="form-select border-0 shadow-none" required>
                                        <option value="" disabled selected>Pilih kategori...</option>
                                        <?php foreach ($kategori as $k): ?>
                                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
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

            <!-- TABLE DAFTAR KATEGORI -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="p-4 bg-white border-bottom">
                    <div class="row align-items-center g-3">
                        <div class="col-md-4">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-collection-fill text-primary me-2"></i>Daftar Kategori
                            </h5>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm rounded-3 border">
                                <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchKategori" class="form-control border-0 shadow-none py-2" placeholder="Cari kategori...">
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-warning btn-sm rounded-3 px-3 fw-bold" onclick="toggleEditKategoriAset()">
                                <i class="bi bi-arrow-left-right me-1"></i>Edit Kategori Aset
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover" id="kategoriTable">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-secondary" style="letter-spacing: 0.5px;">
                                <th class="ps-4 py-3">Kategori</th>
                                <th class="py-3 text-center">Kode</th>
                                <th class="py-3">Deskripsi</th>
                                <th class="text-end pe-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kategori)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-tags fs-1 text-light"></i>
                                        <p class="text-muted mt-2">Belum ada kategori terdaftar.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($kategori as $k): ?>
                                <tr class="kategori-row">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="icon-sm-kategori bg-primary bg-opacity-10 text-primary">
                                                <i class="bi bi-tag-fill"></i>
                                            </div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($k['nama_kategori']) ?></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-kategori"><?= htmlspecialchars($k['kode_kategori']) ?></span>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($k['deskripsi'] ?? '-') ?></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button class="btn-action-kategori btn-action-edit-kategori me-2"
                                                    onclick="openEditKategori(<?= $k['id_kategori'] ?>, '<?= addslashes($k['kode_kategori']) ?>', '<?= addslashes($k['nama_kategori']) ?>', '<?= addslashes($k['deskripsi'] ?? '') ?>')"
                                                    title="Edit Kategori">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn-action-kategori btn-action-delete-kategori"
                                                    onclick="setDeleteKategori(<?= $k['id_kategori'] ?>, '<?= addslashes($k['nama_kategori']) ?>')"
                                                    title="Hapus Kategori">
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
                    <span class="text-muted small ms-2">Menampilkan <?= count($kategori) ?> kategori</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="icon-box-kategori bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Edit Kategori</h6>
                    <p class="text-muted small" id="editKategoriMessage"></p>
                </div>

                <form method="POST" id="editKategoriForm">
                    <input type="hidden" name="edit_kategori" value="1">
                    <input type="hidden" name="id_kategori" id="editKategoriId">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">KODE KATEGORI</label>
                        <input type="text" name="kode_kategori" id="editKategoriKode" class="form-control bg-light border-0 py-2 rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">NAMA KATEGORI</label>
                        <input type="text" name="nama_kategori" id="editKategoriNama" class="form-control bg-light border-0 py-2 rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">DESKRIPSI</label>
                        <input type="text" name="deskripsi" id="editKategoriDeskripsi" class="form-control bg-light border-0 py-2 rounded-3">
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

<!-- MODAL HAPUS KATEGORI -->
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="bi bi-exclamation-octagon-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Hapus Kategori?</h5>
                    <p class="text-muted small" id="modalHapusKategoriMessage"></p>
                    <input type="hidden" name="id_kategori" id="modalHapusKategoriId">
                    <input type="hidden" name="hapus_kategori" value="1">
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
    .icon-box-kategori {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.25rem;
    }

    .icon-sm-kategori {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.8rem;
    }

    .badge-kategori {
        font-size: 0.65rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        background-color: #f0f7ff !important;
        color: #4361ee !important;
        border: 1px solid #bfdbfe;
    }

    .btn-action-kategori {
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

    .btn-action-edit-kategori { background: #eef2ff; color: #4361ee; }
    .btn-action-edit-kategori:hover { background: #4361ee; color: white; }
    .btn-action-delete-kategori { background: #fff5f5; color: #e53e3e; }
    .btn-action-delete-kategori:hover { background: #e53e3e; color: white; }

    .kategori-row { transition: background 0.2s; }
    .kategori-row:hover { background-color: #f8faff !important; }

    .btn-hover-up-kategori:hover { transform: translateY(-2px); transition: 0.2s; }

    #editKategoriAsetCard {
        animation: slideDownKat 0.3s ease;
    }

    @keyframes slideDownKat {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
function openEditKategori(id, kode, nama, deskripsi) {
    document.getElementById('editKategoriId').value = id;
    document.getElementById('editKategoriKode').value = kode;
    document.getElementById('editKategoriNama').value = nama;
    document.getElementById('editKategoriDeskripsi').value = deskripsi;
    document.getElementById('editKategoriMessage').innerHTML = 'Ubah data kategori <b>' + nama + '</b>';
    new bootstrap.Modal(document.getElementById('modalEditKategori')).show();
}

function setDeleteKategori(id, nama) {
    document.getElementById('modalHapusKategoriId').value = id;
    document.getElementById('modalHapusKategoriMessage').innerHTML = 'Kategori <b>' + nama + '</b> akan dihapus secara permanen.';
    new bootstrap.Modal(document.getElementById('modalHapusKategori')).show();
}

function toggleEditKategoriAset() {
    const card = document.getElementById('editKategoriAsetCard');
    if (card.style.display === 'none') {
        card.style.display = 'block';
        card.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
        card.style.display = 'none';
    }
}

function closeEditKategoriAset() {
    document.getElementById('editKategoriAsetCard').style.display = 'none';
}

document.getElementById('searchKategori').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.kategori-row');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
