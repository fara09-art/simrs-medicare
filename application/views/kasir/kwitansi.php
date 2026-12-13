<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Kwitansi</title>
<style>body{font-family:Arial;max-width:640px;margin:30px auto}table{width:100%;border-collapse:collapse}
td,th{border:1px solid #999;padding:8px}.kanan{text-align:right}</style></head>
<body onload="window.print()"><h2>SIMRS MediCare</h2><h3>Kwitansi Pembayaran #<?= $t->id ?></h3>
<p>Pasien: <strong><?= e($t->nama_pasien) ?></strong> (<?= e($t->no_rm) ?>)<br>Tanggal: <?= e($t->created_at) ?> | Status: <?= e($t->status) ?></p>
<table><tr><th>Deskripsi</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
<?php foreach ($t->items as $i): ?><tr><td><?= e($i->deskripsi) ?></td><td><?= $i->jumlah ?></td>
<td class="kanan"><?= rupiah($i->harga) ?></td><td class="kanan"><?= rupiah($i->subtotal) ?></td></tr><?php endforeach; ?>
<tr><th colspan="3" class="kanan">Total</th><th class="kanan"><?= rupiah($t->total) ?></th></tr>
<tr><td colspan="3" class="kanan">Terbayar</td><td class="kanan"><?= rupiah($t->terbayar) ?></td></tr></table>
<p style="margin-top:40px">Kasir,<br><br><br>( <?= e($this->session->userdata('nama')) ?> )</p></body></html>
