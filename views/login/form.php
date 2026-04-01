<!-- Sisi Form Login (Logika ada di login.php) -->
<div class="col-lg-6 login-form-section">
    <div class="form-wrapper">
         <div class="d-flex align-items-center gap-3 mb-5">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #4f46e5, #3b82f6); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(79,70,229,0.3);">
                <i class="bi bi-box-seam text-white" style="font-size: 1.5rem;"></i>
            </div>
            <div class="d-flex flex-column">
                <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.5rem; letter-spacing: -0.02em; line-height: 1;">
                    <span style="color: #4f46e5;">Si</span><span style="color: #4f46e5;">Aset</span>
                </span>
                <span class="small fw-bold" style="color: #64748b; font-size: 0.70rem; letter-spacing: 0.08em; text-transform: uppercase;">Portal Manajemen</span>
            </div>
        </div>
        
        <h3 class="fw-bold text-dark mb-2" style="letter-spacing: -0.01em;">Akses Otorisasi</h3>
        <p class="text-muted mb-4 small" style="font-size: 0.95rem;">Autentikasi diperlukan untuk memasuki panel kontrol instrumen sistem.</p>
        
        <?php if(!empty($error)): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses Ditolak',
                        text: '<?= $error ?>',
                        confirmButtonColor: '#4f46e5',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0'
                        }
                    });
                });
            </script>
        <?php endif; ?>
        
        <form method="post" class="mt-4">
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary mb-2" style="font-size: 0.75rem; letter-spacing: 0.05em;">Username</label>
                <div class="input-group input-group-premium shadow-sm">
                    <span class="input-group-text bg-white border-end-0 px-3"><i class="bi bi-person text-muted" style="font-size: 1.2rem;"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1 py-3 bg-white fw-medium" 
                           placeholder="Masukkan Username Anda" name="user" required>
                </div>
            </div>
            
            <div class="mb-4">  
                <label class="form-label small fw-bold text-secondary mb-2" style="font-size: 0.75rem; letter-spacing: 0.05em;">KATA SANDI</label>
                <div class="input-group input-group-premium shadow-sm">
                    <span class="input-group-text bg-white border-end-0 px-3"><i class="bi bi-shield-lock text-muted" style="font-size: 1.1rem;"></i></span>
                    <input type="password" class="form-control border-start-0 ps-1 py-3 bg-white fw-medium" 
                           placeholder="••••••••" name="pwd" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 fw-bold py-3 shadow-lg btn-login-premium d-flex justify-content-between align-items-center px-4">
                <span class="fs-6">Verifikasi Identitas</span>
                <div class="icon-circle">
                    <i class="bi bi-arrow-right"></i>
                </div>
            </button>
        </form>
        
        <div class="mt-5 pt-3 text-center opacity-75">
            <p class="small text-muted mb-0 fw-medium d-flex align-items-center justify-content-center gap-1">
                <i class="bi bi-shield-check text-success"></i> Dilindungi Enkripsi AES-256
            </p>
            <p class="small text-muted mt-1" style="font-size: 0.75rem;">&copy; <?= date('Y') ?> Divisi Infrastruktur & TI.</p>
        </div>
    </div>
</div>