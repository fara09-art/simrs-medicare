<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lupa Password - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body class="login-body d-flex align-items-center justify-content-center">
<div class="card shadow p-4 login-card">
  <h3 class="text-center mb-1">Lupa Password</h3>
  <p class="text-center text-muted mb-4">Masukkan username, tautan reset akan dikirim</p>
  <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
  <?= form_open('auth/lupa') ?>
    <div class="mb-3"><label class="form-label">Username</label>
      <input name="username" class="form-control" required autofocus></div>
    <button class="btn btn-primary w-100">Kirim Tautan Reset</button>
  <?= form_close() ?>
  <p class="text-center mt-3 mb-0"><a href="<?= site_url('auth/login') ?>">Kembali masuk</a></p>
</div></body></html>
