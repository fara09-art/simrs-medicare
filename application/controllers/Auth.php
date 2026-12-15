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
    /** Daftar akun baru. Pendaftar pertama (belum ada admin selain akun contoh)
        otomatis menjadi admin dan langsung masuk; pendaftar berikutnya
        memilih role non-admin dan menunggu diaktifkan Administrator, supaya
        orang asing tidak bisa langsung masuk ke data rumah sakit. */
    public function daftar() {
        if ($this->session->userdata('user_id')) redirect('dashboard');
        $admin_nyata = $this->db->where('role', 'admin')->where('aktif', 1)
            ->where_not_in('username', array('admin'))->count_all_results('users');
        $pertama = $admin_nyata === 0;
        if ($this->input->post()) {
            $nama = trim((string)$this->input->post('nama', TRUE));
            $username = trim((string)$this->input->post('username', TRUE));
            $password = (string)$this->input->post('password');
            $konfirmasi = (string)$this->input->post('konfirmasi');
            $role_pilihan = array('pendaftaran', 'dokter', 'perawat', 'kasir', 'farmasi',
                'laboratorium', 'radiologi', 'igd', 'gizi', 'logistik', 'sdm',
                'akuntansi', 'coder', 'manajemen');
            $role = $pertama ? 'admin'
                : (in_array($this->input->post('role', TRUE), $role_pilihan)
                    ? $this->input->post('role', TRUE) : 'pendaftaran');
            if (!$nama || !$username || strlen($password) < 8) {
                $this->session->set_flashdata('error',
                    'Nama, username, dan password minimal 8 karakter wajib diisi.');
                redirect('auth/daftar');
            }
            if ($password !== $konfirmasi) {
                $this->session->set_flashdata('error', 'Konfirmasi password tidak sama.');
                redirect('auth/daftar');
            }
            if ($this->db->where('username', $username)->count_all_results('users')) {
                $this->session->set_flashdata('error', 'Username sudah dipakai, pilih yang lain.');
                redirect('auth/daftar');
            }
            $id = $this->Simrs_model->insert('users', array('nama' => $nama,
                'username' => $username,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => $role, 'aktif' => $pertama ? 1 : 0));
            $this->Simrs_model->audit('Daftar akun baru sebagai ' . $role
                . ($pertama ? '' : ' (menunggu aktivasi admin)'));
            if (!$pertama) {
                $this->session->set_flashdata('success',
                    'Pendaftaran diterima. Akunmu menunggu diaktifkan Administrator '
                    . 'di Master Data > Pengguna & Hak Akses sebelum bisa masuk.');
                redirect('auth/login');
            }
            $this->session->set_userdata(array('user_id' => $id, 'nama' => $nama, 'role' => $role));
            redirect('dashboard');
        }
        $this->load->view('auth/daftar', array('pertama' => $pertama));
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
