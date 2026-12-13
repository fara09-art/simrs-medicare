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

Setelah kredensial resmi diperoleh, isi konfigurasi di server produksi
(jangan commit ke GitHub), lalu worker `php index.php cli satusehat`
dan halaman modul dipakai untuk memantau antrian, respons, dan kegagalan
pengiriman. Payload FHIR dibentuk otomatis dari data lokal saat data
antrian dibuat.

Notifikasi email/WhatsApp (Bab 36) serupa: antrian pesan sudah dikelola
aplikasi; pengiriman membutuhkan SMTP server dan WhatsApp gateway resmi
yang dikonfigurasi di server produksi. Kanal In-App terkirim langsung
oleh worker `php index.php cli notifikasi`.
