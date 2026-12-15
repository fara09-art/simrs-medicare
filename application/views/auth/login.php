<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body class="login-body d-flex align-items-center justify-content-center">
<div class="card shadow p-4 login-card">
  <h3 class="text-center mb-1">SIMRS MediCare</h3>
  <p class="text-center text-muted mb-4">Sistem Informasi Manajemen Rumah Sakit</p>
  <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
  <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= e($this->session->flashdata('success')) ?></div><?php endif; ?>
  <?= form_open('auth/login') ?>
    <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required autofocus></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary w-100">Masuk</button>
  <?= form_close() ?>
  <p class="text-center mt-3 mb-0"><a href="<?= site_url('auth/lupa') ?>">Lupa password?</a></p>
  <p class="text-center mt-2 mb-0">Belum punya akun?
    <a href="<?= site_url('auth/daftar') ?>">Daftar di sini</a></p>
</div></body></html>
