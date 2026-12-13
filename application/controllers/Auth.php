<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
    public function __construct() { parent::__construct(); $this->load->model('Simrs_model'); }
    public function login() {
        if ($this->session->userdata('user_id')) redirect('dashboard');
        if ($this->input->post()) {
            $user = $this->Simrs_model->user_by_username($this->input->post('username', TRUE));
            if ($user && password_verify($this->input->post('password'), $user->password)) {
                $this->session->set_userdata(array('user_id' => $user->id, 'nama' => $user->nama, 'role' => $user->role));
                $this->Simrs_model->audit('Login');
                redirect('dashboard');
            }
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
        }
        $this->load->view('auth/login');
    }
    public function logout() { $this->Simrs_model->audit('Logout'); $this->session->sess_destroy(); redirect('auth/login'); }
}
