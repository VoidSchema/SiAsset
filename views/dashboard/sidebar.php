<aside id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(79,70,229,0.3);">
                <i class="bi bi-box-seam text-white" style="font-size: 1.1rem;"></i>
            </div>
            <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.25rem; letter-spacing: -0.02em;">
                <span style="color: #4f46e5;">Si</span><span class="" style="color:#4f46e5;">Aset</span>
            </span>
        </div>
    </div>

    <div class="d-flex flex-column flex-grow-1 overflow-auto custom-scrollbar">
        <a href="#" class="nav-link-custom"><i data-lucide="house"></i>  Beranda</a>
        <li class="nav-item">
          
        </li>

        <?php include('menu/adm_instansi.php') ?>
        <?php include('menu/adm_aset.php') ?>
        <?php include('menu/staf_aset.php') ?>
        <?php include('menu/teknisi.php') ?>

    </div>
</aside>