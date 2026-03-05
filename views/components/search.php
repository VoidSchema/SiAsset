<?php
function renderTableSearch($id, $placeholder = 'Cari...') {
    ?>
    <div class="input-group input-group-sm border rounded-2 overflow-hidden" style="width: 250px;">
        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control border-0 shadow-none" placeholder="<?= htmlspecialchars($placeholder) ?>" id="<?= $id ?>">
    </div>
    <?php
}

function renderButton($link, $title) {
    ?>
    <a href="<?= htmlspecialchars($link) ?>" class="btn btn-primary btn-sm px-3 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> <?= htmlspecialchars($title) ?>
    </a>
    <?php
}

?>

