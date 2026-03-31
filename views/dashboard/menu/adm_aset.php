
<?php
    switch($pg)
    {
        case'kaset':$active_kaset = 'active';break;
        case'penghapusan':$active_penghapusan = 'active';break;
        case'kategori':$active_kategori = 'active';break;
        case'lokasi':$active_lokasi = 'active';break;
        case'bast':$active_bast = 'active';break;
    }
?>

<div class="nav-section-label">Admin Aset</div>
<a href="?pg=kaset&fl=list" class="nav-link-custom <?= $active_kaset ?>"><i data-lucide="package"></i> Kelola aset</a>
<a href="?pg=kategori&fl=list" class="nav-link-custom <?= $active_kategori ?>"><i data-lucide="tags"></i> Kategori Aset</a>
<a href="?pg=lokasi&fl=list" class="nav-link-custom <?= $active_lokasi ?>"><i data-lucide="map-pin"></i> Lokasi Aset</a>
<a href="?pg=bast&fl=list" class="nav-link-custom <?= $active_bast ?>"><i data-lucide="file-check-2"></i> Serah Terima Aset</a>
<a href="?pg=penghapusan&fl=list" class="nav-link-custom <?= $active_penghapusan ?>"><i data-lucide="file-x-corner"></i> Penghapusan</a>


