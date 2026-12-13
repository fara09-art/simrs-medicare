<?php defined('BASEPATH') OR exit('No direct script access allowed');
class MY_Controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model('Simrs_model');
    }
    protected function render($view, $data = array()) {
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/main', $data);
    }
    protected function flash($msg, $type = 'success') { $this->session->set_flashdata($type, $msg); }
}
