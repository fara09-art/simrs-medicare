<a class="btn btn-success btn-sm mb-3" href="<?= site_url('laporan_rl/ekspor') ?>">Ekspor Laporan RL (Excel)</a>
<?php foreach ($rl as $laporan => $items): ?>
<div class="card mb-3"><div class="card-header"><?= e($laporan) ?></div><div class="card-body">
<table class="table table-sm mb-0"><tbody>
<?php foreach ($items as $indikator => $nilai): ?>
<tr><td><?= e($indikator) ?></td><td class="text-end fw-bold"><?= e($nilai) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php endforeach; ?>
