<?php
function renderInput($label, $name, $type = 'text', $value = '', $required = false, $options = []) {
    $col = $options['col'] ?? 'col-md-6';
    $placeholder = $options['placeholder'] ?? '';
    ?>
    <div class="<?= $col ?> mb-3">
        <label class="form-label small fw-bold text-secondary"><?= $label ?></label>
        <input type="<?= $type ?>" name="<?= $name ?>" class="form-control shadow-none" 
               placeholder="<?= htmlspecialchars($placeholder) ?>" 
               <?= $required ? 'required' : '' ?> value="<?= ($type !== 'password' && $type !== 'file') ? htmlspecialchars($value) : '' ?>"
               <?= $options['attr'] ?? '' ?>>
    </div>

    <?php
}

function renderSelect($label, $name, $options_data = [], $selected_value = '', $required = false, $options = []) {
    $col = $options['col'] ?? 'col-md-6';
    $placeholder = $options['placeholder'] ?? '-- Pilih --';
    ?>
    <div class="<?= $col ?> mb-3">
        <label class="form-label small fw-bold text-secondary"><?= $label ?></label>
        <select name="<?= $name ?>" class="form-select shadow-none" <?= $required ? 'required' : '' ?>>
            <option value=""><?= $placeholder ?></option>
            <?php foreach($options_data as $val => $text): ?>
                <option value="<?= $val ?>" <?= (string)$selected_value === (string)$val ? 'selected' : '' ?>>
                    <?= htmlspecialchars($text) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php
}

function renderSubmitButton($label = 'Simpan', $cancel_url = '#') {
    ?>
    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm"><?= $label ?></button>
        <a href="<?= $cancel_url ?>" class="btn btn-light px-4 border">Batal</a>
    </div>
    <?php
}
?>
