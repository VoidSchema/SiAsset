<?php
switch ($pg) {
    case 'perbaikan':
        $active_perbaikan = 'active';
        break;

}
?>


<div class="nav-section-label">Teknisi Aset</div>
<a href="?pg=perbaikan&fl=list" class="nav-link-custom <?= $active_perbaikan; ?>"><i data-lucide="Wrench"></i>  perbaikan</a>