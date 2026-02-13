<?php
// login.php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}



$error = '';
$user = $_POST['user'] ?? '';
$pwd  = $_POST['pwd'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$user || !$pwd) {
        $error = "Username dan password wajib diisi!";
    } else {
        // Ambil user dari database
        $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE username = :user");
        $stmt->execute(['user' => $user]);
        $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

        
        if ($pegawai && $pwd === $pegawai['sandi']) { // plaintext, kalau di-hash pakai password_verify
            $_SESSION['status'] = 'OKE';
            $_SESSION['id_pegawai'] = $pegawai['id_pegawai'];
            $_SESSION['username'] = $pegawai['username'];
            $_SESSION['role'] = $pegawai['role'];
            $_SESSION['nama'] = $pegawai['nama'];

            echo "<script>window.location.href='/';</script>";
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!-- Form HTML -->
<div class="col-lg-6 login-form-section">
    <div class="form-wrapper">
        <div class="brand-icon"><i class="bi bi-hexagon-fill"></i></div>
        <h2 class="fw-bold text-dark mb-2">Masuk ke Akun</h2>
        <p class="text-muted mb-4">Selamat datang kembali! Silakan masukkan detail Anda.</p>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Username</label>
                <input type="text" class="form-control" placeholder="username" name="user" value="<?= htmlspecialchars($user) ?>">
            </div>
            <div class="mb-3">  
                <label class="form-label small fw-bold text-secondary">Password</label>
                <input type="password" class="form-control" placeholder="password" name="pwd">
            </div>
            <input type="submit" class="btn btn-login w-100" value="Sign in" />
        </form>
    </div>
</div>
