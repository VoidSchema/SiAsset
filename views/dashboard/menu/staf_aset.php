<?php
    switch($pg)
    {
        case'kpinjam':$active_kpinjam = 'active';break;
            
    }
?>


<div class="nav-section-label">Staf Aset</div>
<a href="?pg=kpinjam&fl=list" class="nav-link-custom <?php echo $active_kpinjam; ?>"><i data-lucide="ClipboardList"></i> Peminjaman aset</a>