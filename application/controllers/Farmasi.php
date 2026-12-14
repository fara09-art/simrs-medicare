<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Farmasi extends MY_Controller {
    public function index() {
        $data = array('title' => 'Farmasi', 'obat' => $this->Simrs_model->get_all('obat', 'tanggal_kedaluwarsa ASC, nama ASC') /* FEFO */,
            'pasien_list' => $this->Simrs_model->get_all('pasien', 'nama ASC'));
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
    /** Pelayanan resep FEFO: potong stok batch kedaluwarsa terdekat, masuk billing (Bab 16). */
    public function layani_resep() {
        $nama_obat = $this->input->post('nama_obat', TRUE);
        $jumlah = (int)$this->input->post('jumlah');
        $pasien_id = (int)$this->input->post('pasien_id');
        if (!$nama_obat || $jumlah <= 0) { $this->flash('Obat dan jumlah wajib diisi.', 'error'); redirect('farmasi'); }
        $batch = $this->db->like('nama', $nama_obat)->where('stok >', 0)
            ->order_by('tanggal_kedaluwarsa ASC, id ASC')->get('obat')->result();
        $total_stok = 0; foreach ($batch as $b) $total_stok += (int)$b->stok;
        if ($total_stok < $jumlah) {
            $this->flash('Stok ' . $nama_obat . ' tidak cukup (tersedia ' . $total_stok . ').', 'error');
            redirect('farmasi');
        }
        $sisa = $jumlah; $biaya = 0; $detail_batch = array();
        foreach ($batch as $b) {
            if ($sisa <= 0) break;
            $ambil = min($sisa, (int)$b->stok);
            $this->Simrs_model->update('obat', $b->id, array('stok' => (int)$b->stok - $ambil));
            $biaya += $ambil * (float)$b->harga;
            $detail_batch[] = $b->no_batch . ' x' . $ambil;
            $sisa -= $ambil;
        }
        $pesan = 'Resep dilayani FEFO dari batch ' . implode(', ', $detail_batch) . '.';
        if ($pasien_id && $biaya > 0) {
            $tagihan_id = $this->Simrs_model->buat_tagihan($pasien_id, NULL, array(
                array('deskripsi' => 'Obat ' . $nama_obat, 'jumlah' => $jumlah,
                    'harga' => $jumlah ? $biaya / $jumlah : 0)));
            $pesan .= ' Tagihan kasir #' . $tagihan_id . ' dibuat.';
        }
        $this->Simrs_model->audit('Pelayanan resep FEFO ' . $nama_obat . ' x' . $jumlah);
        $this->flash($pesan);
        redirect('farmasi');
    }
    public function hapus($id) { $this->Simrs_model->delete('obat', $id); $this->flash('Obat dihapus.'); redirect('farmasi'); }
}
