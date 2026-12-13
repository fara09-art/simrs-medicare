<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends MY_Controller {
    public function index() {
        $hari_ini = date('Y-m-d');
        $per_poli = $this->Simrs_model->kunjungan_per_poli();
        $data = array(
            'title' => 'Dashboard',
            'total_pasien' => $this->Simrs_model->count('pasien'),
            'kunjungan_hari_ini' => $this->Simrs_model->count('kunjungan', array('tanggal' => $hari_ini)),
            'menunggu' => $this->Simrs_model->count('kunjungan', array('tanggal' => $hari_ini, 'status' => 'Menunggu')),
            'rawat_inap' => $this->Simrs_model->count('rawat_inap', array('status' => 'Dirawat')),
            'tagihan_belum_lunas' => $this->Simrs_model->count('tagihan', array('status' => 'Belum Lunas')),
            'pendapatan' => $this->Simrs_model->pendapatan(),
            'antrian' => $this->Simrs_model->kunjungan_list($hari_ini),
            'chart_labels' => json_encode(array_map(function($r){ return $r->nama; }, $per_poli)),
            'chart_data' => json_encode(array_map(function($r){ return (int)$r->total; }, $per_poli)),
        );
        $this->render('dashboard', $data);
    }
}
