<?php
// ============================
// 1. Ambil list role untuk dropdown
// ============================
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY id_role ASC");
$allRoles = $stmtRoles->fetchAll(PDO::FETCH_ASSOC);

// ============================
// 2. Ambil pegawai STAFF (id_role = 1) -> bisa dipromosikan
// ============================
$stmtStaff = $pdo->prepare("
    SELECT p.id_pegawai, p.nama_lengkap, p.username, r.nama_role
    FROM pegawai p
    JOIN roles r ON p.id_role = r.id_role
    WHERE p.id_role = 1
    ORDER BY p.nama_lengkap ASC
");
$stmtStaff->execute();
$staffList = $stmtStaff->fetchAll(PDO::FETCH_ASSOC);


// ============================
// 3. Ambil list pengelola (id_role != 1)
// ============================
$stmtPengelola = $pdo->prepare("
    SELECT p.id_pegawai, p.nama_lengkap, p.username, r.nama_role
    FROM pegawai p
    JOIN roles r ON p.id_role = r.id_role
    WHERE p.id_role != 1
    ORDER BY p.nama_lengkap ASC
");
$stmtPengelola->execute();
$pengelolaList = $stmtPengelola->fetchAll(PDO::FETCH_ASSOC);


// ============================
// PROSES ASSIGN ROLE
// ============================
if (isset($_POST['assign'])) {

    $pegawaiId = $_POST['pegawai_id'] ?? null;
    $idRoleBaru = $_POST['id_role'] ?? null;

    if ($pegawaiId && $idRoleBaru) {

        $update = $pdo->prepare("
            UPDATE pegawai 
            SET id_role = ? 
            WHERE id_pegawai = ?
        ");
        $update->execute([$idRoleBaru, $pegawaiId]);

        echo "<script>location.href='?pg=pengelola';</script>";
        exit;
    }
}


// ============================
// PROSES HAPUS (balikin ke STAFF id_role=1)
// ============================
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $reset = $pdo->prepare("
        UPDATE pegawai 
        SET id_role = 1
        WHERE id_pegawai = ?
    ");
    $reset->execute([$id]);

    echo "<script>location.href='?pg=pengelola';</script>";
    exit;
}
?>

<div class="container mt-4">

    <div class="row g-4">

        <!-- ===================== -->
        <!-- FORM ASSIGN (LEFT) -->
        <!-- ===================== -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-primary bg-opacity-10 border-0 p-4">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        Assign Role Khusus
                    </h5>
                    <small class="text-muted">
                        Pilih pegawai lalu tentukan hak aksesnya.
                    </small>
                </div>

                <div class="card-body p-4">

                    <form method="post">

                        <!-- Select Pegawai -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small">
                                Pilih Pegawai (Staff)
                            </label>

                            <select name="pegawai_id"
                                    class="form-select rounded-3"
                                    required>
                                <option value="">-- Pilih Username Pegawai --</option>

                                <?php foreach ($staffList as $s): ?>
                                    <option value="<?= $s['id_pegawai'] ?>">
                                        <?= htmlspecialchars($s['username']) ?> (<?= htmlspecialchars($s['nama_role']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Select Role -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small">
                                Pilih Role Baru
                            </label>

                            <select name="id_role"
                                    class="form-select rounded-3"
                                    required>
                                <option value="">-- Pilih Role --</option>
                                <?php foreach ($allRoles as $r): ?>
                                    <?php if($r['id_role'] != 1): // Hanya tampilkan role selain staff ?>
                                        <option value="<?= $r['id_role'] ?>">
                                            <?= htmlspecialchars(strtoupper($r['nama_role'])) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>

                            <small class="text-muted">
                                Role akan langsung mempengaruhi akses navbar.
                            </small>
                        </div>

                        <!-- Button -->
                        <button type="submit"
                                name="assign"
                                class="btn btn-primary w-100 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Promosikan Pegawai
                        </button>

                    </form>

                </div>
            </div>

        </div>


        <!-- ===================== -->
        <!-- LIST PENGELOLA (RIGHT) -->
        <!-- ===================== -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <!-- Header + Search -->
                <div class="p-4 border-bottom bg-white">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <div>
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-shield-lock-fill me-2"></i>
                                Tim Pengelola & Spesialis
                            </h5>
                            <small class="text-muted">
                                Pegawai dengan hak akses teknisi, pengelola, atau admin.
                            </small>
                        </div>

                        <!-- SEARCH BOX -->
                        <div style="max-width: 250px;">
                            <input type="text"
                                   id="searchUsername"
                                   class="form-control rounded-3"
                                   placeholder="Cari nama / username...">
                        </div>

                    </div>

                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table align-middle mb-0 table-hover">

                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Nama Lengkap</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (count($pengelolaList) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada pengelola atau teknisi yang di-assign.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($pengelolaList as $p): ?>
                            <tr class="pengelola-row">

                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['nama_lengkap']) ?></div>
                                </td>

                                <td class="text-secondary small">
                                    <?= htmlspecialchars($p['username']) ?>
                                </td>

                                <td>
                                    <?php 
                                        $badgeClass = 'bg-secondary';
                                        if (stripos($p['nama_role'], 'admin') !== false) $badgeClass = 'bg-danger';
                                        elseif (stripos($p['nama_role'], 'pengelola') !== false) $badgeClass = 'bg-success';
                                        elseif (stripos($p['nama_role'], 'teknisi') !== false) $badgeClass = 'bg-primary';
                                    ?>
                                    <span class="badge <?= $badgeClass ?> bg-opacity-10 text-<?= str_replace('bg-', '', $badgeClass) ?> rounded-pill px-3 border border-<?= str_replace('bg-', '', $badgeClass) ?> border-opacity-10">
                                        <?= htmlspecialchars($p['nama_role']) ?>
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <a href="?pg=pengelola&hapus=<?= $p['id_pegawai'] ?>"
                                       class="btn btn-sm text-danger bg-danger bg-opacity-10 border-0 rounded-2"
                                       style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;"
                                       onclick="return confirm('Kembalikan role pegawai menjadi Staff?')">
                                        <i class="bi bi-person-dash-fill"></i>
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>

                <!-- Footer -->
                <div class="p-3 bg-white border-top text-muted small ps-4 d-flex justify-content-between">
                    <span>Total Pengelola/Spesialis: <b><?= count($pengelolaList) ?></b></span>
                    <span class="text-muted italic small">* Klik icon merah untuk mencabut role khusus</span>
                </div>

            </div>

        </div>

    </div>

</div>


<!-- ===================== -->
<!-- SEARCH SCRIPT -->
<!-- ===================== -->
<script>
document.getElementById("searchUsername").addEventListener("keyup", function () {

    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll(".pengelola-row");

    rows.forEach(function (row) {

        let nama = row.cells[0].innerText.toLowerCase();
        let username = row.cells[1].innerText.toLowerCase();

        if (nama.includes(keyword) || username.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});
</script>

