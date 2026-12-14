# SIMRS MediCare - CodeIgniter 3 & MySQL

Implementasi lengkap tutorial *Membangun SIM Rumah Sakit dengan
CodeIgniter 3 & MySQL* (52 bab): login & hak akses, master data (termasuk
penjamin, tindakan, ICD-10), data pasien + nomor rekam medis, pendaftaran &
antrian, rawat jalan (SOAP + e-resep), rawat inap, CPPT, laboratorium,
farmasi FEFO, kasir & billing + kwitansi, dashboard Chart.js, laporan
CSV/Excel, audit log, caching, REST API, pengaturan & backup, IGD/triase,
radiologi, kamar operasi, gizi, gudang & pengadaan, kepegawaian &
presensi, jasa medis, akuntansi, portal pasien (booking + QR check-in),
kios antrian loket, notifikasi, formulir dinamis, bridging BPJS,
integrasi SATUSEHAT FHIR, realtime SSE, PWA, laporan RL Kemenkes &
indikator mutu, rekam medis & casemix, data mart eksekutif, keamanan
lanjutan (2FA TOTP, rate limiting, blind index NIK, header keamanan),
pengujian otomatis + GitHub Actions, bank darah, serta dokumentasi
ketersediaan tinggi dan migrasi data (folder `docs/`).

Catatan integrasi: pengiriman sungguhan ke BPJS/SATUSEHAT dan
email/WhatsApp membutuhkan kredensial resmi fasilitas kesehatan;
aplikasi mengelola antrian, payload, dan statusnya (lihat
`docs/INTEGRASI.md`).

## Cara menjalankan di XAMPP/Laragon

1. Salin folder `simrs-medicare` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, import `database/simrs_medicare.sql`
   (database `simrs_medicare` dibuat otomatis oleh file SQL).
4. Jika user/password MySQL bukan `root`/kosong, ubah di
   `application/config/database.php`.
5. Buka http://localhost/simrs-medicare

## Akun awal

| Username | Password | Role |
|---|---|---|
| admin | admin123 | admin |
| pendaftaran | daftar123 | pendaftaran |
| dokter | dokter123 | dokter |
| kasir | kasir123 | kasir |

Akun awal ini hanya untuk mencoba di komputer lokal. Sebelum aplikasi
dipublikasikan ke internet:

1. Login sebagai `admin`, buka **Master Data > Pengguna & Hak Akses**,
   buat akun admin baru dengan username dan password kuat (minimal 8 karakter).
2. Keluar, lalu login memakai akun admin baru tersebut.
3. Di tabel pengguna, **reset password** atau **nonaktifkan** akun bawaan
   (`admin`, `pendaftaran`, `dokter`, `kasir`). Akun nonaktif tidak dapat login.
4. Setiap pengguna dapat mengganti passwordnya sendiri lewat menu
   **Ganti Password** di kanan atas.
5. Hapus data pasien contoh, gunakan HTTPS, dan atur environment ke
   `production` pada `index.php`.

## Alur pemakaian

1. **Master Data**: isi poli, dokter, kamar, dan pengguna.
2. **Data Pasien**: daftarkan pasien, nomor RM dibuat otomatis, kartu pasien bisa dicetak.
3. **Pendaftaran**: pilih pasien/poli/dokter, nomor antrian dan tagihan awal dibuat otomatis.
4. **Rawat Jalan**: panggil antrian, isi pemeriksaan SOAP + diagnosa + e-resep.
5. **Farmasi**: kelola stok obat per batch, stok menipis ditandai kuning.
6. **Rawat Inap**: admisi ke kamar, saat pulang tagihan kamar dibuat otomatis.
7. **Kasir & Billing**: catat pembayaran, cetak kwitansi.
8. **Laporan**: ringkasan, ekspor CSV, audit log.

## Catatan

- PHP 7.4-8.2, MySQL 8/MariaDB. Framework CodeIgniter 3.1.13 disertakan.
- Password tersimpan sebagai hash bcrypt, form dilindungi CSRF token.
- Database yang sudah berjalan cukup mengimpor
  `database/migrasi_modul_lanjutan.sql` untuk menambah tabel modul
  lanjutan tanpa menghapus data lama.
- Pengujian: `php tests/test_simrs.php` (juga berjalan di GitHub Actions).
- Teruji otomatis 84/84 skenario pada PHP 8.3: login, seluruh menu inti
  dan 21 modul lanjutan (tampil + simpan data), portal pasien, kios,
  REST API, ETL data mart, ekspor Excel/RL, backup, health check, SSE,
  PWA, login 2FA TOTP, billing otomatis modul klinis, triase ESI/MST/FEFO, jurnal otomatis, kwitansi PDF, dan ekspor XLSX asli. Tes unit: `php tests/test_simrs.php`.
