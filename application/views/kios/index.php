<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kios Antrian - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5" style="max-width:640px">
<h2 class="text-center">Anjungan Pasien Mandiri</h2>
<p class="text-center text-muted">Ambil nomor antrian loket</p>
<?php if ($sukses): ?><div class="alert alert-success text-center fs-4"><?= e($sukses) ?></div><?php endif; ?>
<div class="card"><div class="card-body">
<?= form_open('kios/ambil') ?>
<div class="mb-3"><label class="form-label">Nama Pasien</label>
<input name="pasien" class="form-control form-control-lg" required></div>
<div class="mb-3"><label class="form-label">Layanan</label>
<select name="layanan" class="form-select form-select-lg">
<option>Pendaftaran</option><option>Farmasi</option><option>Kasir</option><option>Informasi</option>
</select></div>
<button class="btn btn-primary btn-lg w-100">Ambil Nomor Antrian</button>
<?= form_close() ?>
</div></div>
<h6 class="mt-4">Antrian Terakhir</h6>
<ul class="list-group">
<?php foreach ($antrian as $a): ?><li class="list-group-item d-flex justify-content-between">
<span><strong><?= e($a->nomor) ?></strong> — <?= e($a->layanan) ?> (<?= e($a->pasien) ?>)</span>
<span class="badge bg-primary"><?= e($a->status) ?></span></li><?php endforeach; ?>
</ul>
</div></body></html>
