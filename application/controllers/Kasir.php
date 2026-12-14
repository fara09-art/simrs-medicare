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
        // Jurnal otomatis double-entry (Bab 33): debit Kas, kredit Pendapatan
        if ($this->db->table_exists('jurnal')) {
            $jurnal = array('tanggal' => date('Y-m-d'), 'akun_debit' => 'Kas',
                'akun_kredit' => 'Pendapatan Pelayanan', 'jumlah' => $jumlah,
                'keterangan' => 'Pembayaran tagihan #' . $id . ' (' . $this->input->post('metode', TRUE) . ')',
                'status' => 'Posting', 'created_at' => date('Y-m-d H:i:s'));
            if ($this->db->field_exists('jumlah_debit', 'jurnal')) {
                $jurnal['jumlah_debit'] = $jumlah; $jurnal['jumlah_kredit'] = $jumlah;
            }
            $this->db->insert('jurnal', $jurnal);
        }
        $this->Simrs_model->audit('Pembayaran tagihan #' . $id . ' sebesar ' . $jumlah);
        $this->flash('Pembayaran tercatat.');
        redirect('kasir/detail/' . $id);
    }
    public function kwitansi_pdf($id) {
        $t = $this->Simrs_model->tagihan_detail($id);
        if (!$t) show_404();
        $this->load->library('pdf_writer');
        $baris = array('No. Tagihan: #' . $t->id, 'Pasien: ' . $t->nama_pasien,
            'Tanggal: ' . date('d-m-Y H:i'), '');
        foreach ($t->items as $d) {
            $baris[] = $d->deskripsi . ' x' . $d->jumlah . ' = Rp ' . number_format($d->subtotal, 0, ',', '.');
        }
        $baris[] = '';
        $baris[] = 'Total: Rp ' . number_format($t->total, 0, ',', '.');
        $baris[] = 'Terbayar: Rp ' . number_format($t->terbayar, 0, ',', '.');
        $baris[] = 'Status: ' . $t->status;
        $this->pdf_writer->unduh('kwitansi-' . $id . '.pdf', 'Kwitansi SIMRS MediCare', $baris);
    }
    public function kwitansi($id) {
        $t = $this->Simrs_model->tagihan_detail($id);
        if (!$t) show_404();
        $this->load->view('kasir/kwitansi', array('t' => $t));
    }
}
