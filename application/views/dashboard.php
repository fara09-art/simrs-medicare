<div class="row g-3 mb-4">
<?php $cards = array(
  array('Total Pasien', $total_pasien, 'primary'), array('Kunjungan Hari Ini', $kunjungan_hari_ini, 'success'),
  array('Menunggu Antrian', $menunggu, 'warning'), array('Pasien Rawat Inap', $rawat_inap, 'info'),
  array('Tagihan Belum Lunas', $tagihan_belum_lunas, 'danger'), array('Total Pendapatan', rupiah($pendapatan), 'dark'));
foreach ($cards as $c): ?>
  <div class="col-md-4 col-xl-2"><div class="card border-<?= $c[2] ?> h-100"><div class="card-body">
    <div class="text-muted small"><?= $c[0] ?></div><div class="fs-4 fw-bold"><?= $c[1] ?></div>
  </div></div></div>
<?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-lg-5"><div class="card"><div class="card-header">Kunjungan per Poli</div>
    <div class="card-body"><canvas id="chartPoli" data-labels='<?= $chart_labels ?>' data-values='<?= $chart_data ?>'></canvas></div></div></div>
  <div class="col-lg-7"><div class="card"><div class="card-header">Antrian Hari Ini</div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Antrian</th><th>Pasien</th><th>Poli</th><th>Dokter</th><th>Status</th></tr></thead><tbody>
      <?php if (!$antrian): ?><tr><td colspan="5" class="text-center text-muted">Belum ada kunjungan hari ini.</td></tr><?php endif; ?>
      <?php foreach ($antrian as $a): ?><tr><td><strong><?= e($a->no_antrian) ?></strong></td>
        <td><?= e($a->nama_pasien) ?><div class="small text-muted"><?= e($a->no_rm) ?></div></td>
        <td><?= e($a->nama_poli) ?></td><td><?= e($a->nama_dokter) ?></td><td><?= badge_status($a->status) ?></td></tr><?php endforeach; ?>
      </tbody></table></div></div></div>
</div>
