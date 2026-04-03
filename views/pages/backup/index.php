<?php
// View: backup/index
require_once 'views/components/card.php';
?>

<div class="row justify-content-center" id="mainContentArea">
    <div class="col-lg-8">
        <?php renderCardStart('Backup & Ekspor Data', ['padding' => 'p-4']); ?>

        <div class="text-center mb-5 mt-3">
            <div
                class="d-inline-flex align-items-center justify-content-center p-4 bg-primary bg-opacity-10 text-primary rounded-circle mb-3 border border-primary border-opacity-25">
                <i class="bi bi-cloud-arrow-down" style="font-size: 3rem;"></i>
            </div>
            <h4 class="fw-bold">Pusat Pencadangan Data</h4>
            <p class="text-muted w-75 mx-auto">Anda dapat mengunduh seluruh isi database maupun tabel instansinya secara
                terpisah. Disarankan untuk mencadangkan data secara rutin.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div
                    class="border rounded-4 p-4 text-center hover-shadow bg-light h-100 d-flex flex-column align-items-center">
                    <i class="bi bi-device-hdd fs-1 text-dark mb-3"></i>
                    <h6 class="fw-bold mb-1">Backup Keseluruhan (CSV Raw)</h6>
                    <p class="small text-muted mb-4">Mengekspor seluruh tabel di dalam sistem SIMASET ke dalam satu file
                        .csv</p>
                    <a href="?pg=backup&fl=index&action=download&table=semua"
                        class="btn btn-dark w-100 rounded-pill mt-auto">
                        <i class="bi bi-download me-2"></i>Download Semua
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <div
                    class="border rounded-4 p-4 text-center hover-shadow bg-light h-100 d-flex flex-column align-items-center">
                    <i class="bi bi-table fs-1 text-success mb-3"></i>
                    <h6 class="fw-bold mb-1">Tabel Spesifik (CSV)</h6>
                    <p class="small text-muted mb-4">Unduh hanya tabel tertentu yang dibutuhkan.</p>
                    <div class="d-flex flex-column gap-2 w-100 mt-auto">
                        <a href="?pg=backup&fl=index&action=download&table=aset"
                            class="btn btn-outline-success btn-sm rounded-pill">Data Aset</a>
                        <a href="?pg=backup&fl=index&action=download&table=pegawai"
                            class="btn btn-outline-success btn-sm rounded-pill">Data Pegawai</a>
                        <a href="?pg=backup&fl=index&action=download&table=bast"
                            class="btn btn-outline-success btn-sm rounded-pill">Data BAST</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-info bg-info bg-opacity-10 mt-4 small mb-0">
            <i class="bi bi-info-circle-fill me-2"></i><strong>Tips Keamanan:</strong> Berkas backup berisi seluruh data
            rahasia perusahaan termasuk aset penting. Simpan file backup dengan aman dan jangan mendistribusikannya
            sembarangan.
        </div>

        <?php renderCardEnd(); ?>
    </div>
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>