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
            'error' => $this->session->flashdata('error'));
        $this->load->view('portal/index', $data);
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
