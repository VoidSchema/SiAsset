<?php
    switch($pg)
    {
        case'baru':$active_baru = 'active';break;
            
    }
?>


<div class="nav-section-label">Teknisi Aset</div>
<a href="?pg=baru&fl=list" class="nav-link-custom <?= $active_baru; ?>"><i data-lucide="Wrench"></i>  perbaruan</a>