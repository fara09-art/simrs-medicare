<p class="text-muted"><?= e($def['deskripsi']) ?> <span class="badge bg-secondary"><?= e($def['bab']) ?></span></p>
<div class="row g-2 mb-3">
<?php foreach ($statistik as $s => $j): ?>
  <div class="col"><div class="card text-center"><div class="card-body py-2">
    <div class="fs-4 fw-bold"><?= (int)$j ?></div><div class="small text-muted"><?= e($s) ?></div>
  </div></div></div>
<?php endforeach; ?>
</div>
<div class="row g-3">
<div class="col-lg-4"><div class="card"><div class="card-header">Tambah Data</div><div class="card-body">
<?= form_open('modul/simpan/' . $slug) ?>
<?php foreach ($def['fields'] as $f): ?>
  <div class="mb-2"><label class="form-label small mb-1"><?= e($f['label']) ?></label>
  <?php if ($f['type'] === 'textarea'): ?>
    <textarea name="<?= e($f['name']) ?>" class="form-control form-control-sm" rows="2"></textarea>
  <?php elseif ($f['type'] === 'select'): ?>
    <select name="<?= e($f['name']) ?>" class="form-select form-select-sm">
      <?php foreach ($f['options'] as $o): ?><option><?= e($o) ?></option><?php endforeach; ?>
    </select>
  <?php elseif ($f['type'] === 'number'): ?>
    <input type="number" step="any" name="<?= e($f['name']) ?>" class="form-control form-control-sm">
  <?php elseif ($f['type'] === 'date'): ?>
    <input type="date" name="<?= e($f['name']) ?>" class="form-control form-control-sm">
  <?php elseif ($f['type'] === 'datetime'): ?>
    <input type="datetime-local" name="<?= e($f['name']) ?>" class="form-control form-control-sm">
  <?php else: ?>
    <input name="<?= e($f['name']) ?>" class="form-control form-control-sm">
  <?php endif; ?></div>
<?php endforeach; ?>
<div class="mb-2"><label class="form-label small mb-1">Status</label>
<select name="status" class="form-select form-select-sm">
<?php foreach ($def['status'] as $s): ?><option><?= e($s) ?></option><?php endforeach; ?>
</select></div>
<button class="btn btn-primary btn-sm">Simpan</button>
<?= form_close() ?>
</div></div></div>
<div class="col-lg-8"><div class="card"><div class="card-header d-flex justify-content-between">
<span>Daftar Data</span>
<?= form_open('modul/index/' . $slug, array('method' => 'get', 'class' => 'd-flex gap-1')) ?>
<input name="q" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Cari...">
<button class="btn btn-outline-secondary btn-sm">Cari</button><?= form_close() ?>
</div><div class="card-body table-responsive">
<table class="table table-sm mb-0 datatable"><thead><tr><th>#</th>
<?php foreach (array_slice($def['fields'], 0, 4) as $f): ?><th><?= e($f['label']) ?></th><?php endforeach; ?>
<th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= (int)$r->id ?></td>
<?php foreach (array_slice($def['fields'], 0, 4) as $f): ?><td><?= e($r->{$f['name']} ?? '') ?></td><?php endforeach; ?>
<td><span class="badge bg-primary"><?= e($r->status ?? '') ?></span></td>
<td class="text-nowrap">
<?= form_open('modul/status/' . $slug . '/' . $r->id, array('class' => 'd-inline-flex gap-1')) ?>
<select name="status" class="form-select form-select-sm" style="width:auto">
<?php foreach ($def['status'] as $s): ?><option <?= ($r->status === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
</select><button class="btn btn-outline-primary btn-sm">Ubah</button><?= form_close() ?>
<a class="btn btn-outline-secondary btn-sm" target="_blank" href="<?= site_url('modul/cetak/' . $slug . '/' . $r->id) ?>">Cetak</a>
<?= form_open('modul/hapus/' . $slug . '/' . $r->id, array('class' => 'd-inline')) ?>
<button class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button><?= form_close() ?>
</td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="8" class="text-muted">Belum ada data.</td></tr><?php endif; ?>
</tbody></table>
</div></div></div>
</div>
