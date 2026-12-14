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
        // Skema bintang: dimensi waktu/poli/dokter + fakta kunjungan (Bab 44)
        if ($this->db->table_exists('dm_fakta_kunjungan')) {
            foreach ($this->Simrs_model->get_all('poli') as $poli) {
                $ada = $this->db->get_where('dm_dim_poli', array('poli_id' => $poli->id))->row();
                if (!$ada) $this->db->insert('dm_dim_poli', array('poli_id' => $poli->id, 'nama_poli' => $poli->nama));
            }
            foreach ($this->Simrs_model->get_all('dokter') as $dokter) {
                $ada = $this->db->get_where('dm_dim_dokter', array('dokter_id' => $dokter->id))->row();
                if (!$ada) $this->db->insert('dm_dim_dokter', array('dokter_id' => $dokter->id, 'nama_dokter' => $dokter->nama));
            }
            $this->db->truncate('dm_fakta_kunjungan');
            $fakta = $this->db->select('tanggal, poli_id, dokter_id, COUNT(*) AS jumlah')
                ->from('kunjungan')->group_by(array('tanggal', 'poli_id', 'dokter_id'))->get()->result();
            foreach ($fakta as $f) {
                $ada = $this->db->get_where('dm_dim_waktu', array('tanggal' => $f->tanggal))->row();
                if (!$ada) $this->db->insert('dm_dim_waktu', array('tanggal' => $f->tanggal,
                    'tahun' => (int)substr($f->tanggal, 0, 4), 'bulan' => (int)substr($f->tanggal, 5, 2),
                    'hari' => (int)substr($f->tanggal, 8, 2)));
                $this->db->insert('dm_fakta_kunjungan', array('tanggal' => $f->tanggal,
                    'poli_id' => $f->poli_id, 'dokter_id' => $f->dokter_id,
                    'jumlah_kunjungan' => (int)$f->jumlah));
            }
        }
        $this->Simrs_model->audit('ETL data mart');
        return $n;
    }
}
