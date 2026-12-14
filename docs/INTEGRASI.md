# Integrasi BPJS & SATUSEHAT (Bab 38-39)

Modul **Bridging BPJS** dan **Integrasi SATUSEHAT** di aplikasi mengelola
antrian data (SEP, rujukan, antrean online Task ID, resource FHIR R4
Patient/Encounter/Condition/Observation/Procedure/MedicationRequest)
beserta payload dan status pengirimannya.

Pengiriman sungguhan ke server BPJS Kesehatan dan SATUSEHAT Kemenkes
membutuhkan kredensial resmi fasilitas kesehatan yang tidak dapat
disediakan dari aplikasi ini:

- BPJS: `cons_id`, `secret_key`, `user_key` VClaim & Antrean Online
  dari BPJS Kesehatan, plus kode PPK rumah sakit.
- SATUSEHAT: `client_id`, `client_secret`, dan Organization ID dari
  platform SATUSEHAT Kemenkes (OAuth2), serta ID IHS pasien/tenaga medis.

Library kliennya sudah tersedia: `Bpjs_client` (tanda tangan HMAC
cons-id/timestamp, peserta, rujukan, SEP, antrean online Task ID),
`Satusehat_client` (OAuth2 client credentials + kirim resource FHIR R4
+ pembentuk payload Patient), dan `Notifikasi_sender` (SMTP + WhatsApp
gateway). Konfigurasi dibaca dari environment variable
(`application/config/integrasi.php`): BPJS_CONS_ID, BPJS_SECRET_KEY,
BPJS_USER_KEY, SATUSEHAT_CLIENT_ID, SATUSEHAT_CLIENT_SECRET,
SATUSEHAT_ORG_ID, SMTP_HOST/USER/PASS, WA_GATEWAY_URL/WA_TOKEN.
Setelah kredensial resmi diperoleh, isi environment variable di server
produksi (jangan commit ke GitHub), lalu jalankan worker
`php index.php cli bpjs`, `php index.php cli satusehat`, dan
`php index.php cli notifikasi` untuk mengirim antrian dan mencatat
responsnya.

Notifikasi email/WhatsApp (Bab 36) serupa: antrian pesan sudah dikelola
aplikasi; pengiriman membutuhkan SMTP server dan WhatsApp gateway resmi
yang dikonfigurasi di server produksi. Kanal In-App terkirim langsung
oleh worker `php index.php cli notifikasi`.
