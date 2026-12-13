# REST API SIMRS MediCare (Bab 21)

Base URL: `https://domain-anda/api`

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `api/login` | Body JSON `{username, password}` -> `{token}` |
| GET | `api/referensi` | Poli, dokter, kamar (ter-cache 5 menit) |
| GET | `api/antrian` | Antrian kunjungan hari ini |
| GET | `api/pasien?q=` | Cari pasien |
| POST | `api/pasien` | Tambah pasien, No. RM dibuat otomatis |
| POST | `api/pendaftaran` | Body `{pasien_id, poli_id, dokter_id}` -> nomor antrian |

Semua endpoint selain login memakai header `Authorization: Bearer <token>`.
Token berlaku 24 jam.

Contoh:
```bash
curl -X POST https://domain-anda/api/login -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
curl https://domain-anda/api/antrian -H "Authorization: Bearer TOKEN_ANDA"
```
