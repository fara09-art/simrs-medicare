<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Rawat_jalan extends MY_Controller {
    public function index() {
        $data = array('title' => 'Rawat Jalan', 'kunjungan' => $this->Simrs_model->kunjungan_list(date('Y-m-d')));
        $this->render('rawat_jalan/index', $data);
    }
    public function periksa($id) {
        $kunjungan = $this->Simrs_model->kunjungan_detail($id);
        if (!$kunjungan) show_404();
        if ($this->input->post()) {
            $this->Simrs_model->insert('rekam_medis', array('kunjungan_id' => $id,
                'subjektif' => $this->input->post('subjektif', TRUE), 'objektif' => $this->input->post('objektif', TRUE),
                'diagnosa' => $this->input->post('diagnosa', TRUE), 'tindakan' => $this->input->post('tindakan', TRUE),
                'resep' => $this->input->post('resep', TRUE), 'created_at' => date('Y-m-d H:i:s')));
            $this->Simrs_model->update('kunjungan', $id, array('status' => 'Selesai'));
            $biaya = (float)$this->input->post('biaya_tindakan');
            if ($biaya > 0) $this->Simrs_model->tambah_detail_tagihan_kunjungan($id, 'Tindakan medis', 1, $biaya);
            $this->Simrs_model->audit('Pemeriksaan kunjungan #' . $id);
            $this->flash('Rekam medis tersimpan, pemeriksaan selesai. Tagihan dapat diproses di Kasir.');
            redirect('rawat_jalan');
        }
        $data = array('title' => 'Pemeriksaan', 'k' => $kunjungan,
            'rm' => $this->db->get_where('rekam_medis', array('kunjungan_id' => $id))->result());
        $this->render('rawat_jalan/periksa', $data);
    }
}
