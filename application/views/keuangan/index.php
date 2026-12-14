<div class="row g-3 mb-3">
<div class="col-md-3"><div class="card text-center"><div class="card-body">
<div class="text-muted small">Pendapatan</div><div class="fs-5 fw-bold"><?= rupiah($pendapatan) ?></div></div></div></div>
<div class="col-md-3"><div class="card text-center"><div class="card-body">
<div class="text-muted small">Beban</div><div class="fs-5 fw-bold"><?= rupiah($beban) ?></div></div></div></div>
<div class="col-md-3"><div class="card text-center"><div class="card-body">
<div class="text-muted small">Laba / Rugi</div><div class="fs-5 fw-bold <?= $laba >= 0 ? 'text-success' : 'text-danger' ?>"><?= rupiah($laba) ?></div></div></div></div>
<div class="col-md-3"><div class="card text-center"><div class="card-body">
<div class="text-muted small">Kas &amp; Piutang</div><div class="fs-6 fw-bold"><?= rupiah($kas) ?> / <?= rupiah($piutang) ?></div></div></div></div>
</div>
<div class="card"><div class="card-header">Neraca Sederhana &amp; Jurnal Terakhir</div><div class="card-body table-responsive">
<p class="small text-muted">Aktiva: Kas <?= rupiah($kas) ?> + Piutang <?= rupiah($piutang) ?>
= <strong><?= rupiah($kas + $piutang) ?></strong> &middot; Laba ditahan: <strong><?= rupiah($laba) ?></strong></p>
<table class="table table-sm mb-0 datatable"><thead><tr>
<th>Tanggal</th><th>Debit</th><th>Kredit</th><th>Jumlah</th><th>Keterangan</th><th>Status</th>
</tr></thead><tbody>
<?php foreach ($jurnal as $j): ?><tr><td><?= e($j->tanggal) ?></td><td><?= e($j->akun_debit) ?></td>
<td><?= e($j->akun_kredit) ?></td><td><?= rupiah($j->jumlah) ?></td><td><?= e($j->keterangan) ?></td>
<td><span class="badge bg-primary"><?= e($j->status) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
