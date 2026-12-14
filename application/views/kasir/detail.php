<div class="row g-3"><div class="col-lg-7"><div class="card">
<div class="card-header">Tagihan #<?= $t->id ?> - <?= e($t->nama_pasien) ?> (<?= e($t->no_rm) ?>) <?= badge_status($t->status) ?></div>
<table class="table mb-0"><thead><tr><th>Deskripsi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
<?php foreach ($t->items as $i): ?><tr><td><?= e($i->deskripsi) ?></td><td><?= $i->jumlah ?></td><td><?= rupiah($i->harga) ?></td><td><?= rupiah($i->subtotal) ?></td></tr><?php endforeach; ?>
</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th><?= rupiah($t->total) ?></th></tr>
<tr><td colspan="3" class="text-end">Terbayar</td><td><?= rupiah($t->terbayar) ?></td></tr>
<tr><th colspan="3" class="text-end">Sisa</th><th><?= rupiah(max(0, $t->total - $t->terbayar)) ?></th></tr></tfoot></table>
</div></div>
<div class="col-lg-5"><div class="card mb-3"><div class="card-header">Pembayaran</div><div class="card-body">
<?= form_open('kasir/bayar/'.$t->id) ?>
<div class="mb-3"><label class="form-label">Jumlah (Rp)</label><input type="number" name="jumlah" class="form-control" value="<?= max(0, $t->total - $t->terbayar) ?>" min="1"></div>
<div class="mb-3"><label class="form-label">Metode</label><select name="metode" class="form-select">
<option>Tunai</option><option>Transfer</option><option>Kartu Debit</option><option>QRIS</option></select></div>
<button class="btn btn-success w-100">Catat Pembayaran</button><?= form_close() ?>
<a class="btn btn-outline-secondary w-100 mt-2" href="<?= site_url('kasir/kwitansi/'.$t->id) ?>" target="_blank">Cetak Kwitansi</a>
<a class="btn btn-outline-danger w-100 mt-2" href="<?= site_url('kasir/kwitansi_pdf/'.$t->id) ?>">Download Kwitansi PDF</a>
</div></div>
<div class="card"><div class="card-header">Riwayat Pembayaran</div><ul class="list-group list-group-flush">
<?php if (!$t->bayar): ?><li class="list-group-item text-muted">Belum ada pembayaran.</li><?php endif; ?>
<?php foreach ($t->bayar as $b): ?><li class="list-group-item d-flex justify-content-between">
<span><?= e($b->created_at) ?> (<?= e($b->metode) ?>)</span><strong><?= rupiah($b->jumlah) ?></strong></li><?php endforeach; ?>
</ul></div></div></div>
