<?php
/**
 * Komponen Modal Konfirmasi Reusable
 * Berbasis Bootstrap 5 Modal
 */
function renderConfirmModal($id, $options = []) {
    $title       = $options['title'] ?? 'Konfirmasi';
    $icon        = $options['icon'] ?? 'bi-exclamation-triangle-fill';
    $iconColor   = $options['iconColor'] ?? 'text-danger';
    $message     = $options['message'] ?? 'Apakah Anda yakin?';
    $confirmText = $options['confirmText'] ?? 'Ya, Lanjutkan';
    $confirmClass = $options['confirmClass'] ?? 'btn-danger';
    $cancelText  = $options['cancelText'] ?? 'Batal';
    ?>
    <div class="modal fade" id="<?= $id ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                
                <div class="modal-body text-center p-4 pt-5">
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10" 
                             style="width: 56px; height: 56px;">
                            <i class="bi <?= $icon ?> <?= $iconColor ?> fs-4"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-2"><?= htmlspecialchars($title) ?></h6>
                    <p class="text-muted small mb-0" id="<?= $id ?>Message"><?= $message ?></p>
                </div>

                <div class="modal-footer border-0 justify-content-center gap-2 pb-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-3 border" data-bs-dismiss="modal">
                        <?= htmlspecialchars($cancelText) ?>
                    </button>
                    <form method="POST" id="<?= $id ?>Form" class="d-inline">
                        <input type="hidden" name="hapus_role" value="1">
                        <input type="hidden" name="pegawai_id" id="<?= $id ?>PegawaiId" value="">
                        <button type="submit" class="btn <?= $confirmClass ?> px-4 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-person-x-fill me-1"></i> <?= htmlspecialchars($confirmText) ?>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <?php
}
?>
