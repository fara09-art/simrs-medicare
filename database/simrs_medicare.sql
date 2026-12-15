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
-- Migrasi SIMRS MediCare: modul lanjutan sesuai tutorial (Bab 10,14,15,26-49)
-- Import file ini ke database yang SUDAH ada (phpMyAdmin > Import). Aman dijalankan ulang.

-- Master Penjamin (Bab 10)
CREATE TABLE IF NOT EXISTS penjamin (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(255) NULL, nama VARCHAR(255) NULL, jenis VARCHAR(100) NULL, kontak VARCHAR(255) NULL, keterangan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO penjamin (kode, nama, jenis, kontak, keterangan, status, created_at) SELECT 'BPJS', 'BPJS Kesehatan', 'BPJS', '1500400', 'Penjamin JKN', 'Aktif', NOW() WHERE NOT EXISTS (SELECT 1 FROM penjamin);

-- Master Tindakan (Bab 10)
CREATE TABLE IF NOT EXISTS tindakan (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(255) NULL, nama VARCHAR(255) NULL, kelompok VARCHAR(255) NULL, tarif DECIMAL(15,2) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO tindakan (kode, nama, kelompok, tarif, status, created_at) SELECT 'TDK001', 'Konsultasi dokter umum', 'Rawat Jalan', 75000, 'Aktif', NOW() WHERE NOT EXISTS (SELECT 1 FROM tindakan);

-- Master ICD-10 (Bab 10/43)
CREATE TABLE IF NOT EXISTS icd10 (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(255) NULL, nama VARCHAR(255) NULL, kelompok VARCHAR(255) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO icd10 (kode, nama, kelompok, status, created_at) SELECT 'J06.9', 'Infeksi saluran pernapasan atas akut', 'Pernapasan', 'Aktif', NOW() WHERE NOT EXISTS (SELECT 1 FROM icd10);

-- Laboratorium (Bab 15)
CREATE TABLE IF NOT EXISTS lab_order (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, pemeriksaan VARCHAR(255) NULL, dokter VARCHAR(255) NULL, hasil TEXT NULL, nilai_rujukan VARCHAR(255) NULL, satuan VARCHAR(255) NULL, keterangan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO lab_order (pasien, pemeriksaan, dokter, hasil, nilai_rujukan, satuan, status, created_at) SELECT 'Budi Hartono / RM202612130001', 'Darah lengkap', 'dr. Andi Pratama', 'Hb 13,5', '13-17', 'g/dL', 'Selesai', NOW() WHERE NOT EXISTS (SELECT 1 FROM lab_order);

-- IGD & Triase (Bab 26)
CREATE TABLE IF NOT EXISTS igd_kunjungan (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, keluhan TEXT NULL, level_triase VARCHAR(100) NULL, tanda_vital VARCHAR(255) NULL, disposisi VARCHAR(255) NULL, catatan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO igd_kunjungan (pasien, keluhan, level_triase, tanda_vital, disposisi, status, created_at) SELECT 'Pasien contoh IGD', 'Nyeri dada', '2 - Emergent', 'TD 130/80, Nadi 98, SpO2 97%', 'Observasi', 'Observasi', NOW() WHERE NOT EXISTS (SELECT 1 FROM igd_kunjungan);

-- Radiologi (Bab 27)
CREATE TABLE IF NOT EXISTS radiologi_order (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, pemeriksaan VARCHAR(255) NULL, dokter VARCHAR(255) NULL, hasil TEXT NULL, kesan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO radiologi_order (pasien, pemeriksaan, dokter, hasil, kesan, status, created_at) SELECT 'Ani Lestari', 'Foto thorax PA', 'dr. Andi Pratama', 'Cor dan pulmo dalam batas normal', 'Normal', 'Selesai', NOW() WHERE NOT EXISTS (SELECT 1 FROM radiologi_order);

-- Kamar Operasi (Bab 28)
CREATE TABLE IF NOT EXISTS operasi_jadwal (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, tindakan VARCHAR(255) NULL, dokter VARCHAR(255) NULL, ruang VARCHAR(255) NULL, jadwal DATETIME NULL, checklist TEXT NULL, laporan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO operasi_jadwal (pasien, tindakan, dokter, ruang, jadwal, checklist, status, created_at) SELECT 'Pasien contoh', 'Apendektomi', 'dr. Bedah', 'OK 1', '2026-12-14 08:00', 'Sign in, time out, sign out lengkap', 'Terjadwal', NOW() WHERE NOT EXISTS (SELECT 1 FROM operasi_jadwal);

-- Instalasi Gizi (Bab 29)
CREATE TABLE IF NOT EXISTS gizi_order (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, skor_mst DECIMAL(15,2) NULL, diet VARCHAR(255) NULL, kelas_rawat VARCHAR(255) NULL, sisa_makanan VARCHAR(255) NULL, catatan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO gizi_order (pasien, skor_mst, diet, kelas_rawat, status, created_at) SELECT 'Budi Hartono', 1, 'Diet lunak rendah garam', 'Kelas 1', 'Produksi', NOW() WHERE NOT EXISTS (SELECT 1 FROM gizi_order);

-- Gudang & Pengadaan (Bab 30)
CREATE TABLE IF NOT EXISTS purchase_order (id INT AUTO_INCREMENT PRIMARY KEY, supplier VARCHAR(255) NULL, barang VARCHAR(255) NULL, jumlah DECIMAL(15,2) NULL, satuan VARCHAR(255) NULL, harga_satuan DECIMAL(15,2) NULL, depo_tujuan VARCHAR(255) NULL, catatan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO purchase_order (supplier, barang, jumlah, satuan, harga_satuan, depo_tujuan, status, created_at) SELECT 'PT Farma Contoh', 'Paracetamol 500 mg', 1000, 'tablet', 800, 'Depo Farmasi', 'Dipesan', NOW() WHERE NOT EXISTS (SELECT 1 FROM purchase_order);

-- Kepegawaian & Presensi (Bab 31)
CREATE TABLE IF NOT EXISTS pegawai (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(255) NULL, jabatan VARCHAR(255) NULL, unit VARCHAR(255) NULL, no_str VARCHAR(255) NULL, masa_berlaku_str DATE NULL, jadwal_dinas VARCHAR(255) NULL, presensi VARCHAR(100) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO pegawai (nama, jabatan, unit, no_str, masa_berlaku_str, jadwal_dinas, presensi, status, created_at) SELECT 'dr. Andi Pratama', 'Dokter Umum', 'Poli Umum', 'STR-CONTOH-001', '2028-12-31', 'Senin-Jumat pagi', 'Hadir', 'Aktif', NOW() WHERE NOT EXISTS (SELECT 1 FROM pegawai);

-- Jasa Medis (Bab 32)
CREATE TABLE IF NOT EXISTS jasa_medis (id INT AUTO_INCREMENT PRIMARY KEY, dokter VARCHAR(255) NULL, periode VARCHAR(255) NULL, tindakan VARCHAR(255) NULL, jumlah_layanan DECIMAL(15,2) NULL, tarif DECIMAL(15,2) NULL, persentase DECIMAL(15,2) NULL, total_jasa DECIMAL(15,2) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO jasa_medis (dokter, periode, tindakan, jumlah_layanan, tarif, persentase, total_jasa, status, created_at) SELECT 'dr. Andi Pratama', '2026-12', 'Konsultasi', 20, 75000, 40, 600000, 'Dihitung', NOW() WHERE NOT EXISTS (SELECT 1 FROM jasa_medis);

-- Akuntansi & Jurnal (Bab 33)
CREATE TABLE IF NOT EXISTS jurnal (id INT AUTO_INCREMENT PRIMARY KEY, tanggal DATE NULL, akun_debit VARCHAR(255) NULL, akun_kredit VARCHAR(255) NULL, jumlah DECIMAL(15,2) NULL, keterangan TEXT NULL, penjamin VARCHAR(255) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO jurnal (tanggal, akun_debit, akun_kredit, jumlah, keterangan, status, created_at) SELECT '2026-12-13', 'Kas', 'Pendapatan Rawat Jalan', 100000, 'Penerimaan kasir contoh', 'Posting', NOW() WHERE NOT EXISTS (SELECT 1 FROM jurnal);

-- Booking Portal Pasien (Bab 34)
CREATE TABLE IF NOT EXISTS portal_booking (id INT AUTO_INCREMENT PRIMARY KEY, no_rm VARCHAR(255) NULL, pasien VARCHAR(255) NULL, poli VARCHAR(255) NULL, dokter VARCHAR(255) NULL, tanggal DATE NULL, kode_checkin VARCHAR(255) NULL, telepon VARCHAR(255) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO portal_booking (no_rm, pasien, poli, dokter, tanggal, kode_checkin, status, created_at) SELECT 'RM202612130001', 'Budi Hartono', 'Poli Umum', 'dr. Andi Pratama', '2026-12-14', 'QR-CONTOH01', 'Booking', NOW() WHERE NOT EXISTS (SELECT 1 FROM portal_booking);

-- Kios & Antrian Loket (Bab 35)
CREATE TABLE IF NOT EXISTS antrian_loket (id INT AUTO_INCREMENT PRIMARY KEY, nomor VARCHAR(255) NULL, layanan VARCHAR(255) NULL, pasien VARCHAR(255) NULL, loket VARCHAR(255) NULL, waktu_ambil DATETIME NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO antrian_loket (nomor, layanan, pasien, loket, status, created_at) SELECT 'A-001', 'Pendaftaran', 'Budi Hartono', 'Loket 1', 'Menunggu', NOW() WHERE NOT EXISTS (SELECT 1 FROM antrian_loket);

-- Notifikasi (Bab 36)
CREATE TABLE IF NOT EXISTS notifikasi (id INT AUTO_INCREMENT PRIMARY KEY, kanal VARCHAR(100) NULL, tujuan VARCHAR(255) NULL, judul VARCHAR(255) NULL, pesan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO notifikasi (kanal, tujuan, judul, pesan, status, created_at) SELECT 'In-App', 'admin', 'Selamat datang', 'Modul notifikasi MediCare aktif.', 'Antrian', NOW() WHERE NOT EXISTS (SELECT 1 FROM notifikasi);

-- Formulir Dinamis (Bab 37)
CREATE TABLE IF NOT EXISTS formulir_isian (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, nama_formulir VARCHAR(255) NULL, isi TEXT NULL, skor DECIMAL(15,2) NULL, penanda_tangan VARCHAR(255) NULL, tanda_tangan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO formulir_isian (pasien, nama_formulir, isi, skor, penanda_tangan, status, created_at) SELECT 'Budi Hartono', 'Skala Risiko Jatuh Morse', 'Riwayat jatuh: tidak; diagnosis sekunder: ya', 25, 'Perawat contoh', 'Selesai', NOW() WHERE NOT EXISTS (SELECT 1 FROM formulir_isian);

-- Bridging BPJS (Bab 38)
CREATE TABLE IF NOT EXISTS bpjs_sep (id INT AUTO_INCREMENT PRIMARY KEY, no_kartu VARCHAR(255) NULL, pasien VARCHAR(255) NULL, no_rujukan VARCHAR(255) NULL, poli VARCHAR(255) NULL, no_sep VARCHAR(255) NULL, task_id VARCHAR(255) NULL, respons TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO bpjs_sep (no_kartu, pasien, no_rujukan, poli, no_sep, task_id, status, created_at) SELECT '0001234567890', 'Budi Hartono', 'RJK-CONTOH', 'Poli Umum', '', '1', 'Draft', NOW() WHERE NOT EXISTS (SELECT 1 FROM bpjs_sep);

-- Integrasi SATUSEHAT (Bab 39)
CREATE TABLE IF NOT EXISTS satusehat_antrian (id INT AUTO_INCREMENT PRIMARY KEY, resource VARCHAR(100) NULL, referensi VARCHAR(255) NULL, payload TEXT NULL, respons TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO satusehat_antrian (resource, referensi, payload, status, created_at) SELECT 'Patient', 'RM202612130001', '{"resourceType":"Patient"}', 'Antrian', NOW() WHERE NOT EXISTS (SELECT 1 FROM satusehat_antrian);

-- Rekam Medis & Casemix (Bab 43)
CREATE TABLE IF NOT EXISTS casemix (id INT AUTO_INCREMENT PRIMARY KEY, no_rm VARCHAR(255) NULL, pasien VARCHAR(255) NULL, diagnosa_icd VARCHAR(255) NULL, prosedur_icd VARCHAR(255) NULL, kelengkapan DECIMAL(15,2) NULL, tarif_rs DECIMAL(15,2) NULL, tarif_inacbg DECIMAL(15,2) NULL, tracer VARCHAR(255) NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO casemix (no_rm, pasien, diagnosa_icd, kelengkapan, tarif_rs, tarif_inacbg, status, created_at) SELECT 'RM202612130001', 'Budi Hartono', 'J06.9', 100, 150000, 180000, 'Lengkap', NOW() WHERE NOT EXISTS (SELECT 1 FROM casemix);

-- Bank Darah (Bab 49)
CREATE TABLE IF NOT EXISTS bank_darah (id INT AUTO_INCREMENT PRIMARY KEY, no_kantong VARCHAR(255) NULL, golongan VARCHAR(100) NULL, komponen VARCHAR(255) NULL, pasien VARCHAR(255) NULL, hasil_uji_silang VARCHAR(255) NULL, suhu_simpan DECIMAL(15,2) NULL, kedaluwarsa DATE NULL, catatan TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO bank_darah (no_kantong, golongan, komponen, suhu_simpan, kedaluwarsa, status, created_at) SELECT 'KD-CONTOH-001', 'O+', 'PRC', 4, '2027-01-15', 'Stok', NOW() WHERE NOT EXISTS (SELECT 1 FROM bank_darah);

-- CPPT Rawat Inap (Bab 14)
CREATE TABLE IF NOT EXISTS cppt (id INT AUTO_INCREMENT PRIMARY KEY, pasien VARCHAR(255) NULL, profesi VARCHAR(100) NULL, catatan TEXT NULL, instruksi TEXT NULL, status VARCHAR(50) NULL, created_at DATETIME NULL) ENGINE=InnoDB;
INSERT INTO cppt (pasien, profesi, catatan, instruksi, status, created_at) SELECT 'Budi Hartono', 'Dokter', 'Keadaan umum membaik.', 'Lanjutkan terapi.', 'Baru', NOW() WHERE NOT EXISTS (SELECT 1 FROM cppt);

-- Pendukung: pengaturan, event realtime, token API, percobaan login, 2FA, data mart
CREATE TABLE IF NOT EXISTS pengaturan (id INT AUTO_INCREMENT PRIMARY KEY, kunci VARCHAR(100) UNIQUE, nilai TEXT) ENGINE=InnoDB;
INSERT INTO pengaturan (kunci,nilai) SELECT 'nama_rs','RS MediCare' WHERE NOT EXISTS (SELECT 1 FROM pengaturan WHERE kunci='nama_rs');
INSERT INTO pengaturan (kunci,nilai) SELECT 'alamat_rs','Jl. Contoh No. 1' WHERE NOT EXISTS (SELECT 1 FROM pengaturan WHERE kunci='alamat_rs');
CREATE TABLE IF NOT EXISTS app_event (id INT AUTO_INCREMENT PRIMARY KEY, jenis VARCHAR(100), pesan VARCHAR(255), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS api_token (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, token VARCHAR(100) UNIQUE, created_at DATETIME, expired_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS login_attempt (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), ip VARCHAR(50), berhasil TINYINT DEFAULT 0, created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dm_kunjungan_harian (id INT AUTO_INCREMENT PRIMARY KEY, tanggal DATE UNIQUE, total_kunjungan INT DEFAULT 0, total_pasien INT DEFAULT 0, pendapatan DECIMAL(15,2) DEFAULT 0, updated_at DATETIME) ENGINE=InnoDB;


-- Kolom 2FA dan blind index NIK (abaikan error 'Duplicate column' bila sudah ada)
ALTER TABLE users ADD COLUMN totp_secret VARCHAR(64) NULL;
ALTER TABLE users ADD COLUMN totp_aktif TINYINT DEFAULT 0;
ALTER TABLE pasien ADD COLUMN nik_hash VARCHAR(64) NULL;
UPDATE pasien SET nik_hash = SHA2(nik,256) WHERE nik IS NOT NULL AND nik <> '';
CREATE INDEX idx_kunjungan_tanggal ON kunjungan (tanggal);
CREATE INDEX idx_tagihan_status ON tagihan (status);
CREATE INDEX idx_pasien_nik_hash ON pasien (nik_hash);

-- Migrasi pendalaman SIMRS MediCare tahap 2
-- Import ke database yang SUDAH ada. Menambah relasi pasien/kunjungan,
-- tarif untuk billing otomatis, tanda vital, dan tabel pendukung.
-- Abaikan error "Duplicate column" bila sebagian sudah ada.

ALTER TABLE lab_order ADD COLUMN pasien_id INT NULL;
ALTER TABLE lab_order ADD COLUMN kunjungan_id INT NULL;
ALTER TABLE lab_order ADD COLUMN tarif DECIMAL(15,2) DEFAULT 0;
ALTER TABLE lab_order ADD COLUMN tagihan_id INT NULL;
ALTER TABLE radiologi_order ADD COLUMN pasien_id INT NULL;
ALTER TABLE radiologi_order ADD COLUMN kunjungan_id INT NULL;
ALTER TABLE radiologi_order ADD COLUMN tarif DECIMAL(15,2) DEFAULT 0;
ALTER TABLE radiologi_order ADD COLUMN tagihan_id INT NULL;
ALTER TABLE operasi_jadwal ADD COLUMN pasien_id INT NULL;
ALTER TABLE operasi_jadwal ADD COLUMN kunjungan_id INT NULL;
ALTER TABLE operasi_jadwal ADD COLUMN tarif DECIMAL(15,2) DEFAULT 0;
ALTER TABLE operasi_jadwal ADD COLUMN tagihan_id INT NULL;
ALTER TABLE gizi_order ADD COLUMN pasien_id INT NULL;
ALTER TABLE gizi_order ADD COLUMN kunjungan_id INT NULL;
ALTER TABLE gizi_order ADD COLUMN tarif DECIMAL(15,2) DEFAULT 0;
ALTER TABLE gizi_order ADD COLUMN tagihan_id INT NULL;
ALTER TABLE gizi_order ADD COLUMN penurunan_bb VARCHAR(50) NULL;
ALTER TABLE gizi_order ADD COLUMN nafsu_makan VARCHAR(50) NULL;
ALTER TABLE bank_darah ADD COLUMN pasien_id INT NULL;
ALTER TABLE bank_darah ADD COLUMN kunjungan_id INT NULL;
ALTER TABLE bank_darah ADD COLUMN tarif DECIMAL(15,2) DEFAULT 0;
ALTER TABLE bank_darah ADD COLUMN tagihan_id INT NULL;
ALTER TABLE igd_kunjungan ADD COLUMN pasien_id INT NULL;
ALTER TABLE igd_kunjungan ADD COLUMN spo2 INT NULL;
ALTER TABLE igd_kunjungan ADD COLUMN nadi INT NULL;
ALTER TABLE igd_kunjungan ADD COLUMN suhu DECIMAL(4,1) NULL;
ALTER TABLE igd_kunjungan ADD COLUMN kesadaran VARCHAR(50) NULL;
ALTER TABLE cppt ADD COLUMN pasien_id INT NULL;
ALTER TABLE formulir_isian ADD COLUMN pasien_id INT NULL;
ALTER TABLE casemix ADD COLUMN pasien_id INT NULL;
ALTER TABLE jurnal ADD COLUMN jumlah_debit DECIMAL(15,2) DEFAULT 0;
ALTER TABLE jurnal ADD COLUMN jumlah_kredit DECIMAL(15,2) DEFAULT 0;
ALTER TABLE pegawai ADD COLUMN latitude VARCHAR(50) NULL;
ALTER TABLE pegawai ADD COLUMN longitude VARCHAR(50) NULL;
ALTER TABLE pegawai ADD COLUMN waktu_presensi DATETIME NULL;
ALTER TABLE portal_booking ADD COLUMN otp VARCHAR(10) NULL;

CREATE TABLE IF NOT EXISTS ci_sessions (
  id VARCHAR(128) PRIMARY KEY, ip_address VARCHAR(45), timestamp INT,
  data BLOB) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS push_subscription (
  id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, endpoint TEXT,
  p256dh VARCHAR(255), auth VARCHAR(255), created_at DATETIME) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dm_dim_waktu (
  tanggal DATE PRIMARY KEY, tahun INT, bulan INT, hari INT) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dm_dim_poli (
  poli_id INT PRIMARY KEY, nama_poli VARCHAR(100)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dm_dim_dokter (
  dokter_id INT PRIMARY KEY, nama_dokter VARCHAR(100)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS dm_fakta_kunjungan (
  id INT AUTO_INCREMENT PRIMARY KEY, tanggal DATE, poli_id INT,
  dokter_id INT, jumlah_kunjungan INT DEFAULT 0,
  pendapatan DECIMAL(15,2) DEFAULT 0) ENGINE=InnoDB;

CREATE INDEX idx_lab_pasien ON lab_order (pasien_id);
CREATE INDEX idx_radiologi_pasien ON radiologi_order (pasien_id);
CREATE INDEX idx_operasi_pasien ON operasi_jadwal (pasien_id);
CREATE INDEX idx_gizi_pasien ON gizi_order (pasien_id);
CREATE INDEX idx_bankdarah_pasien ON bank_darah (pasien_id);
CREATE INDEX idx_igd_pasien ON igd_kunjungan (pasien_id);
-- Kolom token lupa password SIMRS MediCare
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_expired DATETIME NULL;
