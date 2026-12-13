<div class="card"><div class="card-header">Daftar Kunjungan Rawat Jalan Hari Ini</div>
<div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Antrian</th><th>Pasien</th><th>Poli / Dokter</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$kunjungan): ?><tr><td colspan="6" class="text-center text-muted">Belum ada kunjungan. Daftarkan pasien di menu Pendaftaran.</td></tr><?php endif; ?>
<?php foreach ($kunjungan as $k): ?><tr><td><strong><?= e($k->no_antrian) ?></strong></td>
<td><?= e($k->nama_pasien) ?><div class="small text-muted"><?= e($k->no_rm) ?></div></td>
<td><?= e($k->nama_poli) ?><div class="small text-muted"><?= e($k->nama_dokter) ?></div></td>
<td><?= e($k->keluhan) ?></td><td><?= badge_status($k->status) ?></td>
<td><a class="btn btn-sm btn-primary" href="<?= site_url('rawat_jalan/periksa/'.$k->id) ?>"><?= $k->status === 'Selesai' ? 'Lihat RM' : 'Periksa' ?></a></td></tr><?php endforeach; ?>
</tbody></table></div></div>
