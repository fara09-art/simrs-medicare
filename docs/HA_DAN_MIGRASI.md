# Ketersediaan Tinggi & Migrasi Data (Bab 47-48)

## Ketersediaan tinggi
- Target awal: RPO 24 jam (backup harian), RTO 4 jam.
- Backup database tersedia dari menu **Pengaturan, Cache & Backup**
  (download .sql). Simpan salinan mengikuti pola 3-2-1: 3 salinan,
  2 media berbeda, 1 di luar lokasi (offsite/cloud).
- Health check: `pengaturan/health` mengembalikan status aplikasi dan
  database dalam JSON untuk monitoring/uptime checker.
- Untuk skala produksi penuh: replikasi MySQL GTID (primary-replica),
  pemisahan baca/tulis di CodeIgniter, dua server aplikasi di belakang
  load balancer Nginx, failover database, dan monitoring dengan alarm.
  Infrastruktur ini membutuhkan server/VPS sendiri dan tidak tersedia di
  shared hosting gratis; aplikasi sudah siap dipindah ke sana karena
  konfigurasi database dan base_url berbasis environment.

## Migrasi data dari sistem lama
1. Audit sumber data (format, jumlah baris, kualitas).
2. Ekstraksi ke CSV dari sistem lama.
3. Pembersihan: samakan format tanggal, golongan darah, nomor telepon.
4. Deteksi duplikat pasien berdasarkan NIK (blind index `nik_hash`)
   dan kombinasi nama + tanggal lahir.
5. Muat ke tabel produksi lewat phpMyAdmin Import atau skrip CLI.
6. Rekonsiliasi: bandingkan jumlah pasien/kunjungan/tagihan sebelum
   dan sesudah migrasi.
7. Cut-over di luar jam layanan, dengan backup penuh sebelum mulai.
