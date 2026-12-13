<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Pasien extends MY_Controller {
    public function index() {
        $data = array('title' => 'Data Pasien', 'pasien' => $this->Simrs_model->get_all('pasien'));
        $this->render('pasien/index', $data);
    }
    public function tambah() { $this->form(); }
    public function edit($id) { $this->form($id); }
    private function form($id = NULL) {
        if ($this->input->post()) {
            $data = array(
                'nama' => $this->input->post('nama', TRUE), 'nik' => $this->input->post('nik', TRUE),
                'tanggal_lahir' => $this->input->post('tanggal_lahir', TRUE) ?: NULL,
                'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
                'golongan_darah' => $this->input->post('golongan_darah', TRUE),
                'telepon' => $this->input->post('telepon', TRUE), 'alamat' => $this->input->post('alamat', TRUE),
                'alergi' => $this->input->post('alergi', TRUE));
            if (!empty($data['nik']) && $this->db->field_exists('nik_hash', 'pasien')) {
                $data['nik_hash'] = hash('sha256', $data['nik']); // blind index (Bab 45)
            }
            if (!$data['nama']) { $this->flash('Nama pasien wajib diisi.', 'error'); redirect($id ? 'pasien/edit/'.$id : 'pasien/tambah'); }
            if ($id) { $this->Simrs_model->update('pasien', $id, $data); $this->flash('Data pasien diperbarui.'); }
            else {
                $data['no_rm'] = 'RM' . date('Ymd') . str_pad($this->Simrs_model->count('pasien') + 1, 4, '0', STR_PAD_LEFT);
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->Simrs_model->insert('pasien', $data);
                $this->flash('Pasien baru terdaftar dengan No. RM ' . $data['no_rm']);
            }
            $this->Simrs_model->audit(($id ? 'Ubah' : 'Tambah') . ' pasien ' . $data['nama']);
            redirect('pasien');
        }
        $data = array('title' => $id ? 'Edit Pasien' : 'Tambah Pasien',
                      'pasien' => $id ? $this->Simrs_model->get_by_id('pasien', $id) : NULL);
        $this->render('pasien/form', $data);
    }
    public function hapus($id) { $this->Simrs_model->delete('pasien', $id); $this->flash('Data pasien dihapus.'); redirect('pasien'); }
    public function kartu($id) {
        $data = array('pasien' => $this->Simrs_model->get_by_id('pasien', $id));
        $this->load->view('pasien/kartu', $data);
    }
}
