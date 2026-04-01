-- 1. Tabel Jabatan/Level Pegawai (Pengembangan dari Pengelola_Aset)
CREATE TABLE roles (
    id_role INT PRIMARY KEY AUTO_INCREMENT,
    nama_role VARCHAR(50) NOT NULL -- Contoh: Admin, Manager, Staff, Teknisi
);

-- 2. Tabel Pegawai
CREATE TABLE pegawai (
    id_pegawai INT PRIMARY KEY AUTO_INCREMENT,
    id_role INT,
    nama_lengkap VARCHAR(150) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender ENUM('L', 'P'),
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    alamat TEXT,
    no_hp VARCHAR(20),
    status_pegawai ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

-- 3. Tabel Kategori Aset
CREATE TABLE kategori_aset (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    kode_kategori VARCHAR(10) UNIQUE,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- 4. Tabel Lokasi Aset
CREATE TABLE lokasi_aset (
    id_lokasi INT PRIMARY KEY AUTO_INCREMENT,
    kode_lokasi VARCHAR(10) UNIQUE,
    nama_lokasi VARCHAR(100) NOT NULL,
    deskripsi TEXT
);

-- 5. Tabel Aset
CREATE TABLE aset (
    id_aset INT PRIMARY KEY AUTO_INCREMENT,
    kode_aset VARCHAR(50) UNIQUE NOT NULL,
    nama_aset VARCHAR(255) NOT NULL,
    id_kategori INT,
    id_lokasi INT,
    spesifikasi TEXT,
    img VARCHAR(255), -- Menyimpan path gambar (misal: /assets/img/laptop-01.jpg)
    status_aset ENUM('Tersedia', 'Dipinjam', 'Maintenance', 'Dihapuskan', 'Diserahkan') DEFAULT 'Tersedia',
    kondisi_aset ENUM('Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang/Dipindahkan') DEFAULT 'Baik',
    is_active BOOLEAN DEFAULT TRUE,
    harga_perolehan DECIMAL(15,2),
    tgl_perolehan DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori_aset(id_kategori),
    FOREIGN KEY (id_lokasi) REFERENCES lokasi_aset(id_lokasi)
);

-- 6. Transaksi Peminjaman (Header & Detail)
CREATE TABLE peminjaman (
    id_pinjam INT PRIMARY KEY AUTO_INCREMENT,
    id_pegawai_peminjam INT,
    id_pegawai_pemberi INT, -- Staf aset yang menyerahkan
    tgl_pinjam DATETIME NOT NULL,
    tgl_kembali_rencana DATETIME,
    status_peminjaman ENUM('Proses', 'Aktif', 'Kembali', 'Terlambat') DEFAULT 'Proses',
    catatan TEXT,
    FOREIGN KEY (id_pegawai_peminjam) REFERENCES pegawai(id_pegawai),
    FOREIGN KEY (id_pegawai_pemberi) REFERENCES pegawai(id_pegawai)
);

CREATE TABLE peminjaman_detail (
    id_detail_pinjam INT PRIMARY KEY AUTO_INCREMENT,
    id_pinjam INT,
    id_aset INT,
    tgl_kembali_aktual DATETIME NULL,
    kondisi_saat_kembali VARCHAR(100),
    FOREIGN KEY (id_pinjam) REFERENCES peminjaman(id_pinjam),
    FOREIGN KEY (id_aset) REFERENCES aset(id_aset)
);

-- 7. Transaksi Maintenance (Perbaikan)
CREATE TABLE maintenance_aset (
    id_maintenance INT PRIMARY KEY AUTO_INCREMENT,
    id_aset INT,
    id_pegawai_pj INT, -- Penanggung Jawab
    tgl_mulai DATE,
    tgl_selesai DATE,
    biaya DECIMAL(15,2) DEFAULT 0,
    keterangan_kerusakan TEXT,
    status_maintenance ENUM('Dalam Perbaikan', 'Selesai', 'Gagal') DEFAULT 'Dalam Perbaikan',
    FOREIGN KEY (id_aset) REFERENCES aset(id_aset),
    FOREIGN KEY (id_pegawai_pj) REFERENCES pegawai(id_pegawai)
);

-- 8. Transaksi Penghapusan (Disposal)
CREATE TABLE penghapusan_aset (
    id_hapus INT PRIMARY KEY AUTO_INCREMENT,
    no_bast_penghapusan VARCHAR(100) UNIQUE, -- Nomor referensi internal
    id_pegawai_eksekutor INT, -- Admin yang mengajukan
    id_pegawai_penyetuju INT NULL, -- Manajer yang menyetujui
    tgl_penghapusan DATETIME DEFAULT CURRENT_TIMESTAMP,
    alasan_umum TEXT, -- Misal: "Pembersihan Gudang Akhir Tahun"
    status_penghapusan ENUM('Pengajuan', 'Disetujui', 'Ditolak') DEFAULT 'Pengajuan',
    FOREIGN KEY (id_pegawai_eksekutor) REFERENCES pegawai(id_pegawai),
    FOREIGN KEY (id_pegawai_penyetuju) REFERENCES pegawai(id_pegawai)
);

CREATE TABLE penghapusan_detail (
    id_detail_hapus INT PRIMARY KEY AUTO_INCREMENT,
    id_hapus INT,
    id_aset INT,
    kondisi_akhir VARCHAR(100), -- Misal: "Rusak Total", "Hilang", "Dijual"
    catatan_detail TEXT, 
    FOREIGN KEY (id_hapus) REFERENCES penghapusan_aset(id_hapus) ON DELETE CASCADE,
    FOREIGN KEY (id_aset) REFERENCES aset(id_aset)
);

CREATE TABLE bast (
    id_bast INT PRIMARY KEY AUTO_INCREMENT,
    no_bast VARCHAR(100) UNIQUE NOT NULL, 
    tipe_bast ENUM('Peminjaman', 'Penghapusan', 'Penyerahan') NOT NULL,
    id_referensi INT NULL, 
    id_pegawai_petugas INT, 
    id_user_serah INT NULL,
    id_user_terima INT NULL,
    status_bast ENUM('Menunggu', 'Disetujui', 'Ditolak') DEFAULT 'Menunggu',
    tgl_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tgl_approve_serah DATETIME NULL,
    tgl_approve_terima DATETIME NULL,
    catatan_kondisi TEXT, 
    FOREIGN KEY (id_pegawai_petugas) REFERENCES pegawai(id_pegawai),
    FOREIGN KEY (id_user_serah) REFERENCES pegawai(id_pegawai),
    FOREIGN KEY (id_user_terima) REFERENCES pegawai(id_pegawai)
);

-- 10. Detail BAST - TABEL BARU
-- Perubahan: Tabel ini baru ditambahkan untuk menampung detail aset pada setiap BAST.
CREATE TABLE bast_detail (
    id_detail_bast INT PRIMARY KEY AUTO_INCREMENT,
    id_bast INT NOT NULL,
    id_aset INT NOT NULL,
    kondisi_aset_saat_ini VARCHAR(100),
    FOREIGN KEY (id_bast) REFERENCES bast(id_bast) ON DELETE CASCADE,
    FOREIGN KEY (id_aset) REFERENCES aset(id_aset) ON DELETE RESTRICT
);

-- Views 

-- View untuk melihat status aset secara real-time
CREATE OR REPLACE VIEW view_laporan_aset_lengkap AS
SELECT 
    a.id_aset,
    a.kode_aset,
    a.nama_aset,
    k.nama_kategori,
    l.nama_lokasi,
    a.status_aset,
    a.kondisi_aset,
    a.is_active,
    a.img AS foto_aset
FROM aset a
JOIN kategori_aset k ON a.id_kategori = k.id_kategori
JOIN lokasi_aset l ON a.id_lokasi = l.id_lokasi
WHERE a.is_active = TRUE;

CREATE OR REPLACE VIEW view_profil_pegawai AS
SELECT 
    p.id_pegawai,
    p.nama_lengkap,
    r.nama_role AS jabatan,
    p.username,
    p.email, -- Ini kolom baru yang ditambahkan
    p.no_hp,
    p.status_pegawai,
    p.gender,
    p.tempat_lahir,
    p.alamat,
    p.created_at
FROM pegawai p
JOIN roles r ON p.id_role = r.id_role;