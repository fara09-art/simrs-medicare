<div class="row g-3">
<div class="col-lg-5"><div class="card"><div class="card-header">Pengaturan Rumah Sakit</div><div class="card-body">
<?= form_open('pengaturan/simpan') ?>
<?php foreach (array('nama_rs'=>'Nama RS','alamat_rs'=>'Alamat','telepon_rs'=>'Telepon','email_rs'=>'Email') as $k=>$label): ?>
<div class="mb-2"><label class="form-label small mb-1"><?= e($label) ?></label>
<input name="<?= e($k) ?>" value="<?= e($pengaturan[$k] ?? '') ?>" class="form-control form-control-sm"></div>
<?php endforeach; ?>
<button class="btn btn-primary btn-sm">Simpan Pengaturan (admin)</button>
<?= form_close() ?>
</div></div></div>
<div class="col-lg-7">
<div class="card mb-3"><div class="card-header">Cache Aplikasi (Bab 20)</div><div class="card-body">
<p class="mb-2">File cache: <strong><?= (int)$cache['files'] ?></strong> &middot; Ukuran: <strong><?= number_format($cache['bytes']/1024,1) ?> KB</strong>
&middot; OPcache: <strong><?= $cache['opcache'] ? 'Aktif' : 'Tidak aktif' ?></strong></p>
<?= form_open('pengaturan/bersihkan_cache') ?><button class="btn btn-outline-warning btn-sm">Bersihkan Cache</button><?= form_close() ?>
</div></div>
<div class="card"><div class="card-header">Backup &amp; Kesehatan Sistem</div><div class="card-body">
<p class="small text-muted">Tabel database saat ini: <?= e(implode(', ', $tabel)) ?></p>
<a class="btn btn-success btn-sm" href="<?= site_url('pengaturan/backup') ?>">Download Backup Database (.sql)</a>
<a class="btn btn-outline-secondary btn-sm" target="_blank" href="<?= site_url('pengaturan/health') ?>">Health Check</a>
</div></div>
</div></div>
