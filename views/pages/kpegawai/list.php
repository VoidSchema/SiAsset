<?php

$stmt = $pdo->query("SELECT * FROM pegawai ORDER BY id_pegawai ASC");
$pegawai = $stmt->fetchAll();



?>



<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white">
        <div>
            <h6 class="fw-bold mb-0">Kelola Pegawai</h6>
        </div>
        <div class="d-flex gap-2">
            <div class="input-group input-group-sm border rounded-2 overflow-hidden" style="width: 250px;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Cari Pegawai..." id="searchPegawai">
            </div>
            <a href="?pg=kpegawai&fl=tambah" class="btn btn-primary btn-sm">Tambah</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle table-hover" id="pegawaiTable">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase small fw-bold text-secondary">ID</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Nama Pegawai</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Username</th>
                    <th class="py-3 text-uppercase small fw-bold text-secondary">Role</th>
                    <th class="text-center pe-4 py-3 text-uppercase small fw-bold text-secondary">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pegawai as $p): 
                    $initials = strtoupper(substr($p['nama'],0,1) . (isset(explode(" ",$p['nama'])[1]) ? substr(explode(" ",$p['nama'])[1],0,1) : ""));
                ?>
                <tr>
                    <td class="ps-4"><span class="fw-bold small text-dark"><?= $p['id_pegawai'] ?></span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:32px; height:32px; font-size: 0.7rem;"><?= $initials ?></div>
                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($p['nama']) ?></div>
                        </div>
                    </td>
                    <td class="text-secondary small"><?= htmlspecialchars($p['username']) ?></td>
                    <td>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill px-3">
                            <?= htmlspecialchars($p['role']) ?>
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="?pg=kpegawai&fl=edit&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-primary bg-primary bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-pencil-square"></i></a>
                            <a href="?pg=kpegawai&fl=reset&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-warning bg-warning bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"><i class="bi bi-key-fill"></i></a>
                            <a href="?pg=kpegawai&fl=hapus&id=<?= $p['id_pegawai'] ?>" class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" onclick="return confirm('Hapus pegawai ini?')"><i class="bi bi-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-between align-items-center bg-white">
        <span class="text-muted small ms-2">Menampilkan <?= count($pegawai) ?> Data</span>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><a class="page-link border-0 bg-transparent" href="#">Prev</a></li>
                <li class="page-item active"><a class="page-link border rounded-2" href="#">1</a></li>
                <li class="page-item"><a class="page-link border-0 bg-transparent" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>
<script>
// Ambil elemen input dan baris tabel
const searchInput = document.getElementById('searchPegawai');
const table = document.getElementById('pegawaiTable');
const rows = table.tBodies[0].rows; // ambil semua <tr> di tbody

searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase(); // kata yang dicari

    for (let row of rows) {
        const nama = row.cells[1].innerText.toLowerCase();      // kolom nama
        const username = row.cells[2].innerText.toLowerCase();  // kolom username

        // tampilkan row jika ada kecocokan
        if (nama.includes(filter) || username.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    }
});
</script>
