<?php
    $active_riwayat = '';
    if ($pg == 'riwayat') {
        $active_riwayat = 'active';
    }
?>

<div class="nav-section-label">User / Peminjam</div>
<a href="?pg=riwayat&fl=list" class="nav-link-custom <?= $active_riwayat ?>"><i data-lucide="history"></i> Riwayat Peminjaman Saya</a>
