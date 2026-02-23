<?php
function renderAlert($type = 'info', $message = '', $actions = []) {
    if (!$message) return;

    $class = ($type === 'success') ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?= $class ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
        <div>
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <?php if (!empty($actions)): ?>
            <div class="mt-2">
                <?php foreach ($actions as $action): ?>
                    <a href="<?= htmlspecialchars($action['url']) ?>"
                       class="alert-link me-2">
                       <?= htmlspecialchars($action['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button type="button" class="btn-close shadow-none"
                data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
    <?php
}
?>