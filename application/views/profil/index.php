<div class="row g-3"><div class="col-lg-5"><div class="card">
<div class="card-header">Ganti Password Akun Saya</div><div class="card-body">
<p class="text-muted small">Akun: <strong><?= e($this->session->userdata('nama')) ?></strong>
<span class="badge bg-primary"><?= e($this->session->userdata('role')) ?></span></p>
<?= form_open('profil/ganti_password') ?>
<div class="mb-2"><label class="form-label">Password lama</label>
<input type="password" name="password_lama" class="form-control" required autocomplete="current-password"></div>
<div class="mb-2"><label class="form-label">Password baru (minimal 8 karakter)</label>
<input type="password" name="password_baru" class="form-control" required minlength="8" autocomplete="new-password"></div>
<div class="mb-3"><label class="form-label">Ulangi password baru</label>
<input type="password" name="password_konfirmasi" class="form-control" required minlength="8" autocomplete="new-password"></div>
<button class="btn btn-primary btn-sm">Simpan Password Baru</button>
<?= form_close() ?>
</div></div></div></div>
<div class="col-lg-5"><div class="card">
<div class="card-header">Autentikasi Dua Faktor (2FA / TOTP)</div><div class="card-body">
<?php if (!empty($user->totp_aktif)): ?>
<p class="text-success">2FA <strong>aktif</strong> untuk akun ini.</p>
<p class="small text-muted">Secret (masukkan ke Google Authenticator bila belum):</p>
<p><code><?= e($user->totp_secret) ?></code></p>
<p class="small text-break"><code><?= e($otpauth) ?></code></p>
<?= form_open('profil/nonaktifkan_2fa') ?>
<div class="mb-2"><label class="form-label">Password untuk menonaktifkan</label>
<input type="password" name="password" class="form-control" required></div>
<button class="btn btn-outline-danger btn-sm">Nonaktifkan 2FA</button>
<?= form_close() ?>
<?php else: ?>
<p class="text-muted small">Aktifkan 2FA agar login meminta kode 6 digit dari aplikasi authenticator (Google Authenticator/Authy).</p>
<?= form_open('profil/aktifkan_2fa') ?>
<button class="btn btn-primary btn-sm">Aktifkan 2FA</button>
<?= form_close() ?>
<?php endif; ?>
</div></div></div></div>
