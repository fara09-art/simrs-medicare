<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0d6efd"><link rel="manifest" href="<?= base_url('manifest.json') ?>">
<title>Portal Pasien - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4" style="max-width:560px">
<h3 class="text-center">SIMRS MediCare</h3>
<p class="text-center text-muted">Portal Pasien — Booking Online</p>
<?php if ($sukses): ?><div class="alert alert-success"><?= e($sukses) ?></div><?php endif; ?>
<?php if (!empty($kode_qr)): ?><div class="text-center mb-3"><div id="qr-checkin" class="d-inline-block bg-white p-2"></div>
<div class="small text-muted">Tunjukkan QR ini saat check-in di rumah sakit</div></div>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr-checkin'),{text:'<?= e($kode_qr) ?>',width:160,height:160});</script>
<?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="card"><div class="card-body">
<?= form_open('portal/booking') ?>
<div class="mb-2"><label class="form-label">Nomor Rekam Medis</label>
<input name="no_rm" class="form-control" placeholder="Contoh: RM202612130001" required></div>
<div class="mb-2"><label class="form-label">Nomor Telepon Terdaftar</label>
<input name="telepon" class="form-control" required></div>
<div class="mb-2"><label class="form-label">Poli</label>
<select name="poli" class="form-select"><?php foreach ($poli as $p): ?><option><?= e($p->nama) ?></option><?php endforeach; ?></select></div>
<div class="mb-2"><label class="form-label">Dokter</label>
<select name="dokter" class="form-select"><?php foreach ($dokter as $d): ?><option><?= e($d->nama) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Tanggal Kunjungan</label>
<input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
<div class="mb-3"><label class="form-label">Kode OTP (minta dulu bila belum punya)</label>
<input name="otp" class="form-control" maxlength="6" inputmode="numeric" placeholder="6 digit"></div>
<button class="btn btn-primary w-100">Booking Sekarang</button>
<button type="submit" formaction="<?= site_url('portal/minta_otp') ?>" class="btn btn-outline-secondary w-100 mt-2">Minta Kode OTP</button>
<?= form_close() ?>
<hr>
<?= form_open('portal/riwayat', array('method' => 'get')) ?>
<div class="row g-2"><div class="col-5"><input name="no_rm" class="form-control" placeholder="No. RM"></div>
<div class="col-4"><input name="telepon" class="form-control" placeholder="Telepon"></div>
<div class="col-3"><button class="btn btn-outline-primary w-100">Riwayat</button></div></div>
<?= form_close() ?>
</div></div></div></body></html>
