<?php
function renderCardStart($title = '', $options = []) {
    $padding = $options['padding'] ?? 'p-4';
    $headerClass = $options['headerClass'] ?? 'p-4 border-bottom d-flex flex-wrap gap-3 justify-content-between align-items-center bg-white';
    ?>
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <?php if ($title || isset($options['header_content'])): ?>
        <div class="<?= $headerClass ?>">
            <div>
                <h6 class="fw-bold mb-0"><?= htmlspecialchars($title) ?></h6>
            </div>
            <?php if (isset($options['header_content'])) echo $options['header_content']; ?>
        </div>
        <?php endif; ?>
        <div class="<?= $padding ?>">
    <?php
}

function renderCardEnd() {
    ?>
        </div>
    </div>
    <?php
}
?>
