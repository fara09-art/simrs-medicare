<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Kartu Pasien</title>
<style>body{font-family:Arial}.kartu{width:340px;border:2px solid #0d6efd;border-radius:12px;padding:18px}
h3{margin:0;color:#0d6efd}.rm{font-size:22px;font-weight:bold;letter-spacing:1px}</style></head>
<body onload="window.print()"><div class="kartu"><h3>SIMRS MediCare</h3><div>Kartu Pasien</div><hr>
<div class="rm"><?= e($pasien->no_rm) ?></div><div><strong><?= e($pasien->nama) ?></strong></div>
<div>Tgl lahir: <?= tgl($pasien->tanggal_lahir) ?> | Gol. darah: <?= e($pasien->golongan_darah) ?></div>
<div>Alergi: <?= e($pasien->alergi ?: '-') ?></div></div></body></html>
