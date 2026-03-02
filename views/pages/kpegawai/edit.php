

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

