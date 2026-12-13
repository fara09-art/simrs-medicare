<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'SIMRS MediCare') ?> - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body>
<div class="d-flex">
  <aside class="sidebar p-3">
    <h4 class="text-white mb-1">SIMRS MediCare</h4>
    <div class="text-white-50 small mb-4">CodeIgniter 3 &amp; MySQL</div>
    <nav class="nav flex-column gap-1">
      <?php $menu = array('dashboard'=>'Dashboard','pasien'=>'Data Pasien','pendaftaran'=>'Pendaftaran & Antrian',
        'rawat_jalan'=>'Rawat Jalan','rawat_inap'=>'Rawat Inap','farmasi'=>'Farmasi','kasir'=>'Kasir & Billing',
        'master'=>'Master Data','laporan'=>'Laporan & Audit');
      foreach ($menu as $url => $label): ?>
        <a class="nav-link <?= $this->uri->segment(1) === $url ? 'active' : '' ?>" href="<?= site_url($url) ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0"><?= e($title ?? '') ?></h3>
      <div class="text-end">
        <div><?= e($this->session->userdata('nama')) ?> <span class="badge bg-primary"><?= e($this->session->userdata('role')) ?></span></div>
        <a href="<?= site_url('profil') ?>" class="small">Ganti Password</a> &middot;
        <a href="<?= site_url('auth/logout') ?>" class="small">Keluar</a>
      </div>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= e($this->session->flashdata('success')) ?></div><?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body></html>
