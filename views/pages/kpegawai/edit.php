<?php

// Ambil ID dari query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    die("ID Pegawai tidak valid.");
}

// Fetch Roles for dropdown
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY nama_role ASC");
$rolesArr = $stmtRoles->fetchAll();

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
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $gender       = $_POST['gender'];
    $id_role      = $_POST['id_role'];
    $no_hp        = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);

    // Validasi
    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$username)     $errors[] = "Username wajib diisi.";
    if (!$id_role)      $errors[] = "Role wajib dipilih.";

    // Cek username unik (kecuali user ini sendiri)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ? AND id_pegawai != ?");
    $stmt->execute([$username, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan oleh pegawai lain.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE pegawai SET id_role = ?, nama_lengkap = ?, username = ?, gender = ?, no_hp = ?, email = ? WHERE id_pegawai = ?");
        $stmt->execute([$id_role, $nama_lengkap, $username, $gender, $no_hp, $email, $id]);
        $success = true;

        // Refresh data dari database (termasuk join role untuk session)
        $stmt = $pdo->prepare("
            SELECT p.*, r.nama_role 
            FROM pegawai p 
            JOIN roles r ON p.id_role = r.id_role 
            WHERE p.id_pegawai = ?
        ");
        $stmt->execute([$id]);
        $pegawai = $stmt->fetch();

        // 🔥 Sinkronisasi Session jika yang diedit adalah diri sendiri
        if (session_status() === PHP_SESSION_NONE) session_start();
        if ($id == ($_SESSION['id_pegawai'] ?? 0)) {
            $_SESSION['nama']     = $pegawai['nama_lengkap'];
            $_SESSION['username'] = $pegawai['username'];
            $_SESSION['role']     = $pegawai['nama_role'];
        }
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
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required value="<?= htmlspecialchars($pegawai['nama_lengkap']) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($pegawai['username']) ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Role</label>
                <select name="id_role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <?php foreach($rolesArr as $r): ?>
                        <option value="<?= $r['id_role'] ?>" <?= $pegawai['id_role'] == $r['id_role'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nama_role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="">-- Pilih Gender --</option>
                    <option value="L" <?= $pegawai['gender'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $pegawai['gender'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($pegawai['no_hp'] ?? '') ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($pegawai['email'] ?? '') ?>">
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success px-4 fw-bold shadow-sm">Simpan Perubahan</button>
            <a href="?pg=kpegawai&fl=list" class="btn btn-outline-secondary px-4">Batal</a>
            <a href="?pg=kpegawai&fl=reset&id=<?= $pegawai['id_pegawai'] ?>" class="btn btn-warning px-4">Reset Password</a>
        </div>
    </form>
</div>

