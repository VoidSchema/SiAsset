<?php
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID pegawai tidak valid.</div>";
    exit;
}

$stmt = $pdo->prepare("SELECT id_pegawai, nama_lengkap, username FROM pegawai WHERE id_pegawai = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pegawai) {
    echo "<div class='alert alert-danger'>Pegawai tidak ditemukan.</div>";
    exit;
}

$passwordBaru = $_POST['passwordBaru'] ?? null;
$sukses = false;

if (isset($_POST['simpan'])) {

    if (!$passwordBaru) {
        echo "<div class='alert alert-danger'>Password belum dibuat!</div>";
    } else {

        // ❌ Plaintext as requested
        $update = $pdo->prepare("UPDATE pegawai SET password = ? WHERE id_pegawai = ?");
        $update->execute([$passwordBaru, $pegawai['id_pegawai']]);

        $sukses = true;
    }
}
?>

<div class="container mt-4">

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <!-- Header -->
        <div class="p-4 bg-warning bg-opacity-10 border-bottom">
            <h4 class="fw-bold text-warning mb-1">
                <i class="bi bi-key-fill me-2"></i>
                Reset Password Pegawai
            </h4>
            <p class="text-muted small mb-0">
                Buat password baru secara random lalu cetak untuk diberikan ke pegawai.
            </p>
        </div>

        <div class="p-4">

            <!-- Info Pegawai -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Nama Pegawai</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="<?= htmlspecialchars($pegawai['nama_lengkap']) ?>"
                           readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold small">Username</label>
                    <input type="text"
                           class="form-control bg-light"
                           value="<?= htmlspecialchars($pegawai['username']) ?>"
                           readonly>
                </div>
            </div>

            <?php if ($sukses): ?>

                <!-- Slip Password -->
                <div id="printArea" class="border rounded-4 p-4 bg-light">

                <h5 class="fw-bold text-success mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Password Baru Berhasil Dibuat
                </h5>

                <!-- Tambahin info pegawai -->
                <p class="mb-1"><b>Nama:</b> <?= htmlspecialchars($pegawai['nama_lengkap']) ?></p>
                <p class="mb-3"><b>Username:</b> <?= htmlspecialchars($pegawai['username']) ?></p>

                <p class="text-muted small mb-2">
                    Berikut password baru untuk akun pegawai:
                </p>

                <div class="d-flex justify-content-between align-items-center border rounded-3 px-3 py-3 bg-white">
                    <span class="fw-bold fs-4 text-dark">
                        <?= htmlspecialchars($passwordBaru) ?>
                    </span>
                    <span class="badge bg-success px-3 py-2">
                        Password Baru
                    </span>
                </div>

                <hr>

                <p class="small text-muted mb-0">
                    Dicetak pada: <?= date("d M Y, H:i") ?>
                </p>

            </div>


                <!-- Buttons -->
                <div class="d-flex gap-2 mt-4">

                    <button onclick="printSlip()"
                            class="btn btn-success fw-bold px-4">
                        <i class="bi bi-printer-fill me-1"></i>
                        Cetak Slip Password
                    </button>

                    <a href="?pg=kpegawai&fl=list"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>

                </div>

            <?php else: ?>

                <!-- FORM RESET -->
                <form method="post">

                    <!-- Password Input -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Password Baru
                        </label>

                        <div class="input-group">
                            <input type="text"
                                   id="passwordBaru"
                                   name="passwordBaru"
                                   class="form-control"
                                   placeholder="Klik tombol Random..."
                                   readonly>

                            <!-- Random Button -->
                            <button type="button"
                                    class="btn btn-outline-warning fw-bold"
                                    onclick="generatePassword()">
                                🎲 Random
                            </button>
                        </div>

                        <small class="text-muted">
                            Password akan tampil sebelum disimpan.
                        </small>
                    </div>

                    <!-- Save Button -->
                    <button type="submit"
                            name="simpan"
                            class="btn btn-warning fw-bold w-100 py-2 rounded-3">
                        <i class="bi bi-save me-1"></i>
                        Simpan Reset Password
                    </button>

                    <a href="?pg=kpegawai&fl=list"
                       class="btn btn-light w-100 mt-2 rounded-3">
                        Batal
                    </a>

                </form>

            <?php endif; ?>

        </div>
    </div>
</div>

<!-- ================================ -->
<!-- JS Random + Print -->
<!-- ================================ -->
<script>
function generatePassword() {
    let chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let password = "";

    for (let i = 0; i < 10; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }

    document.getElementById("passwordBaru").value = password;
}

function printSlip() {
    let printContent = document.getElementById("printArea").innerHTML;
    let originalContent = document.body.innerHTML;

    document.body.innerHTML = `
        <div style="padding:40px;font-family:Arial">
            <h2 style="text-align:center;">Slip Reset Password Pegawai</h2>
            <hr>
            ${printContent}
        </div>
    `;

    window.print();
    document.body.innerHTML = originalContent;
    location.reload();
}
</script>
