-- =============================================
-- Personal Homepage - Database SQL
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS personal_homepage 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE personal_homepage;

-- Tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel level
CREATE TABLE IF NOT EXISTS level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel studies
CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(200) NOT NULL,
    ilevel INT,
    keterangan TEXT,
    tahun_lulus YEAR,
    foto_sekolah VARCHAR(255),
    FOREIGN KEY (ilevel) REFERENCES level(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data default users (password: admin123)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Data default level
INSERT INTO level (id, nama) VALUES 
(1, 'TK'),
(2, 'SD'),
(3, 'SMP'),
(4, 'SMA'),
(5, 'Perguruan Tinggi')
ON DUPLICATE KEY UPDATE nama=nama;

-- Contoh data studies (opsional)
INSERT INTO studies (nama, ilevel, keterangan, tahun_lulus) VALUES
('TK Pertiwi 01', 1, 'Taman kanak-kanak pertama saya', 2007),
('SDN 01 Contoh', 2, 'Sekolah dasar negeri di daerah rumah', 2013),
('SMP Negeri 2 Contoh', 3, 'Melanjutkan pendidikan menengah pertama', 2016),
('SMA Negeri 1 Contoh', 4, 'Jurusan IPA di SMA favorit', 2019),
('Universitas Contoh', 5, 'S1 Teknik Informatika, semester aktif', NULL);
