<?php
function renderTableStart($id, $headers = []) {
    ?>
    <div class="table-responsive">
        <table class="table table-premium mb-0 align-middle table-hover" id="<?= $id ?>">
            <thead class="bg-light">
                <tr>
                    <?php foreach($headers as $h): ?>
                        <th class="<?= $h['class'] ?? '' ?> py-3 text-uppercase small fw-bold text-secondary"><?= $h['label'] ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
    <?php
}

function renderTableEnd() {
    ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>
