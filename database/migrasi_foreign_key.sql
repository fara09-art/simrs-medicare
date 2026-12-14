-- Migrasi constraint foreign key SIMRS MediCare (Bab 5).
-- Jalankan SETELAH migrasi_pendalaman.sql. Bila gagal karena data yatim,
-- bersihkan dulu baris yang pasien_id/kunjungan_id-nya tidak ada di tabel induk
-- (atau set NULL), lalu jalankan ulang. Abaikan error bila constraint sudah ada.

ALTER TABLE kunjungan ADD CONSTRAINT fk_kunjungan_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE kunjungan ADD CONSTRAINT fk_kunjungan_poli
  FOREIGN KEY (poli_id) REFERENCES poli(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE kunjungan ADD CONSTRAINT fk_kunjungan_dokter
  FOREIGN KEY (dokter_id) REFERENCES dokter(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE tagihan ADD CONSTRAINT fk_tagihan_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE tagihan_detail ADD CONSTRAINT fk_detail_tagihan
  FOREIGN KEY (tagihan_id) REFERENCES tagihan(id) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE pembayaran ADD CONSTRAINT fk_pembayaran_tagihan
  FOREIGN KEY (tagihan_id) REFERENCES tagihan(id) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE rawat_inap ADD CONSTRAINT fk_rawatinap_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE rekam_medis ADD CONSTRAINT fk_rekammedis_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE lab_order ADD CONSTRAINT fk_lab_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE radiologi_order ADD CONSTRAINT fk_radiologi_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE operasi_jadwal ADD CONSTRAINT fk_operasi_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE gizi_order ADD CONSTRAINT fk_gizi_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE bank_darah ADD CONSTRAINT fk_bankdarah_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE igd_kunjungan ADD CONSTRAINT fk_igd_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE cppt ADD CONSTRAINT fk_cppt_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE formulir_isian ADD CONSTRAINT fk_formulir_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE casemix ADD CONSTRAINT fk_casemix_pasien
  FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE SET NULL ON UPDATE CASCADE;
ALTER TABLE api_token ADD CONSTRAINT fk_apitoken_user
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE push_subscription ADD CONSTRAINT fk_push_user
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE;
