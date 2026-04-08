-- ============================================
-- DATABASE: Sistem Absensi Siswa
-- ============================================

CREATE DATABASE IF NOT EXISTS absensi_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE absensi_db;

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel Absensi
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status_hadir ENUM('Hadir', 'Tidak Hadir') NOT NULL DEFAULT 'Hadir',
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data Contoh Siswa
INSERT INTO siswa (nama, kelas) VALUES
('Ahmad Fauzi', 'X-A'),
('Budi Santoso', 'X-A'),
('Citra Dewi', 'X-B'),
('Dina Rahayu', 'X-B'),
('Eko Prasetyo', 'XI-A'),
('Fitri Wahyuni', 'XI-A'),
('Gilang Permana', 'XI-B'),
('Hana Safitri', 'XII-A');
