<div class="alert alert-info"><strong><?= e($k->no_antrian) ?> - <?= e($k->nama_pasien) ?></strong>
(<?= e($k->no_rm) ?>) | <?= e($k->nama_poli) ?> | <?= e($k->nama_dokter) ?> | Alergi: <strong><?= e($k->alergi ?: '-') ?></strong><br>
Keluhan: <?= e($k->keluhan) ?></div>
<?php foreach ($rm as $r): ?><div class="card mb-3"><div class="card-header">Rekam Medis - <?= e($r->created_at) ?></div>
<div class="card-body"><p><strong>Subjektif:</strong> <?= nl2br(e($r->subjektif)) ?></p>
<p><strong>Objektif:</strong> <?= nl2br(e($r->objektif)) ?></p><p><strong>Diagnosa:</strong> <?= nl2br(e($r->diagnosa)) ?></p>
<p><strong>Tindakan:</strong> <?= nl2br(e($r->tindakan)) ?></p><p class="mb-0"><strong>Resep:</strong> <?= nl2br(e($r->resep)) ?></p></div></div><?php endforeach; ?>
<div class="card"><div class="card-header">Input Pemeriksaan (SOAP)</div><div class="card-body">
<?= form_open('rawat_jalan/periksa/'.$k->id) ?><div class="row g-3">
<div class="col-md-6"><label class="form-label">Subjektif (keluhan &amp; riwayat)</label><textarea name="subjektif" class="form-control" rows="3"></textarea></div>
<div class="col-md-6"><label class="form-label">Objektif (tanda vital &amp; pemeriksaan fisik)</label><textarea name="objektif" class="form-control" rows="3" placeholder="TD 120/80, nadi 80x/menit, suhu 36,5 C"></textarea></div>
<div class="col-md-6"><label class="form-label">Diagnosa</label><textarea name="diagnosa" class="form-control" rows="2"></textarea></div>
<div class="col-md-6"><label class="form-label">Tindakan</label><textarea name="tindakan" class="form-control" rows="2"></textarea></div>
<div class="col-md-8"><label class="form-label">E-Resep</label><textarea name="resep" class="form-control" rows="2" placeholder="Paracetamol 500 mg 3x1 (10 tablet)"></textarea></div>
<div class="col-md-4"><label class="form-label">Biaya tindakan (Rp)</label><input type="number" name="biaya_tindakan" class="form-control" value="0" min="0"></div>
</div><div class="mt-3"><button class="btn btn-success">Simpan &amp; Selesaikan Pemeriksaan</button>
<a class="btn btn-secondary" href="<?= site_url('rawat_jalan') ?>">Kembali</a></div>
<?= form_close() ?></div></div>
