CREATE DATABASE hairlab;

USE hairlab;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    rating INT,
    isi_komentar TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100),
    harga INT
);

INSERT INTO layanan (nama_layanan, harga) VALUES
('Hair Coloring',350000),
('Creambath',120000),
('Keratin',450000),
('Rebonding',500000),
('Hair Spa',150000),
('Hair Styling',200000);

CREATE TABLE reservasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    no_hp VARCHAR(20),
    layanan TEXT,
    tanggal DATE,
    jam VARCHAR(20),
    catatan TEXT,
    total_harga INT,
    metode_pembayaran VARCHAR(50),
    status_pembayaran VARCHAR(50)
);