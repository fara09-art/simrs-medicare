<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Worker CLI (Bab 22, 34, 36, 39, 44). Contoh cron:
 * php index.php cli notifikasi
 * php index.php cli etl
 * php index.php cli booking_hangus
 */
class Cli extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->input->is_cli_request()) show_404();
        $this->load->model('Simrs_model');
    }
    public function notifikasi() {
        $rows = $this->db->get_where('notifikasi', array('status' => 'Antrian'))->result();
        foreach ($rows as $r) {
            // Kanal In-App langsung terkirim; Email/WhatsApp memakai SMTP/gateway
            // yang dikonfigurasi di server produksi (lihat docs/INTEGRASI.md).
            $status = ($r->kanal === 'In-App') ? 'Terkirim' : 'Antrian';
            if ($status === 'Terkirim') {
                $this->db->where('id', $r->id)->update('notifikasi', array('status' => $status));
            }
            echo '[' . $r->kanal . '] ke ' . $r->tujuan . ': ' . $r->judul . ' -> ' . $status . "\n";
        }
        echo count($rows) . " notifikasi diproses.\n";
    }
    public function etl() {
        $hari = $this->db->select('tanggal, COUNT(*) AS total')
            ->from('kunjungan')->group_by('tanggal')->get()->result();
        foreach ($hari as $h) {
            $data = array('tanggal' => $h->tanggal, 'total_kunjungan' => (int)$h->total,
                'total_pasien' => $this->Simrs_model->count('pasien'),
                'updated_at' => date('Y-m-d H:i:s'));
            $ada = $this->db->get_where('dm_kunjungan_harian', array('tanggal' => $h->tanggal))->row();
            if ($ada) $this->db->where('tanggal', $h->tanggal)->update('dm_kunjungan_harian', $data);
            else $this->db->insert('dm_kunjungan_harian', $data);
        }
        echo count($hari) . " hari teragregasi ke data mart.\n";
    }
    public function booking_hangus() {
        $this->db->where('tanggal <', date('Y-m-d'))->where('status', 'Booking')
            ->update('portal_booking', array('status' => 'Hangus'));
        echo $this->db->affected_rows() . " booking lama ditandai hangus.\n";
    }
    public function satusehat() {
        $rows = $this->db->get_where('satusehat_antrian', array('status' => 'Antrian'))->result();
        foreach ($rows as $r) {
            echo 'Resource ' . $r->resource . ' ref ' . $r->referensi
                . ": menunggu kredensial SATUSEHAT produksi.\n";
        }
        echo count($rows) . " resource dalam antrian.\n";
    }
}
