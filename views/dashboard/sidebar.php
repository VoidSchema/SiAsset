<?php 
$pg = isset($_GET['pg']) ? $_GET['pg'] : ''; 
$active_beranda = ($pg == '') ? 'active' : '';
$active_riwayat = '';
    if ($pg == 'riwayat') {
        $active_riwayat = 'active';
    }
?>
<aside id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center gap-2">
            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(79,70,229,0.3);">
                <i class="bi bi-box-seam text-white" style="font-size: 1.1rem;"></i>
            </div>
            <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.25rem; letter-spacing: -0.02em;">
                <span style="color: #4f46e5;">Si</span><span style="color: #4f46e5;">Aset</span>
            </span>
        </div>
    </div>

    <div class="d-flex flex-column flex-grow-1 overflow-auto custom-scrollbar pb-4 pt-2">
        <div class="nav-section-label">Main Menu</div>
        <a href="?pg=" class="nav-link-custom <?= $active_beranda ?>"><i data-lucide="layout-dashboard"></i> Beranda</a>
        <a href="?pg=bast&fl=approval" class="nav-link-custom <?= ($pg == 'bast' && $fl == 'approval') ? 'active' : '' ?>"><i data-lucide="check-square"></i> Persetujuan BAST Saya</a>
        <a href="?pg=riwayat&fl=list" class="nav-link-custom <?= $active_riwayat ?>"><i data-lucide="history"></i> Riwayat Peminjaman Saya</a>

         <a href="?pg=tracking&fl=scan" class="nav-link-custom <?= ($pg == 'tracking') ? 'active' : '' ?>">
        <i data-lucide="scan-line"></i> Scan Tracking QR
        </a>
        <?php 
        $user_role = $_SESSION['role'] ?? '';
        $is_admin_sidebar = stripos($user_role, 'Admin') !== false;
        $is_teknisi_sidebar = stripos($user_role, 'Teknisi') !== false;
        ?>

        <?php if ($is_admin_sidebar): ?>
            <?php include('menu/adm_instansi.php') ?>
            <?php include('menu/adm_aset.php') ?>
            <?php include('menu/staf_aset.php') ?>
            <?php include('menu/teknisi.php') ?>
            
            <?php include('menu/laporan.php') ?>
        <?php elseif ($is_teknisi_sidebar): ?>
            <?php include('menu/teknisi.php') ?>
        <?php endif; ?>

    </div>
    
</aside>