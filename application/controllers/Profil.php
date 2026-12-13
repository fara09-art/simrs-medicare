<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Profil extends MY_Controller {
    public function index() {
        $this->render('profil/index', array('title' => 'Ganti Password'));
    }
    public function ganti_password() {
        $user = $this->Simrs_model->get_by_id('users', $this->session->userdata('user_id'));
        $lama = (string)$this->input->post('password_lama');
        $baru = (string)$this->input->post('password_baru');
        $konfirmasi = (string)$this->input->post('password_konfirmasi');
        if (!$user || !password_verify($lama, $user->password)) {
            $this->flash('Password lama tidak cocok.', 'error'); redirect('profil');
        }
        if (strlen($baru) < 8) {
            $this->flash('Password baru minimal 8 karakter.', 'error'); redirect('profil');
        }
        if ($baru !== $konfirmasi) {
            $this->flash('Konfirmasi password baru tidak sama.', 'error'); redirect('profil');
        }
        $this->Simrs_model->update('users', $user->id, array(
            'password' => password_hash($baru, PASSWORD_BCRYPT)));
        $this->Simrs_model->audit('Ganti password akun sendiri');
        $this->flash('Password berhasil diganti. Gunakan password baru pada login berikutnya.');
        redirect('profil');
    }
}
