<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
    public function __construct() { parent::__construct(); $this->load->model('Simrs_model'); }
    private function catat($username, $berhasil) {
        if ($this->db->table_exists('login_attempt')) {
            $this->db->insert('login_attempt', array('username' => $username,
                'ip' => $this->input->ip_address(), 'berhasil' => $berhasil ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s')));
        }
    }
    private function terkunci($username) {
        if (!$this->db->table_exists('login_attempt')) return FALSE;
        $gagal = $this->db->where('username', $username)->where('berhasil', 0)
            ->where('created_at >', date('Y-m-d H:i:s', time() - 900))
            ->count_all_results('login_attempt');
        return $gagal >= 5;
    }
    public function login() {
        if ($this->session->userdata('user_id')) redirect('dashboard');
        if ($this->input->post()) {
            $username = $this->input->post('username', TRUE);
            if ($this->terkunci($username)) {
                $this->session->set_flashdata('error',
                    'Akun terkunci sementara karena terlalu banyak percobaan gagal. Coba lagi 15 menit.');
                redirect('auth/login');
            }
            $user = $this->Simrs_model->user_by_username($username);
            if ($user && password_verify($this->input->post('password'), $user->password)) {
                $this->catat($username, TRUE);
                if (!empty($user->totp_aktif) && !empty($user->totp_secret)) {
                    $this->session->set_userdata('pending_2fa_user_id', $user->id);
                    redirect('auth/verifikasi_2fa');
                }
                $this->session->set_userdata(array('user_id' => $user->id, 'nama' => $user->nama, 'role' => $user->role));
                $this->Simrs_model->audit('Login');
                redirect('dashboard');
            }
            $this->catat($username, FALSE);
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
        }
        $this->load->view('auth/login');
    }
    public function verifikasi_2fa() {
        $pending = $this->session->userdata('pending_2fa_user_id');
        if (!$pending) redirect('auth/login');
        if ($this->input->post()) {
            $this->load->library('totp');
            $user = $this->Simrs_model->get_by_id('users', $pending);
            if ($user && $this->totp->verify($user->totp_secret, $this->input->post('kode', TRUE))) {
                $this->session->unset_userdata('pending_2fa_user_id');
                $this->session->set_userdata(array('user_id' => $user->id, 'nama' => $user->nama, 'role' => $user->role));
                $this->Simrs_model->audit('Login dengan 2FA');
                redirect('dashboard');
            }
            $this->session->set_flashdata('error', 'Kode 2FA salah.');
            redirect('auth/verifikasi_2fa');
        }
        $this->load->view('auth/verifikasi_2fa');
    }
    public function logout() { $this->Simrs_model->audit('Logout'); $this->session->sess_destroy(); redirect('auth/login'); }
}
