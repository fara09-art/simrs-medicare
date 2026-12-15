<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Akun - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body class="login-body d-flex align-items-center justify-content-center">
<div class="card shadow p-4 login-card">
  <h3 class="text-center mb-1">Daftar Akun</h3>
  <p class="text-center text-muted mb-4">SIMRS MediCare</p>
  <?php if ($pertama): ?>
  <div class="alert alert-info">Anda pendaftar pertama, akun ini otomatis menjadi
  <strong>Administrator</strong> rumah sakit.</div>
  <?php else: ?>
  <div class="alert alert-info">Setelah mendaftar, akun Anda menunggu diaktifkan
  <strong>Administrator</strong> sebelum bisa masuk.</div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
  <?= form_open('auth/daftar') ?>
    <div class="mb-3"><label class="form-label">Nama Lengkap</label>
      <input name="nama" class="form-control" required autofocus></div>
    <div class="mb-3"><label class="form-label">Username</label>
      <input name="username" class="form-control" required></div>
    <?php if (!$pertama): ?>
    <div class="mb-3"><label class="form-label">Role / Bagian</label>
      <select name="role" class="form-select">
        <option value="pendaftaran">Pendaftaran</option>
        <option value="dokter">Dokter</option>
        <option value="perawat">Perawat</option>
        <option value="kasir">Kasir</option>
        <option value="farmasi">Farmasi</option>
        <option value="laboratorium">Laboratorium</option>
        <option value="radiologi">Radiologi</option>
        <option value="igd">IGD</option>
        <option value="gizi">Gizi</option>
        <option value="logistik">Logistik</option>
        <option value="sdm">SDM</option>
        <option value="akuntansi">Akuntansi</option>
        <option value="coder">Coder</option>
        <option value="manajemen">Manajemen</option>
      </select></div>
    <?php endif; ?>
    <div class="mb-3"><label class="form-label">Password (minimal 8 karakter)</label>
      <input type="password" name="password" class="form-control" required minlength="8"></div>
    <div class="mb-3"><label class="form-label">Konfirmasi Password</label>
      <input type="password" name="konfirmasi" class="form-control" required minlength="8"></div>
    <button class="btn btn-success w-100"><?= $pertama ? 'Daftar dan Masuk' : 'Daftar' ?></button>
  <?= form_close() ?>
  <p class="text-center mt-3 mb-0">Sudah punya akun?
    <a href="<?= site_url('auth/login') ?>">Masuk di sini</a></p>
</div></body></html>
