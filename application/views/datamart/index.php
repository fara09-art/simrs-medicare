<p class="text-muted">Agregasi harian kunjungan dan pendapatan (skema bintang sederhana, ETL idempoten).</p>
<?= form_open('datamart/etl') ?><button class="btn btn-primary btn-sm mb-3">Jalankan ETL Sekarang</button><?= form_close() ?>
<div class="card"><div class="card-body table-responsive">
<table class="table table-sm mb-0 datatable"><thead><tr>
<th>Tanggal</th><th>Total Kunjungan</th><th>Total Pasien</th><th>Pendapatan</th><th>Diperbarui</th>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r->tanggal) ?></td><td><?= (int)$r->total_kunjungan ?></td>
<td><?= (int)$r->total_pasien ?></td><td><?= rupiah($r->pendapatan) ?></td><td><?= e($r->updated_at) ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5" class="text-muted">Data mart masih kosong. Klik Jalankan ETL.</td></tr><?php endif; ?>
</tbody></table></div></div>
