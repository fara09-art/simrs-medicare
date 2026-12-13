<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Riwayat - Portal Pasien MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4" style="max-width:720px">
<h4>Riwayat Pasien</h4>
<?php if (empty($hasil['pasien'])): ?>
<div class="alert alert-warning">Data tidak ditemukan atau No. RM dan telepon tidak cocok.</div>
<?php else: ?>
<p><strong><?= e($hasil['pasien']->nama) ?></strong> &middot; <?= e($hasil['pasien']->no_rm) ?></p>
<h6>Kunjungan</h6><ul class="list-group mb-3">
<?php foreach ($hasil['kunjungan'] as $k): ?><li class="list-group-item"><?= e($k->tanggal) ?> — <?= e($k->nama_poli) ?> (<?= e($k->status) ?>)</li><?php endforeach; ?>
<?php if (!$hasil['kunjungan']): ?><li class="list-group-item text-muted">Belum ada kunjungan.</li><?php endif; ?></ul>
<h6>Booking</h6><ul class="list-group mb-3">
<?php foreach ($hasil['booking'] as $b): ?><li class="list-group-item"><?= e($b->tanggal) ?> — <?= e($b->poli) ?>, kode <?= e($b->kode_checkin) ?> (<?= e($b->status) ?>)</li><?php endforeach; ?>
<?php if (!$hasil['booking']): ?><li class="list-group-item text-muted">Belum ada booking.</li><?php endif; ?></ul>
<h6>Tagihan</h6><ul class="list-group mb-3">
<?php foreach ($hasil['tagihan'] as $t): ?><li class="list-group-item">#<?= (int)$t->id ?> — <?= rupiah($t->total) ?> (<?= e($t->status) ?>)</li><?php endforeach; ?>
<?php if (!$hasil['tagihan']): ?><li class="list-group-item text-muted">Belum ada tagihan.</li><?php endif; ?></ul>
<?php endif; ?>
<a href="<?= site_url('portal') ?>" class="btn btn-secondary btn-sm">Kembali</a>
</div></body></html>
