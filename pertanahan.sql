CREATE DATABASE IF NOT EXISTS dinaspkpp;
USE dinaspkpp;

-- Tabel profil
CREATE TABLE profil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL
);

-- Contoh data
INSERT INTO profil (deskripsi, gambar) VALUES
('Bidang Pertanahan Dinas Perumahan Kawasan Permukiman dan Pertanahan Kabupaten Majalengka bertugas mengelola aset tanah pemerintah dan mendukung pembangunan PSU.', 'profil_awal.png');

-- Tabel sejarah
CREATE TABLE sejarah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT NULL
);

-- Contoh data
INSERT INTO sejarah (isi, gambar) VALUES
('Sejarah berdirinya bidang pertanahan memiliki peran penting dalam penataan dan pengelolaan aset tanah pemerintah daerah.', 'sejarah1.png');


--struktur organisasi
CREATE TABLE struktur_organisasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jabatan VARCHAR(255) NOT NULL,
    level INT DEFAULT 0,
    parent_id INT DEFAULT 0
);

-- Contoh data
INSERT INTO struktur_organisasi (jabatan, level, parent_id) VALUES
('KEPALA BIDANG PERTANAHAN DAN PSU', 1, 0),
('KEPALA SEKSI PERTANAHAN', 2, 1),
('Jabatan Pelaksana & Jabatan Fungsional', 3, 2);


--tabel capaian
CREATE TABLE capaian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    tahun YEAR NOT NULL,
    deskripsi TEXT NOT NULL,
    ikon VARCHAR(100) DEFAULT 'fas fa-trophy'
);

-- Contoh data
INSERT INTO capaian (judul, tahun, deskripsi, ikon) VALUES
('Pengadaan Tanah', 2020, '- Relokasi Desa Mekarmulya, Kec. Lemahsugih\n- Peluasan tanah TPA Heulet', 'fas fa-map'),
('Pengadaan Tanah', 2021, '- Jalan baru lingkar Wates Sangiang\n- SPAM Karayunan\n- Jalan akses Ciboer Pas\n- Mesjid Panyaweuyan dan Cipanten', 'fas fa-map');


--rencana kegiatan
CREATE TABLE rencana_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    tahun YEAR NOT NULL,
    deskripsi TEXT NOT NULL,
    ikon VARCHAR(100) DEFAULT 'fas fa-calendar'
);

-- Contoh data
INSERT INTO rencana_kegiatan (judul, tahun, deskripsi, ikon) VALUES
('Pertanahan', 2025, 'Sesuai OPD pengusulan tanah.', 'fas fa-landmark'),
('PSU', 2025, 'Tiga perumahan pertahun (Gunungsari Indah, RSS Sindangkasih, Munjul).', 'fas fa-building');


-- Layanan
CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    ikon VARCHAR(100) DEFAULT 'fas fa-cog'
);

-- Contoh data
INSERT INTO layanan (judul, deskripsi, ikon) VALUES
('Pengadaan Tanah', 'Pengadaan tanah adalah proses pemerintah mengambil tanah untuk kepentingan umum (seperti infrastruktur) dengan kompensasi adil', 'fas fa-ruler-combined'),
('PSU / Prasarana, Sarana, dan Utilitas Umum', 'Pengelolaan prasarana, sarana, dan utilitas umum di wilayah pertanahan untuk kepentingan masyarakat', 'fas fa-building');


-- tabel agenda
CREATE TABLE agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL
);

-- Contoh data
INSERT INTO agenda (tanggal, judul, deskripsi) VALUES
('2025-09-21', 'Sosialisasi Pendaftaran Tanah Sistematis Lengkap (PTSL)', 'Kegiatan sosialisasi kepada warga terkait pentingnya pendaftaran tanah dan proses PTSL yang sedang berjalan di kecamatan Majalengka.'),
('2025-09-25', 'Pelayanan Pertanahan Keliling', 'Tim pertanahan turun langsung ke desa-desa untuk memberikan layanan pengukuran, konsultasi, dan informasi pertanahan.'),
('2025-09-30', 'Rapat Koordinasi Internal', 'Pembahasan rencana kerja triwulan IV dan evaluasi program pertanahan di aula kantor Dinas Pertanahan.');


--tabel galeri
CREATE TABLE galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    gambar VARCHAR(255) NOT NULL
);

--contoh data
INSERT INTO galeri (judul, gambar) VALUES
('Survei persiapan pengadaan tanah RSUD Cideres', '1.jpg'),
('Pengadaan tanah SDN 3 Babakan Manjeti', '2.jpg'),
('Survey pengadaan TPS 3R Damar Majalengka', '3.jpg');


--kontak 
CREATE TABLE saran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


--user admin
CREATE TABLE IF NOT EXISTS user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(120) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama_user VARCHAR(100) NOT NULL
);


