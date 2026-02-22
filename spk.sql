-- ============================================
--  DATABASE SPK SAW - Pemilihan Jurusan
--  Politeknik Negeri Jember
-- ============================================

CREATE DATABASE IF NOT EXISTS db_spk_jurusan;
USE db_spk_jurusan;

-- ============================================
-- TABEL 1: Kriteria
-- ============================================
CREATE TABLE kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    bobot FLOAT NOT NULL,
    tipe ENUM('benefit', 'cost') NOT NULL
);

-- ============================================
-- TABEL 2: Jurusan (Alternatif)
-- ============================================
CREATE TABLE alternatif (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(150) NOT NULL,
    program_studi VARCHAR(100) NOT NULL
);

-- ============================================
-- TABEL 3: Penilaian
-- ============================================
CREATE TABLE penilaian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_jurusan INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai FLOAT NOT NULL,
    FOREIGN KEY (id_jurusan) REFERENCES alternatif(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE
);

-- ============================================
-- DATA AWAL: Kriteria
-- Skala nilai 1-100
-- ============================================
INSERT INTO kriteria (nama, bobot, tipe) VALUES
('Nilai Akademik (Rapor)', 0.5, 'benefit'),
('Minat & Bakat',          0.5, 'benefit');

-- ============================================
-- DATA AWAL: Jurusan di Politeknik Negeri Jember
-- ============================================
INSERT INTO alternatif (nama_jurusan, program_studi) VALUES
('Teknologi Informasi',         'D4 Teknik Informatika'),
('Teknik',                      'D4 Teknik Mesin'),
('Pertanian',                   'D4 Manajemen Agroindustri'),
('Bisnis',                      'D4 Akuntansi Sektor Publik');

-- ============================================
-- DATA AWAL: Penilaian Contoh
-- Kriteria: 1=Nilai Akademik, 2=Minat & Bakat
-- ============================================
INSERT INTO penilaian (id_jurusan, id_kriteria, nilai) VALUES
-- Teknologi Informasi
(1, 1, 85),  -- Nilai Akademik
(1, 2, 90),  -- Minat & Bakat

-- Teknik
(2, 1, 78),
(2, 2, 70),

-- Pertanian
(3, 1, 80),
(3, 2, 75),

-- Bisnis
(4, 1, 88),
(4, 2, 65);
