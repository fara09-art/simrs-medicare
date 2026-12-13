<div class="row g-3">
<div class="col-lg-4"><div class="card"><div class="card-header">Poli</div><div class="card-body">
<?= form_open('master/simpan/poli') ?><div class="row g-2">
<div class="col-4"><input name="kode" class="form-control" placeholder="Kode" required></div>
<div class="col-8"><input name="nama" class="form-control" placeholder="Nama poli" required></div></div>
<button class="btn btn-primary btn-sm mt-2">Tambah Poli</button><?= form_close() ?>
<ul class="list-group mt-3"><?php foreach ($poli as $p): ?><li class="list-group-item d-flex justify-content-between">
<span><strong><?= e($p->kode) ?></strong> - <?= e($p->nama) ?></span>
<a class="text-danger" href="<?= site_url('master/hapus/poli/'.$p->id) ?>" onclick="return confirm('Hapus poli?')">Hapus</a></li><?php endforeach; ?></ul>
</div></div></div>
<div class="col-lg-4"><div class="card"><div class="card-header">Dokter</div><div class="card-body">
<?= form_open('master/simpan/dokter') ?>
<input name="nama" class="form-control mb-2" placeholder="Nama dokter" required>
<select name="poli_id" class="form-select mb-2"><?php foreach ($poli as $p): ?><option value="<?= $p->id ?>"><?= e($p->nama) ?></option><?php endforeach; ?></select>
<input name="spesialisasi" class="form-control mb-2" placeholder="Spesialisasi">
<button class="btn btn-primary btn-sm">Tambah Dokter</button><?= form_close() ?>
<ul class="list-group mt-3"><?php foreach ($dokter as $d): ?><li class="list-group-item d-flex justify-content-between">
<span><?= e($d->nama) ?><div class="small text-muted"><?= e($d->nama_poli.' - '.$d->spesialisasi) ?></div></span>
<a class="text-danger" href="<?= site_url('master/hapus/dokter/'.$d->id) ?>" onclick="return confirm('Hapus dokter?')">Hapus</a></li><?php endforeach; ?></ul>
</div></div></div>
<div class="col-lg-4"><div class="card"><div class="card-header">Kamar</div><div class="card-body">
<?= form_open('master/simpan/kamar') ?>
<input name="nama" class="form-control mb-2" placeholder="Nama kamar" required>
<div class="row g-2"><div class="col-6"><input name="kelas" class="form-control" placeholder="Kelas"></div>
<div class="col-6"><input type="number" name="kapasitas" class="form-control" placeholder="Kapasitas" value="1"></div></div>
<input type="number" name="tarif" class="form-control mt-2" placeholder="Tarif per hari (Rp)">
<button class="btn btn-primary btn-sm mt-2">Tambah Kamar</button><?= form_close() ?>
<ul class="list-group mt-3"><?php foreach ($kamar as $k): ?><li class="list-group-item d-flex justify-content-between">
<span><?= e($k->nama.' ('.$k->kelas.')') ?><div class="small text-muted">Terisi <?= $k->terisi ?>/<?= $k->kapasitas ?> - <?= rupiah($k->tarif) ?>/hari</div></span>
<a class="text-danger" href="<?= site_url('master/hapus/kamar/'.$k->id) ?>" onclick="return confirm('Hapus kamar?')">Hapus</a></li><?php endforeach; ?></ul>
</div></div></div>
<div class="col-lg-12"><div class="card"><div class="card-header">Pengguna &amp; Hak Akses (RBAC)</div><div class="card-body">
<div class="row"><div class="col-lg-5">
<?= form_open('master/simpan/user') ?><div class="row g-2">
<div class="col-6"><input name="nama" class="form-control" placeholder="Nama" required></div>
<div class="col-6"><input name="username" class="form-control" placeholder="Username" required></div>
<div class="col-6"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
<div class="col-6"><select name="role" class="form-select"><option>admin</option><option>pendaftaran</option><option>dokter</option><option>perawat</option><option>kasir</option><option>farmasi</option><option>laboratorium</option><option>radiologi</option><option>igd</option><option>gizi</option><option>logistik</option><option>sdm</option><option>akuntansi</option><option>coder</option><option>manajemen</option></select></div></div>
<button class="btn btn-primary btn-sm mt-2">Tambah Pengguna (khusus admin)</button><?= form_close() ?></div>
<div class="col-lg-7"><table class="table mb-0"><thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi (admin)</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u->nama) ?></td><td><?= e($u->username) ?></td>
<td><span class="badge bg-primary"><?= e($u->role) ?></span></td>
<td><?php if ($u->aktif): ?><span class="badge bg-success">Aktif</span><?php else: ?><span class="badge bg-secondary">Nonaktif</span><?php endif; ?></td>
<td>
<details><summary class="small">Reset password</summary>
<?= form_open('master/reset_password/'.$u->id) ?>
<input type="password" name="password_baru" class="form-control form-control-sm mt-1" placeholder="Password baru (min. 8)" required minlength="8" autocomplete="new-password">
<input type="password" name="password_konfirmasi" class="form-control form-control-sm mt-1" placeholder="Ulangi password baru" required minlength="8" autocomplete="new-password">
<button class="btn btn-warning btn-sm mt-1">Reset</button><?= form_close() ?></details>
<?= form_open('master/toggle_user/'.$u->id) ?>
<button class="btn btn-outline-<?= $u->aktif ? 'danger' : 'success' ?> btn-sm mt-1"
  onclick="return confirm('<?= $u->aktif ? 'Nonaktifkan' : 'Aktifkan kembali' ?> pengguna <?= e($u->username) ?>?')"><?= $u->aktif ? 'Nonaktifkan' : 'Aktifkan' ?></button>
<?= form_close() ?>
</td></tr><?php endforeach; ?>
</tbody></table>
<p class="small text-muted mt-2">Sebelum aplikasi dipublikasikan: buat akun admin baru dengan password kuat, login memakai akun itu,
lalu reset password atau nonaktifkan akun bawaan (admin, pendaftaran, dokter, kasir). Akun nonaktif tidak dapat login.</p>
</div></div></div></div></div>
</div>
