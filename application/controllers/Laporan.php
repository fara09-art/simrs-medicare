<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Laporan extends MY_Controller {
    public function index() {
        $data = array('title' => 'Laporan',
            'per_poli' => $this->Simrs_model->kunjungan_per_poli(),
            'total_pasien' => $this->Simrs_model->count('pasien'),
            'total_kunjungan' => $this->Simrs_model->count('kunjungan'),
            'pendapatan' => $this->Simrs_model->pendapatan(),
            'tagihan_belum_lunas' => $this->Simrs_model->count('tagihan', array('status' => 'Belum Lunas')),
            'audit' => $this->db->select('audit_log.*, users.nama')->from('audit_log')
                ->join('users', 'users.id = audit_log.user_id', 'left')
                ->order_by('audit_log.id DESC')->limit(20)->get()->result());
        $this->render('laporan/index', $data);
    }
    public function ekspor_csv() {
        $rows = $this->Simrs_model->kunjungan_list();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan-kunjungan.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, array('Tanggal', 'No Antrian', 'No RM', 'Pasien', 'Poli', 'Dokter', 'Penjamin', 'Status'));
        foreach ($rows as $r) fputcsv($out, array($r->tanggal, $r->no_antrian, $r->no_rm, $r->nama_pasien,
            $r->nama_poli, $r->nama_dokter, $r->penjamin, $r->status));
        fclose($out);
    }
    public function ekspor_excel() {
        $rows = $this->Simrs_model->kunjungan_list();
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan-kunjungan.xls');
        echo "<table border=1><tr><th>Tanggal</th><th>No Antrian</th><th>No RM</th><th>Pasien</th>"
            . "<th>Poli</th><th>Dokter</th><th>Penjamin</th><th>Status</th></tr>";
        foreach ($rows as $r) {
            echo '<tr><td>' . e($r->tanggal) . '</td><td>' . e($r->no_antrian) . '</td><td>' . e($r->no_rm)
                . '</td><td>' . e($r->nama_pasien) . '</td><td>' . e($r->nama_poli) . '</td><td>'
                . e($r->nama_dokter) . '</td><td>' . e($r->penjamin) . '</td><td>' . e($r->status) . '</td></tr>';
        }
        echo '</table>';
    }
}
