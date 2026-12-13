<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verifikasi 2FA - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="card" style="width:380px;max-width:92vw"><div class="card-body p-4">
<h4 class="text-center">Verifikasi Dua Faktor</h4>
<p class="text-muted text-center small">Masukkan kode 6 digit dari aplikasi authenticator Anda.</p>
<?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
<?= form_open('auth/verifikasi_2fa') ?>
<input name="kode" class="form-control text-center fs-4 mb-3" maxlength="6" inputmode="numeric" autocomplete="one-time-code" required>
<button class="btn btn-primary w-100">Verifikasi</button>
<?= form_close() ?>
</div></div></body></html>
