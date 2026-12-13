<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Data mart & dashboard eksekutif (Bab 44): ETL harian idempoten. */
class Datamart extends MY_Controller {
    public function index() {
        $rows = $this->db->table_exists('dm_kunjungan_harian')
            ? $this->db->order_by('tanggal', 'DESC')->limit(30)->get('dm_kunjungan_harian')->result()
            : array();
        $this->render('datamart/index', array('title' => 'Data Mart Eksekutif', 'rows' => $rows));
    }
    public function etl() {
        $hasil = $this->jalankan_etl();
        $this->flash('ETL selesai: ' . $hasil . ' hari teragregasi ke data mart.');
        redirect('datamart');
    }
    public function jalankan_etl() {
        $hari = $this->db->select('tanggal, COUNT(*) AS total')
            ->from('kunjungan')->group_by('tanggal')->get()->result();
        $n = 0;
        foreach ($hari as $h) {
            $pendapatan = $this->db->select_sum('pembayaran.jumlah')
                ->from('pembayaran')
                ->where('DATE(pembayaran.created_at)', $h->tanggal)
                ->get()->row();
            $data = array('tanggal' => $h->tanggal, 'total_kunjungan' => (int)$h->total,
                'total_pasien' => $this->Simrs_model->count('pasien'),
                'pendapatan' => $pendapatan && $pendapatan->jumlah ? (float)$pendapatan->jumlah : 0,
                'updated_at' => date('Y-m-d H:i:s'));
            $ada = $this->db->get_where('dm_kunjungan_harian', array('tanggal' => $h->tanggal))->row();
            if ($ada) $this->db->where('tanggal', $h->tanggal)->update('dm_kunjungan_harian', $data);
            else $this->db->insert('dm_kunjungan_harian', $data);
            $n++;
        }
        $this->Simrs_model->audit('ETL data mart');
        return $n;
    }
}
