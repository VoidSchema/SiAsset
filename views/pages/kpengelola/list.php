<?php
// ============================
// Ambil pegawai STAFF (bisa dipromosikan)
// ============================
$stmtStaff = $pdo->prepare("
    SELECT id_pegawai, nama, username, role
    FROM pegawai
    WHERE role != 'PENGELOLA_ASET'
    ORDER BY nama ASC
");
$stmtStaff->execute();
$staffList = $stmtStaff->fetchAll(PDO::FETCH_ASSOC);


// ============================
// Ambil list pengelola aset
// ============================
$stmtPengelola = $pdo->prepare("
    SELECT id_pegawai, nama, username, role
    FROM pegawai
    WHERE role = 'PENGELOLA_ASET'
    ORDER BY nama ASC
");
$stmtPengelola->execute();
$pengelolaList = $stmtPengelola->fetchAll(PDO::FETCH_ASSOC);


// ============================
// PROSES ASSIGN ROLE
// ============================
if (isset($_POST['assign'])) {

    $pegawaiId = $_POST['pegawai_id'] ?? null;
    $roleBaru  = $_POST['role'] ?? null;

    if ($pegawaiId && $roleBaru) {

        $update = $pdo->prepare("
            UPDATE pegawai 
            SET role = ? 
            WHERE id_pegawai = ?
        ");
        $update->execute([$roleBaru, $pegawaiId]);

        echo "<script>location.href='?pg=pengelola';</script>";
        exit;
    }
}


// ============================
// PROSES HAPUS (balikin ke STAFF)
// ============================
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $reset = $pdo->prepare("
        UPDATE pegawai 
        SET role = 'STAFF'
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
                        Tambah Pengelola Aset
                    </h5>
                    <small class="text-muted">
                        Pilih pegawai lalu assign role pengelola.
                    </small>
                </div>

                <div class="card-body p-4">

                    <form method="post">

                        <!-- Select Pegawai -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small">
                                Pilih Pegawai
                            </label>

                            <select name="pegawai_id"
                                    class="form-select rounded-3"
                                    required>
                                <option value="">-- Pilih Username Pegawai --</option>

                                <?php foreach ($staffList as $s): ?>
                                    <option value="<?= $s['id_pegawai'] ?>">
                                        <?= htmlspecialchars($s['username']) ?> (<?= $s['role'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Select Role -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small">
                                Role Baru
                            </label>

                            <select name="role"
                                    class="form-select rounded-3"
                                    required>
                                <option value="PENGELOLA_ASET">PENGELOLA_ASET</option>
                                <option value="TEKNISI">TEKNISI</option>
                                <option value="ADMIN_INSTANSI">ADMIN_INSTANSI</option>
                            </select>

                            <small class="text-muted">
                                Role akan langsung berubah di database.
                            </small>
                        </div>

                        <!-- Button -->
                        <button type="submit"
                                name="assign"
                                class="btn btn-primary w-100 rounded-3 fw-bold">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Assign Role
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
                                <i class="bi bi-people-fill me-2"></i>
                                List Pengelola Aset
                            </h5>
                            <small class="text-muted">
                                Pegawai dengan role khusus pengelola aset.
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
                                <th class="ps-4">Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (count($pengelolaList) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada pengelola aset.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($pengelolaList as $p): ?>
                            <!-- ✅ FIX: kasih class untuk search -->
                            <tr class="pengelola-row">

                                <td class="ps-4 fw-bold">
                                    <?= htmlspecialchars($p['nama']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($p['username']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                        <?= $p['role'] ?>
                                    </span>
                                </td>

                                <td class="text-end pe-4">
                                    <a href="?pg=pengelola&hapus=<?= $p['id_pegawai'] ?>"
                                       class="btn btn-sm btn-outline-danger rounded-3"
                                       onclick="return confirm('Cabut role pengelola aset?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>

                <!-- Footer -->
                <div class="p-3 bg-white border-top text-muted small ps-4">
                    Total Pengelola: <?= count($pengelolaList) ?>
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

        let nama = row.children[0].innerText.toLowerCase();
        let username = row.children[1].innerText.toLowerCase();

        if (nama.includes(keyword) || username.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});
</script>
