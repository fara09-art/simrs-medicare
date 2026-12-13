<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Profil extends MY_Controller {
    public function index() {
        $this->load->library('totp');
        $user = $this->Simrs_model->get_by_id('users', $this->session->userdata('user_id'));
        $this->render('profil/index', array('title' => 'Profil & Keamanan', 'user' => $user,
            'otpauth' => ($user && !empty($user->totp_secret))
                ? $this->totp->otpauth_url($user->totp_secret, $user->username) : NULL));
    }
    public function aktifkan_2fa() {
        $this->load->library('totp');
        $user = $this->Simrs_model->get_by_id('users', $this->session->userdata('user_id'));
        $secret = $this->totp->generate_secret();
        $this->Simrs_model->update('users', $user->id, array(
            'totp_secret' => $secret, 'totp_aktif' => 1));
        $this->Simrs_model->audit('Aktifkan 2FA');
        $this->flash('2FA aktif. Simpan secret yang tampil di halaman ini ke aplikasi authenticator Anda sekarang.');
        redirect('profil');
    }
    public function nonaktifkan_2fa() {
        $user = $this->Simrs_model->get_by_id('users', $this->session->userdata('user_id'));
        if (!password_verify((string)$this->input->post('password'), $user->password)) {
            $this->flash('Password tidak cocok.', 'error'); redirect('profil');
        }
        $this->Simrs_model->update('users', $user->id, array(
            'totp_secret' => NULL, 'totp_aktif' => 0));
        $this->Simrs_model->audit('Nonaktifkan 2FA');
        $this->flash('2FA dinonaktifkan.');
        redirect('profil');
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
