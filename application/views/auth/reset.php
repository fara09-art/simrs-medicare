<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body class="login-body d-flex align-items-center justify-content-center">
<div class="card shadow p-4 login-card">
  <h3 class="text-center mb-1">Reset Password</h3>
  <p class="text-center text-muted mb-4">Buat password baru untuk akunmu</p>
  <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
  <?= form_open('auth/reset/' . $token) ?>
    <div class="mb-3"><label class="form-label">Password Baru (minimal 8 karakter)</label>
      <input type="password" name="password" class="form-control" required minlength="8" autofocus></div>
    <div class="mb-3"><label class="form-label">Konfirmasi Password</label>
      <input type="password" name="konfirmasi" class="form-control" required minlength="8"></div>
    <button class="btn btn-success w-100">Simpan Password Baru</button>
  <?= form_close() ?>
</div></body></html>
