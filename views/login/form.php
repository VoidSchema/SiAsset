<!-- Sisi Form Login (Logika ada di login.php) -->
<div class="col-lg-6 login-form-section">
    <div class="form-wrapper">
         <div class="d-flex align-items-center gap-3 mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="54" height="54" class="flex-shrink-0">
                <defs>
                    <linearGradient id="logoGradForm" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#4f46e5" /> 
                        <stop offset="100%" stop-color="#0ea5e9" /> 
                    </linearGradient>
                    <linearGradient id="logoGradDarkForm" x1="100%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#3b82f6" /> 
                        <stop offset="100%" stop-color="#8b5cf6" /> 
                    </linearGradient>
                </defs>
                <path d="M 20 4 L 34 12 L 34 28 L 20 36 L 6 28 L 6 12 Z" fill="rgba(79, 70, 229, 0.08)" stroke="url(#logoGradForm)" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M 20 20 L 34 12 M 20 20 L 6 12 M 20 20 L 20 36" fill="none" stroke="url(#logoGradDarkForm)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                <circle cx="20" cy="20" r="3.5" fill="#4f46e5"/>
                <circle cx="20" cy="4" r="2.5" fill="#0ea5e9"/>
                <circle cx="34" cy="12" r="2.5" fill="#8b5cf6"/>
                <circle cx="34" cy="28" r="2.5" fill="#0ea5e9"/>
                <circle cx="20" cy="36" r="2.5" fill="#4f46e5"/>
                <circle cx="6" cy="28" r="2.5" fill="#8b5cf6"/>
                <circle cx="6" cy="12" r="2.5" fill="#0ea5e9"/>
            </svg>
            <div class="d-flex flex-column lh-1 mt-1">
                <span class="text-body" style="font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-weight: 900; font-size: 1.8rem; letter-spacing: -0.04em;">
                    <span style="color: #4f46e5;">SIMASET</span>
                </span>
                <span class="text-muted mt-2" style="font-size: 0.70rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase;">Portal Manajemen</span>
            </div>
        </div>
        
        <h3 class="fw-bold text-body mb-2" style="letter-spacing: -0.01em;">Akses Otorisasi</h3>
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
                    <span class="input-group-text bg-transparent border-end-0 px-3"><i class="bi bi-person text-muted" style="font-size: 1.2rem;"></i></span>
                    <input type="text" class="form-control border-start-0 ps-1 py-3 bg-transparent fw-medium" 
                           placeholder="Masukkan Username Anda" name="user" required>
                </div>
            </div>
            
            <div class="mb-4">  
                <label class="form-label small fw-bold text-secondary mb-2" style="font-size: 0.75rem; letter-spacing: 0.05em;">KATA SANDI</label>
                <div class="input-group input-group-premium shadow-sm">
                    <span class="input-group-text bg-transparent border-end-0 px-3"><i class="bi bi-shield-lock text-muted" style="font-size: 1.1rem;"></i></span>
                    <input type="password" class="form-control border-start-0 ps-1 py-3 bg-transparent fw-medium" 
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