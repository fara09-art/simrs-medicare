<div class="card"><div class="card-body">
<?= form_open($pasien ? 'pasien/edit/'.$pasien->id : 'pasien/tambah') ?>
<div class="row g-3">
  <div class="col-md-6"><label class="form-label">Nama lengkap *</label><input name="nama" class="form-control" required value="<?= e($pasien->nama ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">NIK</label><input name="nik" class="form-control" value="<?= e($pasien->nik ?? '') ?>"></div>
  <div class="col-md-3"><label class="form-label">Tanggal lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="<?= e($pasien->tanggal_lahir ?? '') ?>"></div>
  <div class="col-md-3"><label class="form-label">Jenis kelamin</label><select name="jenis_kelamin" class="form-select">
    <option <?= ($pasien->jenis_kelamin ?? '') === 'L' ? 'selected' : '' ?> value="L">Laki-laki</option>
    <option <?= ($pasien->jenis_kelamin ?? '') === 'P' ? 'selected' : '' ?> value="P">Perempuan</option></select></div>
  <div class="col-md-3"><label class="form-label">Golongan darah</label><select name="golongan_darah" class="form-select">
    <?php foreach (array('A','B','AB','O') as $g): ?><option <?= ($pasien->golongan_darah ?? '') === $g ? 'selected' : '' ?>><?= $g ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label class="form-label">Telepon</label><input name="telepon" class="form-control" value="<?= e($pasien->telepon ?? '') ?>"></div>
  <div class="col-md-6"><label class="form-label">Alergi</label><input name="alergi" class="form-control" value="<?= e($pasien->alergi ?? '') ?>" placeholder="Contoh: penisilin"></div>
  <div class="col-md-6"><label class="form-label">Alamat</label><input name="alamat" class="form-control" value="<?= e($pasien->alamat ?? '') ?>"></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="<?= site_url('pasien') ?>">Batal</a></div>
<?= form_close() ?></div></div>
