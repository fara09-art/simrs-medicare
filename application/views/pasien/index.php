<div class="d-flex justify-content-between mb-3">
<input id="cari" class="form-control w-25" placeholder="Cari nama / No. RM...">
<a class="btn btn-primary" href="<?= site_url('pasien/tambah') ?>">+ Tambah Pasien</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0" id="tabelPasien">
<thead><tr><th>No. RM</th><th>Nama</th><th>Tgl Lahir</th><th>JK</th><th>Gol. Darah</th><th>Telepon</th><th>Alergi</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($pasien as $p): ?><tr><td><?= e($p->no_rm) ?></td><td><?= e($p->nama) ?></td><td><?= tgl($p->tanggal_lahir) ?></td>
<td><?= e($p->jenis_kelamin) ?></td><td><?= e($p->golongan_darah) ?></td><td><?= e($p->telepon) ?></td><td><?= e($p->alergi ?: '-') ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('pasien/kartu/'.$p->id) ?>" target="_blank">Kartu</a>
<a class="btn btn-sm btn-outline-primary" href="<?= site_url('pasien/edit/'.$p->id) ?>">Edit</a>
<a class="btn btn-sm btn-outline-danger" href="<?= site_url('pasien/hapus/'.$p->id) ?>" onclick="return confirm('Hapus pasien ini?')">Hapus</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
