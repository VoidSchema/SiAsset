<?php
 

// Ambil ID dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Pegawai tidak valid.");
}

// Ambil data pegawai
$stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id_pegawai = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch();

if (!$pegawai) {
    die("Pegawai tidak ditemukan.");
}

$errors = [];
$success = false;

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $gender   = $_POST['gender'];
    $role     = $_POST['role'];

    // Validasi
    if (!$nama)     $errors[] = "Nama wajib diisi.";
    if (!$username) $errors[] = "Username wajib diisi.";

    // Cek username unik (kecuali user ini sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ? AND id_pegawai != ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan oleh pegawai lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE pegawai SET nama = ?, username = ?, gender = ?, role = ? WHERE id_pegawai = ?");
        $stmt->execute([$nama, $username, $gender, $role, $id]);
        $success = true;

        // Refresh data dari database
        $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id_pegawai = ?");
        $stmt->execute([$id]);
        $pegawai = $stmt->fetch();
    }
}
?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden p-4">
    <h5 class="mb-3">Edit Pegawai</h5>

    <?php if($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="alert alert-success">
            Data pegawai berhasil diperbarui. <a href="?pg=kpegawai&fl=list">Kembali ke daftar</a>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($pegawai['nama']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($pegawai['username']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">-- Pilih Gender --</option>
                <option value="LAKI_LAKI" <?= $pegawai['gender'] == 'LAKI_LAKI' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="PEREMPUAN" <?= $pegawai['gender'] == 'PEREMPUAN' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="ADMIN_INSTANSI" <?= $pegawai['role'] == 'ADMIN_INSTANSI' ? 'selected' : '' ?>>Admin Instansi</option>
                <option value="STAFF" <?= $pegawai['role'] == 'STAFF' ? 'selected' : '' ?>>Staff</option>
                <option value="TEKNISI" <?= $pegawai['role'] == 'TEKNISI' ? 'selected' : '' ?>>Teknisi</option>
                <option value="PENGELOLA_ASET" <?= $pegawai['role'] == 'PENGELOLA_ASET' ? 'selected' : '' ?>>Pengelola Aset</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="?pg=kpegawai&fl=list" class="btn btn-secondary">Batal</a>
        <a href="?pg=kpegawai&fl=reset&id=<?= $pegawai['id_pegawai'] ?>" class="btn btn-warning">Reset Password</a>
    </form>
</div>
