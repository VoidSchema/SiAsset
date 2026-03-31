<?php
require_once 'config/database.php';

try {
    $pdo->beginTransaction();

    // 1. Alter tipe_bast
    $pdo->exec("ALTER TABLE bast MODIFY COLUMN tipe_bast ENUM('Peminjaman', 'Penghapusan', 'Penyerahan') NOT NULL");

    // 2. Add id_user_serah, id_user_terima, status_bast, tgl_approve
    $pdo->exec("ALTER TABLE bast ADD COLUMN id_user_serah INT NULL AFTER id_pegawai_petugas");
    $pdo->exec("ALTER TABLE bast ADD COLUMN id_user_terima INT NULL AFTER id_user_serah");
    $pdo->exec("ALTER TABLE bast ADD COLUMN status_bast ENUM('Menunggu', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu' AFTER id_user_terima");
    $pdo->exec("ALTER TABLE bast ADD COLUMN tgl_approve_serah DATETIME NULL AFTER tgl_dibuat");
    $pdo->exec("ALTER TABLE bast ADD COLUMN tgl_approve_terima DATETIME NULL AFTER tgl_approve_serah");

    // 3. Make id_referensi nullable for Manual BAST
    $pdo->exec("ALTER TABLE bast MODIFY COLUMN id_referensi INT NULL");

    // 4. Create bast_detail table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bast_detail (
            id_detail_bast INT PRIMARY KEY AUTO_INCREMENT,
            id_bast INT NOT NULL,
            id_aset INT NOT NULL,
            kondisi_aset_saat_ini VARCHAR(100),
            FOREIGN KEY (id_bast) REFERENCES bast(id_bast) ON DELETE CASCADE,
            FOREIGN KEY (id_aset) REFERENCES aset(id_aset) ON DELETE RESTRICT
        )
    ");

    $pdo->commit();
    echo "Migration sukses!\n";
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Migration gagal: " . $e->getMessage() . "\n";
}
