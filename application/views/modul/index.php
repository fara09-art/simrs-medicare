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
<?php if (!empty($relasi)): ?>
<div class="mb-2"><label class="form-label small mb-1">Pasien Terdaftar (terhubung rekam medis)</label>
<select name="pasien_id" class="form-select form-select-sm"><option value="">- pilih pasien -</option>
<?php foreach ($pasien_list as $ps): ?><option value="<?= (int)$ps->id ?>"><?= e($ps->nama) ?> / <?= e($ps->no_rm) ?></option><?php endforeach; ?>
</select></div>
<?php endif; ?>
<?php if (!empty($billing)): ?>
<div class="mb-2"><label class="form-label small mb-1">Tarif (Rp) - otomatis masuk tagihan kasir</label>
<input type="number" step="any" name="tarif" class="form-control form-control-sm" placeholder="Contoh: 150000"></div>
<?php endif; ?>
<?php if ($slug === 'igd'): ?>
<div class="row g-2"><div class="col-4"><label class="form-label small mb-1">SpO2 (%)</label>
<input type="number" name="spo2" class="form-control form-control-sm"></div>
<div class="col-4"><label class="form-label small mb-1">Nadi</label>
<input type="number" name="nadi" class="form-control form-control-sm"></div>
<div class="col-4"><label class="form-label small mb-1">Suhu</label>
<input type="number" step="0.1" name="suhu" class="form-control form-control-sm"></div></div>
<div class="mb-2"><label class="form-label small mb-1">Kesadaran</label>
<select name="kesadaran" class="form-select form-select-sm"><option>Sadar</option><option>Mengantuk</option><option>Tidak sadar</option></select></div>
<?php endif; ?>
<?php if ($slug === 'gizi'): ?>
<div class="mb-2"><label class="form-label small mb-1">Penurunan BB 3-6 bulan</label>
<select name="penurunan_bb" class="form-select form-select-sm"><option>Tidak turun</option><option>1-5 kg</option><option>6-10 kg</option><option>11-15 kg</option><option>>15 kg</option></select></div>
<div class="mb-2"><label class="form-label small mb-1">Nafsu makan</label>
<select name="nafsu_makan" class="form-select form-select-sm"><option>Baik</option><option>Menurun</option></select></div>
<?php endif; ?>
<?php if ($slug === 'akuntansi'): ?>
<div class="row g-2"><div class="col-6"><label class="form-label small mb-1">Jumlah Debit (Rp)</label>
<input type="number" step="any" name="jumlah_debit" class="form-control form-control-sm"></div>
<div class="col-6"><label class="form-label small mb-1">Jumlah Kredit (Rp)</label>
<input type="number" step="any" name="jumlah_kredit" class="form-control form-control-sm"></div></div>
<?php endif; ?>
<?php if ($slug === 'kepegawaian'): ?>
<input type="hidden" name="latitude" id="lat"><input type="hidden" name="longitude" id="lng">
<button type="button" class="btn btn-outline-secondary btn-sm mb-2" onclick="ambilLokasi()">Ambil Lokasi Presensi</button>
<span id="lokasi-status" class="small text-muted"></span>
<script>function ambilLokasi(){if(!navigator.geolocation)return;
navigator.geolocation.getCurrentPosition(function(pos){
document.getElementById('lat').value=pos.coords.latitude;
document.getElementById('lng').value=pos.coords.longitude;
document.getElementById('lokasi-status').textContent='Lokasi tercatat.';});}</script>
<?php endif; ?>
<?php if ($slug === 'formulir'): ?>
<div class="mb-2"><label class="form-label small mb-1">Tanda tangan (gambar di kotak ini)</label>
<canvas id="ttd" width="300" height="120" style="border:1px solid #ccc;background:#fff;width:100%"></canvas>
<button type="button" class="btn btn-outline-secondary btn-sm mt-1" onclick="hapusTtd()">Hapus</button></div>
<script>
var c=document.getElementById('ttd'),ctx=c.getContext('2d'),gambar=false;
function pos(e){var r=c.getBoundingClientRect();var t=e.touches?e.touches[0]:e;
return{x:(t.clientX-r.left)*c.width/r.width,y:(t.clientY-r.top)*c.height/r.height};}
c.addEventListener('mousedown',function(e){gambar=true;var p=pos(e);ctx.beginPath();ctx.moveTo(p.x,p.y);});
c.addEventListener('mousemove',function(e){if(!gambar)return;var p=pos(e);ctx.lineTo(p.x,p.y);ctx.stroke();simpanTtd();});
c.addEventListener('mouseup',function(){gambar=false;});
c.addEventListener('touchstart',function(e){gambar=true;var p=pos(e);ctx.beginPath();ctx.moveTo(p.x,p.y);e.preventDefault();});
c.addEventListener('touchmove',function(e){if(!gambar)return;var p=pos(e);ctx.lineTo(p.x,p.y);ctx.stroke();simpanTtd();e.preventDefault();});
function simpanTtd(){var f=document.querySelector('textarea[name=tanda_tangan]');if(f)f.value=c.toDataURL();}
function hapusTtd(){ctx.clearRect(0,0,c.width,c.height);var f=document.querySelector('textarea[name=tanda_tangan]');if(f)f.value='';}
</script>
<?php endif; ?>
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
<?php if ($slug === 'operasi'): ?>
<div class="card mt-3"><div class="card-header">Kalender Jadwal Operasi</div><div class="card-body"><div id="kalender-operasi"></div></div></div>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>document.addEventListener('DOMContentLoaded',function(){var el=document.getElementById('kalender-operasi');if(!el||!window.FullCalendar)return;new FullCalendar.Calendar(el,{initialView:'dayGridMonth',events:[<?php foreach ($rows as $r): if (!empty($r->jadwal)): ?>{title:'<?= e(addslashes($r->tindakan ?? 'Operasi')) ?>',start:'<?= e(str_replace(' ', 'T', $r->jadwal)) ?>'},<?php endif; endforeach; ?>]}).render();});</script>
<?php endif; ?>
