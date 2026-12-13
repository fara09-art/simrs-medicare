<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Pendaftaran extends MY_Controller {
    public function index() {
        $data = array('title' => 'Pendaftaran & Antrian',
            'kunjungan' => $this->Simrs_model->kunjungan_list(date('Y-m-d')),
            'pasien' => $this->Simrs_model->get_all('pasien', 'nama ASC'),
            'poli' => $this->Simrs_model->get_all('poli', 'nama ASC'),
            'dokter' => $this->Simrs_model->dokter_list());
        $this->render('pendaftaran/index', $data);
    }
    public function simpan() {
        $pasien_id = (int)$this->input->post('pasien_id'); $poli_id = (int)$this->input->post('poli_id');
        $dokter_id = (int)$this->input->post('dokter_id');
        if (!$pasien_id || !$poli_id || !$dokter_id) { $this->flash('Pasien, poli, dan dokter wajib dipilih.', 'error'); redirect('pendaftaran'); }
        $poli = $this->Simrs_model->get_by_id('poli', $poli_id);
        $urut = $this->Simrs_model->count('kunjungan', array('poli_id' => $poli_id, 'tanggal' => date('Y-m-d'))) + 1;
        $no_antrian = $poli->kode . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
        $id = $this->Simrs_model->insert('kunjungan', array('pasien_id' => $pasien_id, 'poli_id' => $poli_id,
            'dokter_id' => $dokter_id, 'tanggal' => date('Y-m-d'), 'no_antrian' => $no_antrian,
            'keluhan' => $this->input->post('keluhan', TRUE), 'penjamin' => $this->input->post('penjamin', TRUE),
            'status' => 'Menunggu', 'created_at' => date('Y-m-d H:i:s')));
        $this->Simrs_model->buat_tagihan($pasien_id, $id, array(
            array('deskripsi' => 'Biaya pendaftaran', 'jumlah' => 1, 'harga' => 25000),
            array('deskripsi' => 'Konsultasi ' . $poli->nama, 'jumlah' => 1, 'harga' => 75000)));
        $this->Simrs_model->audit('Pendaftaran antrian ' . $no_antrian);
        $this->flash('Pendaftaran berhasil. Nomor antrian: ' . $no_antrian);
        redirect('pendaftaran');
    }
    public function panggil($id) { $this->Simrs_model->update('kunjungan', $id, array('status' => 'Diperiksa')); redirect('rawat_jalan'); }
    public function batal($id) { $this->Simrs_model->update('kunjungan', $id, array('status' => 'Batal')); $this->flash('Kunjungan dibatalkan.'); redirect('pendaftaran'); }
}
