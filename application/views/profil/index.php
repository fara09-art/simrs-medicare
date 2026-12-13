<div class="row"><div class="col-lg-5"><div class="card">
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
