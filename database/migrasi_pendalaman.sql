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
