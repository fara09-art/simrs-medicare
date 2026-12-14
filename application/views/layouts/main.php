<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0d6efd">
<link rel="manifest" href="<?= base_url('manifest.json') ?>">
<title><?= e($title ?? 'SIMRS MediCare') ?> - SIMRS MediCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body>
<div class="d-flex">
  <aside class="sidebar p-3">
    <h4 class="text-white mb-1">SIMRS MediCare</h4>
    <div class="text-white-50 small mb-3">CodeIgniter 3 &amp; MySQL</div>
    <nav class="nav flex-column gap-1">
      <?php
      $grup = array(
        'Utama' => array('dashboard'=>'Dashboard','pasien'=>'Data Pasien','pendaftaran'=>'Pendaftaran & Antrian',
          'rawat_jalan'=>'Rawat Jalan','rawat_inap'=>'Rawat Inap','farmasi'=>'Farmasi','kasir'=>'Kasir & Billing'),
        'Klinis Lanjutan' => array('modul/index/lab'=>'Laboratorium','modul/index/igd'=>'IGD & Triase',
          'modul/index/radiologi'=>'Radiologi','modul/index/operasi'=>'Kamar Operasi','modul/index/gizi'=>'Instalasi Gizi',
          'modul/index/cppt'=>'CPPT Rawat Inap','modul/index/bank_darah'=>'Bank Darah'),
        'Manajemen' => array('master'=>'Master Data','modul/index/penjamin'=>'Master Penjamin',
          'modul/index/tindakan'=>'Master Tindakan','modul/index/icd10'=>'Master ICD-10',
          'modul/index/logistik'=>'Gudang & Pengadaan','modul/index/kepegawaian'=>'Kepegawaian & Presensi',
          'modul/index/jasa_medis'=>'Jasa Medis','modul/index/akuntansi'=>'Akuntansi & Jurnal','keuangan'=>'Laporan Keuangan'),
        'Layanan Pasien' => array('modul/index/portal_booking'=>'Booking Portal Pasien','portal'=>'Portal Pasien (Publik)',
          'modul/index/kios'=>'Kios & Antrian Loket','kios'=>'Layar Kios (Publik)',
          'modul/index/notifikasi'=>'Notifikasi','modul/index/formulir'=>'Formulir Dinamis'),
        'Integrasi & Laporan' => array('modul/index/bpjs'=>'Bridging BPJS','modul/index/satusehat'=>'Integrasi SATUSEHAT',
          'modul/index/casemix'=>'Rekam Medis & Casemix','laporan'=>'Laporan & Audit','laporan_rl'=>'Laporan RL & Mutu',
          'datamart'=>'Data Mart Eksekutif','pengaturan'=>'Pengaturan, Cache & Backup'),
      );
      foreach ($grup as $nama_grup => $menu): ?>
        <div class="text-white-50 small text-uppercase mt-3 mb-1"><?= e($nama_grup) ?></div>
        <?php foreach ($menu as $url => $label):
          $aktif = (strpos($url, '/') !== FALSE)
            ? ($this->uri->segment(1) . '/' . $this->uri->segment(2) . '/' . $this->uri->segment(3) === $url)
            : ($this->uri->segment(1) === $url); ?>
          <a class="nav-link <?= $aktif ? 'active' : '' ?>" href="<?= site_url($url) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0"><?= e($title ?? '') ?></h3>
      <div class="text-end">
        <div><?= e($this->session->userdata('nama')) ?> <span class="badge bg-primary"><?= e($this->session->userdata('role')) ?></span></div>
        <span id="realtime-status" class="small text-muted"></span>
        <a href="<?= site_url('profil') ?>" class="small">Ganti Password &amp; 2FA</a> &middot;
        <a href="<?= site_url('auth/logout') ?>" class="small">Keluar</a>
      </div>
    </div>
    <?php if ($this->session->flashdata('success')): ?><div class="alert alert-success"><?= e($this->session->flashdata('success')) ?></div><?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?><div class="alert alert-danger"><?= e($this->session->flashdata('error')) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<script>
if (window.jQuery && jQuery.fn.DataTable) { jQuery('table.datatable').DataTable({pageLength:10, language:{search:'Cari:', lengthMenu:'Tampilkan _MENU_ data'}}); }
if ('serviceWorker' in navigator) { navigator.serviceWorker.register('<?= base_url('service-worker.js') ?>').catch(function(){}); }
document.querySelectorAll('button[onclick*="confirm"]').forEach(function(b){
  var pesan=b.getAttribute('onclick'); b.removeAttribute('onclick');
  b.addEventListener('click',function(ev){ ev.preventDefault();
    var form=b.closest('form');
    if(window.Swal){ Swal.fire({title:'Yakin?',text:'Data yang dihapus tidak bisa dikembalikan.',
      icon:'warning',showCancelButton:true,confirmButtonText:'Ya, hapus',cancelButtonText:'Batal'})
      .then(function(r){ if(r.isConfirmed && form) form.submit(); }); }
    else if(confirm('Hapus data ini?') && form) form.submit();
  });
});
try {
  var es = new EventSource('<?= site_url('realtime/stream') ?>');
  es.onmessage = function(ev) {
    var el = document.getElementById('realtime-status');
    if (el && ev.data) { el.textContent = ev.data; }
  };
} catch (e) {}
</script>
</body></html>
