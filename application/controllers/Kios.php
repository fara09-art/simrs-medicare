<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Anjungan pasien mandiri / kios antrian loket (Bab 35). */
class Kios extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Simrs_model');
        $this->load->helper(array('url', 'form', 'app'));
    }
    public function index() {
        $antrian = $this->db->order_by('id', 'DESC')->limit(10)->get('antrian_loket')->result();
        $this->load->view('kios/index', array('antrian' => $antrian,
            'sukses' => $this->session->flashdata('sukses')));
    }
    public function ambil() {
        $layanan = $this->input->post('layanan', TRUE) ?: 'Pendaftaran';
        $prefix = strtoupper(substr($layanan, 0, 1));
        $urut = $this->Simrs_model->count('antrian_loket',
            array('layanan' => $layanan)) + 1;
        $nomor = $prefix . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
        $this->db->insert('antrian_loket', array('nomor' => $nomor, 'layanan' => $layanan,
            'pasien' => $this->input->post('pasien', TRUE),
            'loket' => 'Loket 1', 'waktu_ambil' => date('Y-m-d H:i:s'),
            'status' => 'Menunggu', 'created_at' => date('Y-m-d H:i:s')));
        $this->session->set_flashdata('sukses', 'Nomor antrian Anda: ' . $nomor);
        redirect('kios');
    }
}
