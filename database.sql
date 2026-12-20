CREATE DATABASE IF NOT EXISTS db_klinik_hewan;
USE db_klinik_hewan;

-- 1. Tabel Petugas (Login)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Akun default: username = petugas1, password = HewanSehat2026! (bukan klinik123)
INSERT INTO users (username, password, nama_lengkap) VALUES
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas Klinik');
-- Catatan: Jika ingin login dengan password 'HewanSehat2026!', gunakan query update di bawah setelah ini:
UPDATE users SET password = MD5('HewanSehat2026!') WHERE username = 'petugas1';

-- 2. Tabel Pasien Hewan
CREATE TABLE hewan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_hewan VARCHAR(100) NOT NULL,
    jenis_hewan VARCHAR(50) NOT NULL,
    umur VARCHAR(50) NOT NULL,
    nama_pemilik VARCHAR(100) NOT NULL,
    no_hp_pemilik VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Kunjungan & Antrean (Tidak ada fitur hapus, hanya ubah status ke 'batal')
CREATE TABLE kunjungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hewan_id INT NOT NULL,
    keluhan_asli TEXT NOT NULL,
    ringkasan_ai TEXT NOT NULL,
    urgensi ENUM('rendah', 'sedang', 'darurat') NOT NULL DEFAULT 'rendah',
    status ENUM('menunggu', 'diperiksa', 'selesai', 'batal') NOT NULL DEFAULT 'menunggu',
    tanggal_kunjungan DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (hewan_id) REFERENCES hewan(id) ON DELETE CASCADE
);

-- Data contoh awal agar saat dibuka langsung terlihat
INSERT INTO hewan (nama_hewan, jenis_hewan, umur, nama_pemilik, no_hp_pemilik) VALUES
('Bilo', 'Kucing', '2 tahun', 'Rina Sari', '081234567890'),
('Mochi', 'Kelinci', '1 tahun', 'Budi Santoso', '082198765432'),
('Max', 'Anjing', '3 tahun', 'Andi Wijaya', '085711223344');

INSERT INTO kunjungan (hewan_id, keluhan_asli, ringkasan_ai, urgensi, status) VALUES
(1, 'Mau potong kuku rutin dan cek telinga', 'Perawatan rutin potong kuku dan pemeriksaan telinga.', 'rendah', 'menunggu'),
(2, 'Nafsu makan berkurang sejak kemarin sore', 'Penurunan nafsu makan sejak kemarin sore.', 'sedang', 'menunggu'),
(3, 'Tiba-tiba kejang dan lemas tidak bisa berdiri sejak 15 menit lalu', 'Hewan mengalami kejang akut dan lemas ekstrem sejak 15 menit lalu.', 'darurat', 'menunggu');