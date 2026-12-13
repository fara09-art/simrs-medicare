<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Kasir extends MY_Controller {
    public function index() {
        $data = array('title' => 'Kasir & Billing', 'tagihan' => $this->Simrs_model->tagihan_list());
        $this->render('kasir/index', $data);
    }
    public function detail($id) {
        $t = $this->Simrs_model->tagihan_detail($id);
        if (!$t) show_404();
        $this->render('kasir/detail', array('title' => 'Detail Tagihan', 't' => $t));
    }
    public function bayar($id) {
        $t = $this->Simrs_model->tagihan_detail($id);
        $jumlah = (float)$this->input->post('jumlah');
        if (!$t || $jumlah <= 0) { $this->flash('Jumlah pembayaran tidak valid.', 'error'); redirect('kasir/detail/' . $id); }
        $this->Simrs_model->insert('pembayaran', array('tagihan_id' => $id, 'jumlah' => $jumlah,
            'metode' => $this->input->post('metode', TRUE), 'created_at' => date('Y-m-d H:i:s')));
        if ($t->terbayar + $jumlah >= $t->total) $this->Simrs_model->update('tagihan', $id, array('status' => 'Lunas'));
        $this->Simrs_model->audit('Pembayaran tagihan #' . $id . ' sebesar ' . $jumlah);
        $this->flash('Pembayaran tercatat.');
        redirect('kasir/detail/' . $id);
    }
    public function kwitansi($id) {
        $t = $this->Simrs_model->tagihan_detail($id);
        if (!$t) show_404();
        $this->load->view('kasir/kwitansi', array('t' => $t));
    }
}
