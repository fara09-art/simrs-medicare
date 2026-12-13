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
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan-rl-simrs.xls');
        echo "<table border=1><tr><th>Laporan</th><th>Indikator</th><th>Nilai</th></tr>";
        foreach ($this->data_rl() as $laporan => $items) {
            foreach ($items as $indikator => $nilai) {
                echo '<tr><td>' . e($laporan) . '</td><td>' . e($indikator) . '</td><td>' . e($nilai) . '</td></tr>';
            }
        }
        echo '</table>';
    }
}
