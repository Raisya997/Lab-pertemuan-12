CREATE DATABASE IF NOT EXISTS db_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mahasiswa;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    prodi VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO mahasiswa (nim, nama, prodi, email) VALUES
('23010001', 'Andi Saputra', 'Pendidikan Teknologi Informasi', 'andi@example.com'),
('23010002', 'Siti Rahma', 'Pendidikan Teknologi Informasi', 'siti@example.com');
