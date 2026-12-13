-- SIMRS MediCare - database MySQL/MariaDB
-- Import file ini di phpMyAdmin, atau: mysql -u root -p < simrs_medicare.sql
CREATE DATABASE IF NOT EXISTS simrs_medicare CHARACTER SET utf8mb4;
USE simrs_medicare;

CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), username VARCHAR(50) UNIQUE, password VARCHAR(255), role VARCHAR(30), aktif TINYINT DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS poli (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(10), nama VARCHAR(100)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dokter (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), poli_id INT, spesialisasi VARCHAR(100)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pasien (id INT AUTO_INCREMENT PRIMARY KEY, no_rm VARCHAR(30) UNIQUE, nama VARCHAR(100), nik VARCHAR(30), tanggal_lahir DATE, jenis_kelamin CHAR(1), golongan_darah VARCHAR(3), telepon VARCHAR(30), alamat TEXT, alergi VARCHAR(255), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS kunjungan (id INT AUTO_INCREMENT PRIMARY KEY, pasien_id INT, poli_id INT, dokter_id INT, tanggal DATE, no_antrian VARCHAR(20), keluhan TEXT, penjamin VARCHAR(50), status VARCHAR(30), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS rekam_medis (id INT AUTO_INCREMENT PRIMARY KEY, kunjungan_id INT, subjektif TEXT, objektif TEXT, diagnosa TEXT, tindakan TEXT, resep TEXT, created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS obat (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(30), nama VARCHAR(150), satuan VARCHAR(30), stok INT DEFAULT 0, harga DECIMAL(12,2) DEFAULT 0, no_batch VARCHAR(50), tanggal_kedaluwarsa DATE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS kamar (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), kelas VARCHAR(30), kapasitas INT DEFAULT 1, terisi INT DEFAULT 0, tarif DECIMAL(12,2) DEFAULT 0) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS rawat_inap (id INT AUTO_INCREMENT PRIMARY KEY, pasien_id INT, kamar_id INT, tanggal_masuk DATE, tanggal_keluar DATE, diagnosa TEXT, status VARCHAR(30)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tagihan (id INT AUTO_INCREMENT PRIMARY KEY, pasien_id INT, kunjungan_id INT NULL, total DECIMAL(12,2) DEFAULT 0, status VARCHAR(30), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS tagihan_detail (id INT AUTO_INCREMENT PRIMARY KEY, tagihan_id INT, deskripsi VARCHAR(255), jumlah INT, harga DECIMAL(12,2), subtotal DECIMAL(12,2)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pembayaran (id INT AUTO_INCREMENT PRIMARY KEY, tagihan_id INT, jumlah DECIMAL(12,2), metode VARCHAR(50), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS audit_log (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, aktivitas VARCHAR(255), created_at DATETIME) ENGINE=InnoDB;

INSERT INTO users (nama, username, password, role, aktif) VALUES ('Administrator', 'admin', '$2b$12$C9oFo6FFlunGn4LwhMjbaO.pSIR8vEN9Km7Bg8r7OumkzOZnF4lD2', 'admin', 1);
INSERT INTO users (nama, username, password, role, aktif) VALUES ('Petugas Pendaftaran', 'pendaftaran', '$2b$12$lV9DX/DgilnZGsgSbQg4x.y0vuhhvoU17TJWCq8qXezycMjx39cJ6', 'pendaftaran', 1);
INSERT INTO users (nama, username, password, role, aktif) VALUES ('Dokter Umum', 'dokter', '$2b$12$J6KnmfqPQehUjpBR8SKA6er9nYW1Ujblyzlf7lkTr6eHfO4YxSOdG', 'dokter', 1);
INSERT INTO users (nama, username, password, role, aktif) VALUES ('Kasir', 'kasir', '$2b$12$XV7YHbOOi0Q4uPz8LwjlLOhmKlS8ZBNhh9suF1mqto6QunwREk3BK', 'kasir', 1);
INSERT INTO poli (kode, nama) VALUES ('UMU', 'Poli Umum');
INSERT INTO poli (kode, nama) VALUES ('ANA', 'Poli Anak');
INSERT INTO poli (kode, nama) VALUES ('GIG', 'Poli Gigi');
INSERT INTO poli (kode, nama) VALUES ('PEN', 'Poli Penyakit Dalam');
INSERT INTO dokter (nama, poli_id, spesialisasi) VALUES ('dr. Andi Pratama', 1, 'Dokter Umum');
INSERT INTO dokter (nama, poli_id, spesialisasi) VALUES ('dr. Sari Dewi, Sp.A', 2, 'Spesialis Anak');
INSERT INTO dokter (nama, poli_id, spesialisasi) VALUES ('drg. Budi Santoso', 3, 'Dokter Gigi');
INSERT INTO dokter (nama, poli_id, spesialisasi) VALUES ('dr. Maya Putri, Sp.PD', 4, 'Penyakit Dalam');
INSERT INTO pasien (no_rm, nama, nik, tanggal_lahir, jenis_kelamin, golongan_darah, telepon, alamat, alergi, created_at) VALUES ('RM202612130001', 'Budi Hartono', '3201010101900001', '1990-01-01', 'L', 'O', '081234567890', 'Jl. Merdeka No. 1', 'Penisilin', '2026-12-13 08:00:00');
INSERT INTO pasien (no_rm, nama, nik, tanggal_lahir, jenis_kelamin, golongan_darah, telepon, alamat, alergi, created_at) VALUES ('RM202612130002', 'Ani Lestari', '3201010202950002', '1995-02-02', 'P', 'A', '081298765432', 'Jl. Sudirman No. 2', '', '2026-12-13 08:05:00');
INSERT INTO obat (kode, nama, satuan, stok, harga, no_batch, tanggal_kedaluwarsa) VALUES ('OBT001', 'Paracetamol 500 mg', 'tablet', 200, 1000, 'B2026-01', '2028-01-31');
INSERT INTO obat (kode, nama, satuan, stok, harga, no_batch, tanggal_kedaluwarsa) VALUES ('OBT002', 'Amoxicillin 500 mg', 'kapsul', 100, 2500, 'B2026-02', '2027-06-30');
INSERT INTO obat (kode, nama, satuan, stok, harga, no_batch, tanggal_kedaluwarsa) VALUES ('OBT003', 'Vitamin C 500 mg', 'tablet', 8, 1500, 'B2026-03', '2027-12-31');
INSERT INTO kamar (nama, kelas, kapasitas, terisi, tarif) VALUES ('Melati 1', 'Kelas 1', 2, 0, 350000);
INSERT INTO kamar (nama, kelas, kapasitas, terisi, tarif) VALUES ('Anggrek 1', 'VIP', 1, 0, 750000);
INSERT INTO kamar (nama, kelas, kapasitas, terisi, tarif) VALUES ('Mawar 1', 'Kelas 3', 6, 0, 150000);

-- Akun awal: admin/admin123, pendaftaran/daftar123, dokter/dokter123, kasir/kasir123
