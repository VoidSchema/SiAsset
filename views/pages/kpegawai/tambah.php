<?php


$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $gender   = $_POST['gender'];
    $role     = $_POST['role'];

    // Validasi sederhana
    if (!$nama)     $errors[] = "Nama wajib diisi.";
    if (!$username) $errors[] = "Username wajib diisi.";
    if (!$password) $errors[] = "Password wajib diisi.";

    // Cek username sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan.";
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO pegawai (nama, username, sandi, gender, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $username, $password, $gender, $role]);

        $success = true;
    }
}
?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden p-4">
    <h5 class="mb-3">Tambah Pegawai</h5>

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
            Pegawai berhasil ditambahkan. <a href="?pg=kpegawai&fl=list">Kembali ke daftar</a>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
                <option value="">-- Pilih Gender --</option>
                <option value="LAKI_LAKI" <?= (isset($gender) && $gender=='LAKI_LAKI')?'selected':'' ?>>Laki-laki</option>
                <option value="PEREMPUAN" <?= (isset($gender) && $gender=='PEREMPUAN')?'selected':'' ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="" selected>-- Pilih Role --</option>
                <option value="PEGAWAI">Pegawai</option>
                <option value="ADMIN_INSTANSI" >Admin Instansi</option>
                <option value="STAFF">Staff</option>
                <option value="TEKNISI">Teknisi</option>
                <option value="PENGELOLA_ASET">Pengelola Aset</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="?pg=kpegawai&fl=list" class="btn btn-secondary">Batal</a>
    </form>
</div>