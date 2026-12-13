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
            if (strlen((string)$this->input->post('password')) < 8) { $this->flash('Password pengguna minimal 8 karakter.', 'error'); redirect('master'); }
            if ($this->db->get_where('users', array('username' => $this->input->post('username', TRUE)))->row()) {
                $this->flash('Username sudah dipakai, pilih username lain.', 'error'); redirect('master');
            }
            $this->Simrs_model->insert('users', array('nama' => $this->input->post('nama', TRUE),
                'username' => $this->input->post('username', TRUE),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'role' => $this->input->post('role', TRUE), 'aktif' => 1));
            $this->Simrs_model->audit('Tambah pengguna '.$this->input->post('username', TRUE));
        }
        $this->flash('Data master ditambahkan.');
        redirect('master');
    }
    private function khusus_admin() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->flash('Hanya admin yang dapat mengelola akun pengguna.', 'error'); redirect('master');
        }
    }
    public function reset_password($id) {
        $this->khusus_admin();
        $user = $this->Simrs_model->get_by_id('users', (int)$id);
        if (!$user) { $this->flash('Pengguna tidak ditemukan.', 'error'); redirect('master'); }
        $baru = (string)$this->input->post('password_baru');
        if (strlen($baru) < 8) { $this->flash('Password baru minimal 8 karakter.', 'error'); redirect('master'); }
        if ($baru !== $this->input->post('password_konfirmasi')) {
            $this->flash('Konfirmasi password baru tidak sama.', 'error'); redirect('master');
        }
        $this->Simrs_model->update('users', $user->id, array(
            'password' => password_hash($baru, PASSWORD_BCRYPT)));
        $this->Simrs_model->audit('Reset password pengguna '.$user->username);
        $this->flash('Password pengguna '.$user->username.' berhasil direset.');
        redirect('master');
    }
    public function toggle_user($id) {
        $this->khusus_admin();
        $user = $this->Simrs_model->get_by_id('users', (int)$id);
        if (!$user) { $this->flash('Pengguna tidak ditemukan.', 'error'); redirect('master'); }
        if ((int)$user->id === (int)$this->session->userdata('user_id')) {
            $this->flash('Akun yang sedang dipakai tidak dapat dinonaktifkan.', 'error'); redirect('master');
        }
        if ($user->aktif && $user->role === 'admin'
            && $this->Simrs_model->count('users', array('role' => 'admin', 'aktif' => 1)) <= 1) {
            $this->flash('Admin aktif terakhir tidak dapat dinonaktifkan. Buat admin lain dulu.', 'error'); redirect('master');
        }
        $aktif = $user->aktif ? 0 : 1;
        $this->Simrs_model->update('users', $user->id, array('aktif' => $aktif));
        $this->Simrs_model->audit(($aktif ? 'Aktifkan' : 'Nonaktifkan').' pengguna '.$user->username);
        $this->flash('Pengguna '.$user->username.($aktif ? ' diaktifkan kembali.' : ' dinonaktifkan dan tidak dapat login.'));
        redirect('master');
    }
    public function hapus($jenis, $id) {
        $tabel = array('poli' => 'poli', 'dokter' => 'dokter', 'kamar' => 'kamar');
        if (isset($tabel[$jenis])) $this->Simrs_model->delete($tabel[$jenis], $id);
        $this->flash('Data master dihapus.');
        redirect('master');
    }
}
