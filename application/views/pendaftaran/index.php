<div class="card mb-4"><div class="card-header">Pendaftaran Kunjungan Baru</div><div class="card-body">
<?= form_open('pendaftaran/simpan') ?><div class="row g-3">
  <div class="col-md-3"><label class="form-label">Pasien</label><select name="pasien_id" class="form-select" required>
    <option value="">- pilih -</option><?php foreach ($pasien as $p): ?><option value="<?= $p->id ?>"><?= e($p->no_rm.' - '.$p->nama) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><label class="form-label">Poli</label><select name="poli_id" class="form-select" required>
    <option value="">- pilih -</option><?php foreach ($poli as $p): ?><option value="<?= $p->id ?>"><?= e($p->nama) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-3"><label class="form-label">Dokter</label><select name="dokter_id" class="form-select" required>
    <option value="">- pilih -</option><?php foreach ($dokter as $d): ?><option value="<?= $d->id ?>"><?= e($d->nama.' ('.$d->nama_poli.')') ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><label class="form-label">Penjamin</label><select name="penjamin" class="form-select">
    <option>Umum</option><option>BPJS</option><option>Asuransi</option></select></div>
  <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Daftarkan</button></div>
  <div class="col-12"><label class="form-label">Keluhan</label><input name="keluhan" class="form-control" placeholder="Keluhan utama pasien"></div>
</div><?= form_close() ?></div></div>
<div class="card"><div class="card-header">Antrian Hari Ini</div><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Antrian</th><th>Pasien</th><th>Poli / Dokter</th><th>Keluhan</th><th>Penjamin</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$kunjungan): ?><tr><td colspan="7" class="text-center text-muted">Belum ada antrian.</td></tr><?php endif; ?>
<?php foreach ($kunjungan as $k): ?><tr><td><strong><?= e($k->no_antrian) ?></strong></td>
<td><?= e($k->nama_pasien) ?><div class="small text-muted"><?= e($k->no_rm) ?></div></td>
<td><?= e($k->nama_poli) ?><div class="small text-muted"><?= e($k->nama_dokter) ?></div></td>
<td><?= e($k->keluhan) ?></td><td><?= e($k->penjamin) ?></td><td><?= badge_status($k->status) ?></td>
<td class="text-nowrap"><?php if ($k->status === 'Menunggu'): ?>
<a class="btn btn-sm btn-success" href="<?= site_url('pendaftaran/panggil/'.$k->id) ?>">Panggil</a>
<a class="btn btn-sm btn-outline-danger" href="<?= site_url('pendaftaran/batal/'.$k->id) ?>" onclick="return confirm('Batalkan kunjungan?')">Batal</a>
<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
