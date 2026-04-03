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
        <div class="d-flex align-items-center gap-2 py-1 ps-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" width="38" height="38" class="flex-shrink-0">
                <defs>
                    <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#4f46e5" /> 
                        <stop offset="100%" stop-color="#0ea5e9" /> 
                    </linearGradient>
                    <linearGradient id="logoGradDark" x1="100%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#3b82f6" /> 
                        <stop offset="100%" stop-color="#8b5cf6" /> 
                    </linearGradient>
                </defs>
                <!-- Hexagon Base representing Asset -->
                <path d="M 20 4 L 34 12 L 34 28 L 20 36 L 6 28 L 6 12 Z" fill="rgba(79, 70, 229, 0.08)" stroke="url(#logoGrad)" stroke-width="2.5" stroke-linejoin="round"/>
                <!-- Isometric Inner Connectivity -->
                <path d="M 20 20 L 34 12 M 20 20 L 6 12 M 20 20 L 20 36" fill="none" stroke="url(#logoGradDark)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.8"/>
                <!-- Data Nodes -->
                <circle cx="20" cy="20" r="3.5" fill="#4f46e5"/>
                <circle cx="20" cy="4" r="2.5" fill="#0ea5e9"/>
                <circle cx="34" cy="12" r="2.5" fill="#8b5cf6"/>
                <circle cx="34" cy="28" r="2.5" fill="#0ea5e9"/>
                <circle cx="20" cy="36" r="2.5" fill="#4f46e5"/>
                <circle cx="6" cy="28" r="2.5" fill="#8b5cf6"/>
                <circle cx="6" cy="12" r="2.5" fill="#0ea5e9"/>
            </svg>
            <div class="d-flex flex-column lh-1 mt-1">
                <span style="font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-weight: 900; font-size: 1.45rem; letter-spacing: -0.04em;">
                    <span style="color: var(--bs-heading-color, #4f46e5);">SIM</span><span style="color: #4f46e5;">ASET</span>
                </span>
                <span class="text-muted mt-1" style="font-size: 0.6rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;">Enterprise Edition</span>
            </div>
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