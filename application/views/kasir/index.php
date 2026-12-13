<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>No. Tagihan</th><th>Tanggal</th><th>Pasien</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($tagihan as $t): ?><tr><td>#<?= $t->id ?></td><td><?= e($t->created_at) ?></td>
<td><?= e($t->nama_pasien) ?><div class="small text-muted"><?= e($t->no_rm) ?></div></td>
<td><?= rupiah($t->total) ?></td><td><?= badge_status($t->status) ?></td>
<td><a class="btn btn-sm btn-primary" href="<?= site_url('kasir/detail/'.$t->id) ?>">Detail / Bayar</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
