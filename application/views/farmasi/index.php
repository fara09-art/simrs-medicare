<div class="card mb-4"><div class="card-header">Tambah Obat / Penerimaan Stok</div><div class="card-body">
<?= form_open('farmasi/simpan') ?><div class="row g-3">
<div class="col-md-2"><label class="form-label">Kode</label><input name="kode" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Nama obat *</label><input name="nama" class="form-control" required></div>
<div class="col-md-2"><label class="form-label">Satuan</label><input name="satuan" class="form-control" placeholder="tablet"></div>
<div class="col-md-1"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="0"></div>
<div class="col-md-2"><label class="form-label">Harga (Rp)</label><input type="number" name="harga" class="form-control" value="0"></div>
<div class="col-md-2"><label class="form-label">No. batch</label><input name="no_batch" class="form-control"></div>
<div class="col-md-2"><label class="form-label">Kedaluwarsa</label><input type="date" name="tanggal_kedaluwarsa" class="form-control"></div>
<div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Simpan</button></div>
</div><?= form_close() ?></div></div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Kode</th><th>Nama Obat</th><th>Stok</th><th>Harga</th><th>Batch</th><th>Kedaluwarsa</th><th>Ubah Stok (+/-)</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($obat as $o): ?><tr class="<?= $o->stok <= 10 ? 'table-warning' : '' ?>"><td><?= e($o->kode) ?></td>
<td><?= e($o->nama) ?></td><td><strong><?= $o->stok ?></strong> <?= e($o->satuan) ?></td><td><?= rupiah($o->harga) ?></td>
<td><?= e($o->no_batch) ?></td><td><?= tgl($o->tanggal_kedaluwarsa) ?></td>
<td><?= form_open('farmasi/stok/'.$o->id, array('class' => 'd-flex gap-1')) ?>
<input type="number" name="delta" class="form-control form-control-sm" style="width:80px" placeholder="+/-">
<button class="btn btn-sm btn-outline-primary">OK</button><?= form_close() ?></td>
<td><a class="btn btn-sm btn-outline-danger" href="<?= site_url('farmasi/hapus/'.$o->id) ?>" onclick="return confirm('Hapus obat ini?')">Hapus</a></td></tr><?php endforeach; ?>
</tbody></table></div><div class="card-footer small text-muted">Baris kuning = stok menipis (10 atau kurang).</div></div>
<div class="card mt-3"><div class="card-header">Pelayanan Resep (FEFO - batch kedaluwarsa terdekat keluar dulu)</div><div class="card-body">
<?= form_open('farmasi/layani_resep', array('class' => 'row g-2')) ?>
<div class="col-md-4"><input name="nama_obat" class="form-control" placeholder="Nama obat" required></div>
<div class="col-md-2"><input type="number" name="jumlah" class="form-control" placeholder="Jumlah" min="1" required></div>
<div class="col-md-4"><select name="pasien_id" class="form-select"><option value="">- tanpa billing pasien -</option>
<?php foreach ($pasien_list as $ps): ?><option value="<?= (int)$ps->id ?>"><?= e($ps->nama) ?> / <?= e($ps->no_rm) ?></option><?php endforeach; ?>
</select></div>
<div class="col-md-2"><button class="btn btn-success w-100">Layani Resep</button></div>
<?= form_close() ?>
</div></div>
