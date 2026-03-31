

<!-- Form Login (Logika ada di login.php) -->
<div class="col-lg-6 login-form-section">
    <div class="form-wrapper">
         <div class="d-flex align-items-center gap-2 py-4">
            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(79,70,229,0.3);">
                <i class="bi bi-box-seam text-white" style="font-size: 1.1rem;"></i>
            </div>
            <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.25rem; letter-spacing: -0.02em;">
                <span style="color: #4f46e5;">Si</span><span style="color: #4f46e5;">Aset</span>
            </span>
        </div>
        <h2 class="fw-bold text-dark mb-2">Masuk ke Akun</h2>
        <p class="text-muted mb-4">Selamat datang kembali! Silakan masukkan detail Anda.</p>
        <?php if(!empty($error)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: '<?= $error ?>',
                        confirmButtonColor: '#0d6efd', // Warna biru primary Bootstrap
                    });
                });
            </script>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control bg-light border-start-0" 
                           placeholder="Masukkan username" name="user" 
                           required>
                </div>
            </div>
            <div class="mb-3">  
                <label class="form-label small fw-bold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" class="form-control bg-light border-start-0" 
                           placeholder="Masukkan password" name="pwd" required>
                </div>
            </div>
            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                </div>
                <a href="#" class="small text-primary text-decoration-none">Lupa password?</a>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                Sign in <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
</div>