<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Portal pasien publik (Bab 34): booking online, QR check-in, riwayat. */
class Portal extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Simrs_model');
        $this->load->helper(array('url', 'form', 'app'));
    }
    public function index() {
        $data = array('poli' => $this->Simrs_model->get_all('poli', 'nama ASC'),
            'dokter' => $this->Simrs_model->dokter_list(),
            'sukses' => $this->session->flashdata('sukses'),
            'kode_qr' => $this->session->flashdata('kode_qr'),
            'error' => $this->session->flashdata('error'));
        $this->load->view('portal/index', $data);
    }
    /** Langkah 1: kirim OTP ke telepon terdaftar (Bab 34). */
    public function minta_otp() {
        $no_rm = trim((string)$this->input->post('no_rm', TRUE));
        $telepon = trim((string)$this->input->post('telepon', TRUE));
        $pasien = $this->db->get_where('pasien', array('no_rm' => $no_rm))->row();
        if (!$pasien || preg_replace('/\D/', '', (string)$pasien->telepon) !== preg_replace('/\D/', '', $telepon)) {
            $this->session->set_flashdata('error', 'No. RM dan nomor telepon tidak cocok dengan data kami.');
            redirect('portal');
        }
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->session->set_userdata(array('otp_hash' => hash('sha256', $otp),
            'otp_no_rm' => $no_rm, 'otp_expired' => time() + 300));
        if ($this->db->table_exists('notifikasi')) {
            $this->db->insert('notifikasi', array('kanal' => 'WhatsApp', 'tujuan' => $telepon,
                'judul' => 'Kode OTP Portal Pasien',
                'pesan' => 'Kode OTP booking Anda: ' . $otp . ' (berlaku 5 menit).',
                'status' => 'Antrian', 'created_at' => date('Y-m-d H:i:s')));
        }
        $this->session->set_flashdata('sukses',
            'Kode OTP dikirim ke nomor telepon Anda (berlaku 5 menit). '
            . 'Untuk demo tanpa gateway WhatsApp, petugas dapat melihatnya di menu Notifikasi.');
        redirect('portal');
    }
    public function booking() {
        $no_rm = trim((string)$this->input->post('no_rm', TRUE));
        $telepon = trim((string)$this->input->post('telepon', TRUE));
        $pasien = $this->db->get_where('pasien', array('no_rm' => $no_rm))->row();
        // Penautan RM: nomor RM harus cocok dengan nomor telepon terdaftar
        if (!$pasien || preg_replace('/\D/', '', (string)$pasien->telepon) !== preg_replace('/\D/', '', $telepon)) {
            $this->session->set_flashdata('error', 'No. RM dan nomor telepon tidak cocok dengan data kami.');
            redirect('portal');
        }
        // Verifikasi OTP bila pasien sudah memintanya
        $otp_input = trim((string)$this->input->post('otp', TRUE));
        if ($this->session->userdata('otp_hash')) {
            if (time() > (int)$this->session->userdata('otp_expired')
                || !hash_equals($this->session->userdata('otp_hash'), hash('sha256', $otp_input))) {
                $this->session->set_flashdata('error', 'Kode OTP salah atau kedaluwarsa. Minta kode baru.');
                redirect('portal');
            }
            $this->session->unset_userdata(array('otp_hash', 'otp_no_rm', 'otp_expired'));
        }
        $kode = 'QR-' . strtoupper(substr(md5(uniqid('', TRUE)), 0, 8));
        $this->db->insert('portal_booking', array(
            'no_rm' => $no_rm, 'pasien' => $pasien->nama,
            'poli' => $this->input->post('poli', TRUE),
            'dokter' => $this->input->post('dokter', TRUE),
            'tanggal' => $this->input->post('tanggal', TRUE) ?: date('Y-m-d'),
            'kode_checkin' => $kode, 'telepon' => $telepon,
            'status' => 'Booking', 'created_at' => date('Y-m-d H:i:s')));
        $this->session->set_flashdata('sukses',
            'Booking berhasil untuk ' . $pasien->nama . '. Kode check-in Anda: ' . $kode);
        $this->session->set_flashdata('kode_qr', $kode);
        redirect('portal');
    }
    public function riwayat() {
        $no_rm = trim((string)$this->input->get('no_rm', TRUE));
        $telepon = trim((string)$this->input->get('telepon', TRUE));
        $hasil = array();
        $pasien = $no_rm ? $this->db->get_where('pasien', array('no_rm' => $no_rm))->row() : NULL;
        if ($pasien && preg_replace('/\D/', '', (string)$pasien->telepon) === preg_replace('/\D/', '', $telepon)) {
            $hasil['pasien'] = $pasien;
            $hasil['kunjungan'] = $this->db->select('kunjungan.*, poli.nama AS nama_poli')
                ->from('kunjungan')->join('poli', 'poli.id = kunjungan.poli_id', 'left')
                ->where('kunjungan.pasien_id', $pasien->id)
                ->order_by('kunjungan.id', 'DESC')->get()->result();
            $hasil['booking'] = $this->db->get_where('portal_booking', array('no_rm' => $no_rm))->result();
            $hasil['tagihan'] = $this->db->get_where('tagihan', array('pasien_id' => $pasien->id))->result();
        }
        $this->load->view('portal/riwayat', array('hasil' => $hasil, 'no_rm' => $no_rm));
    }
}
