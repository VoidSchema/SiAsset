<?php
function renderAlert($type = 'info', $message = '', $actions = []) {
    if (empty($message)) return;

    $class = ($type === 'success') ? 'alert-success' : 'alert-danger';
    ?>
    <div class="alert <?= $class ?> alert-dismissible fade show border-0 shadow-sm" role="alert">

        <?php if (is_array($message)): ?>
            <ul class="mb-0">
                <?php foreach ($message as $msg): ?>
                    <li><?= htmlspecialchars((string)$msg, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div>
                <?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($actions)): ?>
            <div class="mt-2">
                <?php foreach ($actions as $action): ?>
                    <a href="<?= htmlspecialchars($action['url'], ENT_QUOTES, 'UTF-8') ?>"
                       class="alert-link me-2">
                        <?= htmlspecialchars($action['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button type="button"
                class="btn-close shadow-none"
                data-bs-dismiss="alert"
                aria-label="Close"></button>
    </div>
    <?php
}
?>