<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Total Pasien</div><div class="fs-4 fw-bold"><?= $total_pasien ?></div></div></div></div>
<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Total Kunjungan</div><div class="fs-4 fw-bold"><?= $total_kunjungan ?></div></div></div></div>
<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Pendapatan</div><div class="fs-4 fw-bold"><?= rupiah($pendapatan) ?></div></div></div></div>
<div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Tagihan Belum Lunas</div><div class="fs-4 fw-bold"><?= $tagihan_belum_lunas ?></div></div></div></div>
</div>
<a class="btn btn-success mb-3" href="<?= site_url('laporan/ekspor_csv') ?>">Ekspor Kunjungan ke CSV</a>
<a class="btn btn-outline-success mb-3" href="<?= site_url('laporan/ekspor_excel') ?>">Ekspor ke Excel (.xls)</a>
<div class="row g-3"><div class="col-lg-5"><div class="card"><div class="card-header">Kunjungan per Poli</div>
<table class="table mb-0"><thead><tr><th>Poli</th><th>Total Kunjungan</th></tr></thead><tbody>
<?php foreach ($per_poli as $p): ?><tr><td><?= e($p->nama) ?></td><td><?= $p->total ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="col-lg-7"><div class="card"><div class="card-header">Audit Log Terakhir</div>
<table class="table mb-0"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead><tbody>
<?php foreach ($audit as $a): ?><tr><td><?= e($a->created_at) ?></td><td><?= e($a->nama ?: '-') ?></td><td><?= e($a->aktivitas) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
