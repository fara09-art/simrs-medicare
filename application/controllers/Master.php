<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Master extends MY_Controller {
    public function index() {
        $data = array('title' => 'Master Data',
            'poli' => $this->Simrs_model->get_all('poli', 'nama ASC'),
            'dokter' => $this->Simrs_model->dokter_list(),
            'kamar' => $this->Simrs_model->get_all('kamar', 'nama ASC'),
            'users' => $this->Simrs_model->get_all('users', 'nama ASC'));
        $this->render('master/index', $data);
    }
    public function simpan($jenis) {
        if ($jenis === 'poli') $this->Simrs_model->insert('poli', array(
            'kode' => strtoupper($this->input->post('kode', TRUE)), 'nama' => $this->input->post('nama', TRUE)));
        elseif ($jenis === 'dokter') $this->Simrs_model->insert('dokter', array(
            'nama' => $this->input->post('nama', TRUE), 'poli_id' => (int)$this->input->post('poli_id'),
            'spesialisasi' => $this->input->post('spesialisasi', TRUE)));
        elseif ($jenis === 'kamar') $this->Simrs_model->insert('kamar', array(
            'nama' => $this->input->post('nama', TRUE), 'kelas' => $this->input->post('kelas', TRUE),
            'kapasitas' => (int)$this->input->post('kapasitas'), 'terisi' => 0,
            'tarif' => (float)$this->input->post('tarif')));
        elseif ($jenis === 'user') {
            if ($this->session->userdata('role') !== 'admin') { $this->flash('Hanya admin yang dapat menambah pengguna.', 'error'); redirect('master'); }
            $this->Simrs_model->insert('users', array('nama' => $this->input->post('nama', TRUE),
                'username' => $this->input->post('username', TRUE),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role' => $this->input->post('role', TRUE), 'aktif' => 1));
        }
        $this->flash('Data master ditambahkan.');
        redirect('master');
    }
    public function hapus($jenis, $id) {
        $tabel = array('poli' => 'poli', 'dokter' => 'dokter', 'kamar' => 'kamar');
        if (isset($tabel[$jenis])) $this->Simrs_model->delete($tabel[$jenis], $id);
        $this->flash('Data master dihapus.');
        redirect('master');
    }
}
