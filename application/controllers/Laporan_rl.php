<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pelaporan Kemenkes RL SIRS & Indikator Nasional Mutu (Bab 42). */
class Laporan_rl extends MY_Controller {
    private function data_rl() {
        $total_kunjungan = $this->Simrs_model->count('kunjungan');
        $selesai = $this->Simrs_model->count('kunjungan', array('status' => 'Selesai'));
        $rawat_inap = $this->Simrs_model->count('rawat_inap');
        $pulang = $this->Simrs_model->count('rawat_inap', array('status' => 'Pulang'));
        return array(
            'RL 1.1 Data Dasar RS' => array('Total pasien terdaftar' => $this->Simrs_model->count('pasien'),
                'Total dokter' => $this->Simrs_model->count('dokter'),
                'Total kamar' => $this->Simrs_model->count('kamar')),
            'RL 2 Ketenagaan' => array('Total pengguna sistem' => $this->Simrs_model->count('users')),
            'RL 3 Pelayanan' => array('Total kunjungan rawat jalan' => $total_kunjungan,
                'Kunjungan selesai' => $selesai, 'Total rawat inap' => $rawat_inap,
                'Pasien pulang' => $pulang),
            'RL 4 Morbiditas' => array('Rekam medis tercatat' => $this->Simrs_model->count('rekam_medis')),
            'RL 5 Bulanan' => array('Kunjungan bulan ini' => $this->Simrs_model->count('kunjungan'),
                'Tagihan belum lunas' => $this->Simrs_model->count('tagihan', array('status' => 'Belum Lunas'))),
            'Indikator Nasional Mutu' => array(
                'Ketepatan penyelesaian kunjungan (%)' => $total_kunjungan ? round($selesai / $total_kunjungan * 100, 1) : 0,
                'Kepulangan pasien rawat inap (%)' => $rawat_inap ? round($pulang / $rawat_inap * 100, 1) : 0),
        );
    }
    public function index() {
        $this->render('laporan/rl', array('title' => 'Laporan RL & Mutu', 'rl' => $this->data_rl()));
    }
    public function ekspor() {
        $sheets = array();
        foreach ($this->data_rl() as $laporan => $items) {
            $nama_sheet = substr(strtok($laporan, ' '), 0, 31);
            if (strpos($laporan, 'RL') === 0) {
                $bagian = explode(' ', $laporan);
                $nama_sheet = $bagian[0] . ' ' . $bagian[1];
            } else {
                $nama_sheet = 'Indikator Mutu';
            }
            $rows = array(array($laporan), array('Indikator', 'Nilai'));
            foreach ($items as $indikator => $nilai) $rows[] = array($indikator, $nilai);
            $sheets[$nama_sheet] = $rows;
        }
        $this->load->library('xlsx_writer');
        $this->xlsx_writer->unduh('laporan-rl-simrs.xlsx', $sheets);
    }
}
