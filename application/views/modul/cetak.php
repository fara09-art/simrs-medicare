<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">
<title><?= e($def['judul']) ?> - SIMRS MediCare</title>
<style>body{font-family:Arial,sans-serif;margin:40px}table{border-collapse:collapse;width:100%}
td,th{border:1px solid #999;padding:8px;text-align:left}h2{margin-bottom:4px}
@media print{button{display:none}}</style></head><body>
<h2>SIMRS MediCare</h2><h3><?= e($def['judul']) ?> #<?= (int)$row->id ?></h3>
<p>Status: <strong><?= e($row->status ?? '') ?></strong> &middot; <?= e($row->created_at ?? '') ?></p>
<table>
<?php foreach ($def['fields'] as $f): ?>
<tr><th style="width:35%"><?= e($f['label']) ?></th><td><?= nl2br(e($row->{$f['name']} ?? '')) ?></td></tr>
<?php endforeach; ?>
</table>
<p style="margin-top:32px">Petugas: <?= e($this->session->userdata('nama')) ?></p>
<button onclick="window.print()">Cetak / Simpan PDF</button>
</body></html>
