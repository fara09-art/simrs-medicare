-- Nonaktifkan akun contoh bawaan SIMRS MediCare.
-- Jalankan SETELAH customer mendaftar akun admin pertamanya lewat
-- halaman Daftar, supaya tidak terkunci dari aplikasi.
UPDATE users SET aktif = 0
WHERE username IN ('admin', 'pendaftaran', 'dokter', 'kasir');
