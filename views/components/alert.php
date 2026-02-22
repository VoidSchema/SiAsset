<?php
function renderAlert($type = 'info', $messages = []) {
    if (empty($messages)) return;
    $class = ($type === 'success') ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?= $class ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
        <ul class="mb-0">
            <?php foreach((array)$messages as $m): ?>
                <li><?= htmlspecialchars($m) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
}
?>
