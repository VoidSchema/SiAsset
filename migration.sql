ALTER TABLE bast MODIFY COLUMN tipe_bast ENUM('Peminjaman', 'Penghapusan', 'Penyerahan') NOT NULL;
ALTER TABLE bast ADD COLUMN id_user_serah INT NULL AFTER id_pegawai_petugas;
ALTER TABLE bast ADD COLUMN id_user_terima INT NULL AFTER id_user_serah;
ALTER TABLE bast ADD COLUMN status_bast ENUM('Menunggu', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu' AFTER id_user_terima;
ALTER TABLE bast ADD COLUMN tgl_approve_serah DATETIME NULL AFTER tgl_dibuat;
ALTER TABLE bast ADD COLUMN tgl_approve_terima DATETIME NULL AFTER tgl_approve_serah;
ALTER TABLE bast MODIFY COLUMN id_referensi INT NULL;

CREATE TABLE IF NOT EXISTS bast_detail (
    id_detail_bast INT PRIMARY KEY AUTO_INCREMENT,
    id_bast INT NOT NULL,
    id_aset INT NOT NULL,
    kondisi_aset_saat_ini VARCHAR(100),
    FOREIGN KEY (id_bast) REFERENCES bast(id_bast) ON DELETE CASCADE,
    FOREIGN KEY (id_aset) REFERENCES aset(id_aset) ON DELETE RESTRICT
);
