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
            $this->load->library('notifikasi_sender');
            $hasil = $this->notifikasi_sender->kirim($r->kanal, $r->tujuan, $r->judul, $r->pesan);
            $status = $hasil['ok'] ? 'Terkirim' : 'Antrian';
            if ($hasil['ok']) {
                $this->db->where('id', $r->id)->update('notifikasi', array('status' => $status));
            }
            echo '[' . $r->kanal . '] ke ' . $r->tujuan . ': ' . $r->judul
                . ' -> ' . $status . ' (' . $hasil['pesan'] . ")\n";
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
        $this->load->library('satusehat_client');
        $rows = $this->db->get_where('satusehat_antrian', array('status' => 'Antrian'))->result();
        foreach ($rows as $r) {
            $hasil = $this->satusehat_client->kirim_resource($r->resource, $r->payload);
            if ($hasil['ok']) {
                $this->db->where('id', $r->id)->update('satusehat_antrian',
                    array('status' => 'Terkirim', 'respons' => $hasil['mentah']));
            }
            echo 'Resource ' . $r->resource . ' ref ' . $r->referensi . ': '
                . ($hasil['ok'] ? 'terkirim' : $hasil['pesan']) . "\n";
        }
        echo count($rows) . " resource diproses.\n";
    }
    public function buat_kunci_vapid() {
        $this->load->library('web_push');
        $kunci = Web_push::buat_kunci();
        echo "VAPID_PUBLIC_KEY=" . $kunci['public'] . "\n";
        echo "VAPID_PRIVATE_KEY=" . $kunci['private'] . "\n";
        echo "Simpan sebagai environment variable di server, jangan commit ke GitHub.\n";
    }
    public function push() {
        $this->load->library('web_push');
        $rows = $this->db->get('push_subscription')->result();
        foreach ($rows as $r) {
            $hasil = $this->web_push->kirim($r->endpoint);
            echo 'Push user #' . $r->user_id . ': ' . $hasil['pesan'] . "\n";
            if (isset($hasil['kode']) && in_array($hasil['kode'], array(404, 410))) {
                $this->db->where('id', $r->id)->delete('push_subscription');
                echo "  langganan kedaluwarsa dihapus.\n";
            }
        }
        echo count($rows) . " langganan diproses.\n";
    }
    public function bpjs() {
        $this->load->library('bpjs_client');
        $rows = $this->db->get_where('bpjs_sep', array('status' => 'Draft'))->result();
        foreach ($rows as $r) {
            $peserta = $this->bpjs_client->peserta_by_kartu($r->no_kartu);
            if ($peserta['ok']) {
                $this->db->where('id', $r->id)->update('bpjs_sep',
                    array('status' => 'Terkirim', 'respons' => $peserta['mentah']));
            }
            echo 'SEP ' . $r->pasien . ' kartu ' . $r->no_kartu . ': '
                . ($peserta['ok'] ? 'peserta terverifikasi BPJS' : $peserta['pesan']) . "\n";
        }
        echo count($rows) . " data BPJS diproses.\n";
    }
}
