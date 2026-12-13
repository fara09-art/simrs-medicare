<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Farmasi extends MY_Controller {
    public function index() {
        $data = array('title' => 'Farmasi', 'obat' => $this->Simrs_model->get_all('obat', 'tanggal_kedaluwarsa ASC, nama ASC') /* FEFO */);
        $this->render('farmasi/index', $data);
    }
    public function simpan() {
        $nama = $this->input->post('nama', TRUE);
        if (!$nama) { $this->flash('Nama obat wajib diisi.', 'error'); redirect('farmasi'); }
        $this->Simrs_model->insert('obat', array('kode' => $this->input->post('kode', TRUE), 'nama' => $nama,
            'satuan' => $this->input->post('satuan', TRUE), 'stok' => (int)$this->input->post('stok'),
            'harga' => (float)$this->input->post('harga'), 'no_batch' => $this->input->post('no_batch', TRUE),
            'tanggal_kedaluwarsa' => $this->input->post('tanggal_kedaluwarsa', TRUE) ?: NULL));
        $this->flash('Obat ditambahkan.');
        redirect('farmasi');
    }
    public function stok($id) {
        $obat = $this->Simrs_model->get_by_id('obat', $id);
        $delta = (int)$this->input->post('delta');
        if ($obat) $this->Simrs_model->update('obat', $id, array('stok' => max(0, $obat->stok + $delta)));
        $this->flash('Stok diperbarui.');
        redirect('farmasi');
    }
    public function hapus($id) { $this->Simrs_model->delete('obat', $id); $this->flash('Obat dihapus.'); redirect('farmasi'); }
}
