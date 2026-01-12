-- ============================================
-- DATABASE MANAJEMEN STAF GUDANG PERCETAKAN
-- Created: January 8, 2026
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS gudang_percetakan;
USE gudang_percetakan;

-- Tabel staff_gudang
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

-- Insert data sample
INSERT INTO staff_gudang (nip, nama_lengkap, jabatan, no_telepon, alamat, shift, status) VALUES
('STF001', 'Budi Santoso', 'Supervisor Gudang', '081234567890', 'Jl. Merdeka No. 123, Jakarta Pusat', 'Pagi', 'Aktif'),
('STF002', 'Siti Nurhaliza', 'Admin Gudang', '081234567891', 'Jl. Sudirman No. 45, Jakarta Selatan', 'Pagi', 'Aktif'),
('STF003', 'Ahmad Fauzi', 'Operator Mesin Cetak', '081234567892', 'Jl. Gatot Subroto No. 67, Jakarta Barat', 'Siang', 'Aktif'),
('STF004', 'Dewi Lestari', 'Quality Control', '081234567893', 'Jl. Thamrin No. 89, Jakarta Pusat', 'Pagi', 'Aktif'),
('STF005', 'Eko Prasetyo', 'Staff Packing', '081234567894', 'Jl. Kebon Jeruk No. 12, Jakarta Barat', 'Siang', 'Aktif'),
('STF006', 'Fitri Handayani', 'Kasir', '081234567895', 'Jl. Mangga Dua No. 34, Jakarta Utara', 'Pagi', 'Aktif'),
('STF007', 'Gunawan Wijaya', 'Staff Finishing', '081234567896', 'Jl. Cikini No. 56, Jakarta Pusat', 'Malam', 'Aktif'),
('STF008', 'Heni Susanti', 'Staff Inventory', '081234567897', 'Jl. Kemang No. 78, Jakarta Selatan', 'Pagi', 'Aktif'),
('STF009', 'Irfan Hakim', 'Operator Mesin Potong', '081234567898', 'Jl. Cempaka Putih No. 90, Jakarta Pusat', 'Siang', 'Aktif'),
('STF010', 'Joko Susilo', 'Driver', '081234567899', 'Jl. Pasar Minggu No. 11, Jakarta Selatan', 'Pagi', 'Cuti');

-- Tabel log aktivitas (opsional untuk tracking)
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id INT(11) UNSIGNED NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES staff_gudang(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- View untuk laporan staff aktif
CREATE VIEW v_staff_aktif AS
SELECT 
    id,
    nip,
    nama_lengkap,
    jabatan,
    no_telepon,
    shift,
    DATE_FORMAT(created_at, '%d/%m/%Y') as tanggal_bergabung
FROM staff_gudang
WHERE status = 'Aktif'
ORDER BY nama_lengkap ASC;

-- ============================================
-- SELESAI
-- ============================================
