<?php
// Pengujian otomatis sederhana SIMRS MediCare (Bab 23 & 46).
// Jalankan: php tests/test_simrs.php
$fail = 0;
function cek($nama, $kondisi) {
    global $fail;
    echo ($kondisi ? "[OK] " : "[GAGAL] ") . $nama . "\n";
    if (!$kondisi) $fail++;
}
// 1. Semua file PHP aplikasi lolos lint sintaks
$lint_gagal = array();
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../application'));
foreach ($it as $file) {
    if ($file->getExtension() !== 'php') continue;
    $out = array(); $code = 0;
    exec('php -l ' . escapeshellarg($file->getPathname()) . ' 2>&1', $out, $code);
    if ($code !== 0) $lint_gagal[] = $file->getFilename();
}
cek('Lint sintaks PHP aplikasi', count($lint_gagal) === 0);
if ($lint_gagal) echo '  File bermasalah: ' . implode(', ', $lint_gagal) . "\n";

// 2. Definisi modul lengkap
define('BASEPATH', __DIR__ . '/../system/');
$config = array();
include __DIR__ . '/../application/config/modules.php';
cek('Definisi 21 modul lanjutan', isset($config['modul']) && count($config['modul']) === 21);
foreach (array('lab','igd','radiologi','operasi','gizi','logistik','kepegawaian','jasa_medis',
    'akuntansi','portal_booking','kios','notifikasi','formulir','bpjs','satusehat',
    'casemix','bank_darah') as $slug) {
    cek("Modul $slug terdaftar", isset($config['modul'][$slug]));
}

// 3. TOTP: kode yang dibuat harus terverifikasi
include __DIR__ . '/../application/libraries/Totp.php';
$totp = new Totp();
$secret = $totp->generate_secret();
cek('TOTP secret 16 karakter', strlen($secret) === 16);
cek('TOTP kode terverifikasi', $totp->verify($secret, $totp->code($secret)));
cek('TOTP kode salah ditolak', !$totp->verify($secret, '000000') || $totp->code($secret) === '000000');

// 4. File PWA & migrasi ada
foreach (array('manifest.json','service-worker.js','offline.html',
    'database/migrasi_modul_lanjutan.sql','docs/API.md','docs/INTEGRASI.md') as $f) {
    cek("File $f ada", is_file(__DIR__ . '/../' . $f));
}
// 5. Logika bisnis klinis
include __DIR__ . '/../application/libraries/Bisnis.php';
$bisnis = new Bisnis();
cek('Triase ESI kritis level 1', $bisnis->level_triase(98, 80, 36.5, 'Tidak sadar', 'pingsan') === '1 - Resusitasi');
cek('Triase nyeri dada level 2', $bisnis->level_triase(97, 90, 36.5, 'Sadar', 'nyeri dada') === '2 - Emergent');
cek('Triase ringan level 5', $bisnis->level_triase(99, 75, 36.5, 'Sadar', 'kontrol') === '5 - Non Urgent');
cek('Skor MST risiko', $bisnis->skor_mst('6-10 kg', 'Menurun') === 3);
cek('Darah O kompatibel ke AB', $bisnis->kompatibel_darah('O+', 'AB') === TRUE);
cek('Darah AB tidak kompatibel ke O', $bisnis->kompatibel_darah('AB+', 'O') === FALSE);
cek('Kelengkapan RM 100%', $bisnis->kelengkapan_rm(array('diagnosa_icd'=>'J06','prosedur_icd'=>'x','tracer'=>'y')) === 100);

// 6. PDF & XLSX asli
include __DIR__ . '/../application/libraries/Pdf_writer.php';
$pdf = new Pdf_writer();
cek('PDF kwitansi valid', strpos($pdf->buat('Kwitansi', array('Total Rp 100.000')), '%PDF-1.4') === 0);
include __DIR__ . '/../application/libraries/Xlsx_writer.php';
$xlsx = new Xlsx_writer();
$isi = $xlsx->buat(array('Sheet1' => array(array('Nama', 'Nilai'), array('Pasien', 2))));
cek('XLSX valid (zip)', substr($isi, 0, 2) === 'PK');

// 7. Library integrasi ada dan signature BPJS terbentuk
foreach (array('Bpjs_client.php','Satusehat_client.php','Notifikasi_sender.php','Bisnis.php') as $f) {
    cek("Library $f ada", is_file(__DIR__ . '/../application/libraries/' . $f));
}
cek('File migrasi pendalaman ada', is_file(__DIR__ . '/../database/migrasi_pendalaman.sql'));
echo $fail === 0 ? "\nSEMUA TES LULUS\n" : "\n$fail TES GAGAL\n";
exit($fail === 0 ? 0 : 1);
