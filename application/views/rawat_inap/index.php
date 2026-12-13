<div class="card mb-4"><div class="card-header">Admisi Rawat Inap</div><div class="card-body">
<?= form_open('rawat_inap/admisi') ?><div class="row g-3">
<div class="col-md-4"><label class="form-label">Pasien</label><select name="pasien_id" class="form-select" required>
<option value="">- pilih -</option><?php foreach ($pasien as $p): ?><option value="<?= $p->id ?>"><?= e($p->no_rm.' - '.$p->nama) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Kamar</label><select name="kamar_id" class="form-select" required>
<option value="">- pilih -</option><?php foreach ($kamar as $k): ?><option value="<?= $k->id ?>"><?= e($k->nama.' ('.$k->kelas.') - terisi '.$k->terisi.'/'.$k->kapasitas.' - '.rupiah($k->tarif).'/hari') ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Diagnosa awal</label><input name="diagnosa" class="form-control"></div>
</div><button class="btn btn-primary mt-3">Admisi</button><?= form_close() ?></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Pasien</th><th>Kamar</th><th>Masuk</th><th>Keluar</th><th>Diagnosa</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rawat as $r): ?><tr><td><?= e($r->nama_pasien) ?><div class="small text-muted"><?= e($r->no_rm) ?></div></td>
<td><?= e($r->nama_kamar.' ('.$r->kelas.')') ?></td><td><?= tgl($r->tanggal_masuk) ?></td><td><?= tgl($r->tanggal_keluar) ?></td>
<td><?= e($r->diagnosa) ?></td><td><?= badge_status($r->status) ?></td>
<td><?php if ($r->status === 'Dirawat'): ?><a class="btn btn-sm btn-success" href="<?= site_url('rawat_inap/pulang/'.$r->id) ?>" onclick="return confirm('Pulangkan pasien dan buat tagihan kamar?')">Pulangkan</a><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
