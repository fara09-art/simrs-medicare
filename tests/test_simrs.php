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
echo $fail === 0 ? "\nSEMUA TES LULUS\n" : "\n$fail TES GAGAL\n";
exit($fail === 0 ? 0 : 1);
