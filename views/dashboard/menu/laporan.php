<?php
$role = $_SESSION['role'] ?? '';
$is_admin = stripos($role, 'Admin') !== false;

if ($is_admin):
    $active_lap_aset = ($pg == 'laporan' && $fl == 'aset') ? 'active' : '';
    $active_lap_bast = ($pg == 'laporan' && $fl == 'bast') ? 'active' : '';
    $active_backup = ($pg == 'backup') ? 'active' : '';
?>
    <div class="nav-section-label border-top mt-3 pt-3">Laporan & Pelacakan</div>
    
    <a href="?pg=laporan&fl=aset" class="nav-link-custom <?= $active_lap_aset ?>">
        <i data-lucide="bar-chart-2"></i> Laporan Aset
    </a>
    
    <a href="?pg=laporan&fl=bast" class="nav-link-custom <?= $active_lap_bast ?>">
        <i data-lucide="file-check-2"></i> Laporan BAST
    </a>

    <a href="?pg=tracking&fl=scan" class="nav-link-custom <?= ($pg == 'tracking') ? 'active' : '' ?>">
        <i data-lucide="scan-line"></i> Scan Tracking QR
    </a>

    <div class="nav-section-label border-top mt-3 pt-3">Sistem</div>

    <a href="?pg=backup&fl=index" class="nav-link-custom <?= $active_backup ?>">
        <i data-lucide="database-backup"></i> Backup Data
    </a>

<?php endif; ?>
