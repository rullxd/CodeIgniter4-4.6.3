-- ============================================
-- DATABASE SISTEM MANAJEMEN GUDANG PERCETAKAN
-- Created: January 12, 2026
-- Version: 2.0 - Comprehensive System
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS gudang_percetakan;
USE gudang_percetakan;

-- ============================================
-- 1. TABEL STAFF GUDANG
-- ============================================
CREATE TABLE IF NOT EXISTS staff_gudang (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    shift ENUM('Pagi', 'Siang', 'Malam') DEFAULT 'Pagi',
    status ENUM('Aktif', 'Non-Aktif', 'Cuti') DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nip (nip),
    INDEX idx_jabatan (jabatan),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. TABEL MESIN PERCETAKAN
-- ============================================
CREATE TABLE IF NOT EXISTS mesin_percetakan (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_mesin VARCHAR(30) NOT NULL UNIQUE,
    nama_mesin VARCHAR(100) NOT NULL,
    tipe VARCHAR(50) NOT NULL,
    tahun_pembelian YEAR,
    kapasitas VARCHAR(50),
    kondisi ENUM('Baik', 'Cukup', 'Rusak', 'Non-Aktif') DEFAULT 'Baik',
    lokasi VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode (kode_mesin),
    INDEX idx_kondisi (kondisi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. TABEL MAINTENANCE MESIN
-- ============================================
CREATE TABLE IF NOT EXISTS maintenance_mesin (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    mesin_id INT(11) UNSIGNED NOT NULL,
    tanggal_maintenance DATE NOT NULL,
    jenis VARCHAR(50),
    deskripsi TEXT,
    biaya DECIMAL(12,2),
    teknisi VARCHAR(100),
    status ENUM('Selesai', 'Dalam Proses', 'Menunggu') DEFAULT 'Selesai',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mesin_id) REFERENCES mesin_percetakan(id) ON DELETE CASCADE,
    INDEX idx_mesin (mesin_id),
    INDEX idx_tanggal (tanggal_maintenance)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. TABEL BAHAN BAKU/INVENTORI
-- ============================================
CREATE TABLE IF NOT EXISTS bahan_baku (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_bahan VARCHAR(30) NOT NULL UNIQUE,
    nama_bahan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    satuan VARCHAR(20),
    stok_awal INT(11) DEFAULT 0,
    stok_sekarang INT(11) DEFAULT 0,
    stok_minimum INT(11) DEFAULT 0,
    harga_satuan DECIMAL(12,2),
    supplier VARCHAR(100),
    status ENUM('Tersedia', 'Habis', 'Dipesan') DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kode (kode_bahan),
    INDEX idx_stok (stok_sekarang),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. TABEL TRANSAKSI STOK
-- ============================================
CREATE TABLE IF NOT EXISTS transaksi_stok (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bahan_id INT(11) UNSIGNED NOT NULL,
    tipe_transaksi ENUM('Masuk', 'Keluar', 'Penyesuaian') DEFAULT 'Masuk',
    jumlah INT(11) NOT NULL,
    keterangan VARCHAR(255),
    referensi VARCHAR(50),
    user_id INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bahan_id) REFERENCES bahan_baku(id) ON DELETE CASCADE,
    INDEX idx_bahan (bahan_id),
    INDEX idx_tipe (tipe_transaksi),
    INDEX idx_tanggal (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. TABEL JOB ORDER/PRODUKSI
-- ============================================
CREATE TABLE IF NOT EXISTS job_order (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_jo VARCHAR(30) NOT NULL UNIQUE,
    nama_pekerjaan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    klien VARCHAR(100),
    tipe_cetak VARCHAR(50),
    ukuran VARCHAR(50),
    jumlah_cetak INT(11),
    status ENUM('Menunggu', 'Sedang Proses', 'Finishing', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu',
    tgl_pemesanan DATE,
    tgl_deadline DATE,
    tgl_selesai DATE,
    mesin_id INT(11) UNSIGNED,
    staff_id INT(11) UNSIGNED,
    biaya_produksi DECIMAL(12,2),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (mesin_id) REFERENCES mesin_percetakan(id) ON DELETE SET NULL,
    FOREIGN KEY (staff_id) REFERENCES staff_gudang(id) ON DELETE SET NULL,
    INDEX idx_nomor (nomor_jo),
    INDEX idx_status (status),
    INDEX idx_deadline (tgl_deadline)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. TABEL DETAIL JOB ORDER (Bahan yang digunakan)
-- ============================================
CREATE TABLE IF NOT EXISTS detail_job_order (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_order_id INT(11) UNSIGNED NOT NULL,
    bahan_id INT(11) UNSIGNED NOT NULL,
    jumlah_digunakan INT(11),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_order_id) REFERENCES job_order(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_id) REFERENCES bahan_baku(id) ON DELETE RESTRICT,
    INDEX idx_job (job_order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. TABEL PENGIRIMAN
-- ============================================
CREATE TABLE IF NOT EXISTS pengiriman (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_pengiriman VARCHAR(30) NOT NULL UNIQUE,
    job_order_id INT(11) UNSIGNED NOT NULL,
    tgl_pengiriman DATE NOT NULL,
    alamat_tujuan TEXT,
    kurir VARCHAR(50),
    no_kendaraan VARCHAR(20),
    driver_nama VARCHAR(100),
    driver_telepon VARCHAR(20),
    status ENUM('Menunggu', 'Dalam Pengiriman', 'Terima Sebagian', 'Terima Penuh', 'Kembali') DEFAULT 'Menunggu',
    tgl_terima DATE,
    penerima_nama VARCHAR(100),
    catatan_pengiriman TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (job_order_id) REFERENCES job_order(id) ON DELETE RESTRICT,
    INDEX idx_nomor (nomor_pengiriman),
    INDEX idx_jo (job_order_id),
    INDEX idx_status (status),
    INDEX idx_tgl (tgl_pengiriman)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. TABEL USERS (LOGIN)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    role ENUM('Admin', 'Manager', 'Staff', 'Viewer') DEFAULT 'Staff',
    status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 10. TABEL LOG AKTIVITAS
-- ============================================
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11),
    modul VARCHAR(50),
    aksi VARCHAR(100),
    deskripsi TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id),
    INDEX idx_modul (modul),
    INDEX idx_tanggal (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DATA SAMPLE
-- ============================================

-- Data Staff Gudang
INSERT INTO staff_gudang (nip, nama_lengkap, jabatan, no_telepon, alamat, shift, status) VALUES
('STF001', 'Budi Santoso', 'Supervisor Gudang', '081234567890', 'Jl. Merdeka No. 123, Jakarta', 'Pagi', 'Aktif'),
('STF002', 'Siti Nurhaliza', 'Admin Gudang', '081234567891', 'Jl. Sudirman No. 45, Jakarta', 'Pagi', 'Aktif'),
('STF003', 'Ahmad Fauzi', 'Operator Mesin Cetak', '081234567892', 'Jl. Gatot Subroto No. 67, Jakarta', 'Siang', 'Aktif'),
('STF004', 'Dewi Lestari', 'Quality Control', '081234567893', 'Jl. Thamrin No. 89, Jakarta', 'Pagi', 'Aktif'),
('STF005', 'Eko Prasetyo', 'Staff Packing', '081234567894', 'Jl. Kebon Jeruk No. 12, Jakarta', 'Siang', 'Aktif');

-- Data Mesin Percetakan
INSERT INTO mesin_percetakan (kode_mesin, nama_mesin, tipe, tahun_pembelian, kapasitas, kondisi, lokasi, keterangan) VALUES
('M001', 'Mesin Offset Heidelberg', 'Offset 2 Warna', 2018, '70x100cm', 'Baik', 'Area A', 'Mesin utama cetak offset'),
('M002', 'Mesin Digital Xerox', 'Digital Color', 2020, 'A4-A3', 'Baik', 'Area B', 'Mesin cetak digital warna'),
('M003', 'Mesin Lipat Otomatis', 'Folder', 2019, 'Lebar 60cm', 'Cukup', 'Area C', 'Untuk finishing'),
('M004', 'Mesin Potong Guillotine', 'Cutter', 2017, '65cm', 'Baik', 'Area D', 'Pemotongan kertas');

-- Data Bahan Baku
INSERT INTO bahan_baku (kode_bahan, nama_bahan, deskripsi, satuan, stok_awal, stok_sekarang, stok_minimum, harga_satuan, supplier, status) VALUES
('BHN001', 'Kertas A4 80gr', 'Kertas HVS putih 80 gram', 'Rim', 100, 85, 20, 50000, 'PT Paper Indo', 'Tersedia'),
('BHN002', 'Kertas A3 150gr', 'Kertas Art 150 gram', 'Rim', 50, 35, 10, 150000, 'PT Paper Indo', 'Tersedia'),
('BHN003', 'Tinta Hitam Offset', 'Tinta offset hitam premium', 'Kg', 20, 15, 5, 200000, 'PT Tinta Jaya', 'Tersedia'),
('BHN004', 'Tinta Warna CMYK', 'Set tinta warna (C,M,Y,K)', 'Set', 10, 6, 2, 500000, 'PT Tinta Jaya', 'Tersedia'),
('BHN005', 'Plastik Laminating', 'Plastik laminating gloss A4', 'Lembar', 1000, 800, 200, 2000, 'PT Plastik Pack', 'Tersedia');

-- Data Users
INSERT INTO users (username, email, password_hash, nama_lengkap, role, status) VALUES
('admin', 'admin@gudang.com', '$2y$10$8Y7a9X2B5vJ6K3mN8pL1wOuR4cQ7tE5fG2dH9jI3kB6lM5nO2sP1p', 'Administrator', 'Admin', 'Aktif'),
('manager', 'manager@gudang.com', '$2y$10$8Y7a9X2B5vJ6K3mN8pL1wOuR4cQ7tE5fG2dH9jI3kB6lM5nO2sP1p', 'Manager Gudang', 'Manager', 'Aktif'),
('staff', 'staff@gudang.com', '$2y$10$8Y7a9X2B5vJ6K3mN8pL1wOuR4cQ7tE5fG2dH9jI3kB6lM5nO2sP1p', 'Staff Gudang', 'Staff', 'Aktif');

-- Data Job Order
INSERT INTO job_order (nomor_jo, nama_pekerjaan, deskripsi, klien, tipe_cetak, ukuran, jumlah_cetak, status, tgl_pemesanan, tgl_deadline, mesin_id, staff_id, biaya_produksi) VALUES
('JO-2026-001', 'Cetak Brosur A4', 'Brosur promosi produk', 'PT ABC Corp', 'Offset', 'A4', 5000, 'Selesai', '2026-01-01', '2026-01-05', 1, 1, 2500000),
('JO-2026-002', 'Cetak Label Produk', 'Label kemasan produk', 'PT XYZ Industri', 'Digital', 'A5', 10000, 'Sedang Proses', '2026-01-05', '2026-01-12', 2, 3, 1500000),
('JO-2026-003', 'Cetak Invoice Custom', 'Blok invoice dengan nomor urut', 'Bank Indonesia', 'Offset', '10x20cm', 20000, 'Menunggu', '2026-01-10', '2026-01-20', 1, 1, 5000000);

-- ============================================
-- VIEW UNTUK LAPORAN
-- ============================================

-- View Staff Aktif
CREATE VIEW v_staff_aktif AS
SELECT 
    id, nip, nama_lengkap, jabatan, no_telepon, shift,
    DATE_FORMAT(created_at, '%d/%m/%Y') as tanggal_bergabung
FROM staff_gudang
WHERE status = 'Aktif'
ORDER BY nama_lengkap ASC;

-- View Stok Bahan Rendah
CREATE VIEW v_stok_rendah AS
SELECT 
    id, kode_bahan, nama_bahan, satuan,
    stok_sekarang, stok_minimum,
    (stok_minimum - stok_sekarang) as kekurangan
FROM bahan_baku
WHERE stok_sekarang <= stok_minimum AND status != 'Habis'
ORDER BY kekurangan DESC;

-- View Job Order Status
CREATE VIEW v_job_order_summary AS
SELECT 
    status,
    COUNT(*) as jumlah,
    ROUND(AVG(biaya_produksi), 2) as rata_biaya
FROM job_order
GROUP BY status;

-- View Mesin Maintenance Schedule
CREATE VIEW v_mesin_schedule AS
SELECT 
    m.kode_mesin, m.nama_mesin, m.kondisi,
    MAX(mt.tanggal_maintenance) as maintenance_terakhir,
    DATEDIFF(CURDATE(), MAX(mt.tanggal_maintenance)) as hari_sejak_maintenance
FROM mesin_percetakan m
LEFT JOIN maintenance_mesin mt ON m.id = mt.mesin_id
GROUP BY m.id
ORDER BY hari_sejak_maintenance DESC;

-- ============================================
-- SELESAI - SCHEMA READY FOR USE
-- ============================================
