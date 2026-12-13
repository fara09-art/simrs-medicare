<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Rawat_inap extends MY_Controller {
    public function index() {
        $data = array('title' => 'Rawat Inap', 'rawat' => $this->Simrs_model->rawat_inap_list(),
            'pasien' => $this->Simrs_model->get_all('pasien', 'nama ASC'),
            'kamar' => $this->Simrs_model->get_all('kamar', 'nama ASC'));
        $this->render('rawat_inap/index', $data);
    }
    public function admisi() {
        $pasien_id = (int)$this->input->post('pasien_id'); $kamar_id = (int)$this->input->post('kamar_id');
        $kamar = $this->Simrs_model->get_by_id('kamar', $kamar_id);
        if (!$pasien_id || !$kamar) { $this->flash('Pasien dan kamar wajib dipilih.', 'error'); redirect('rawat_inap'); }
        if ($kamar->terisi >= $kamar->kapasitas) { $this->flash('Kamar penuh, pilih kamar lain.', 'error'); redirect('rawat_inap'); }
        $this->Simrs_model->insert('rawat_inap', array('pasien_id' => $pasien_id, 'kamar_id' => $kamar_id,
            'tanggal_masuk' => date('Y-m-d'), 'diagnosa' => $this->input->post('diagnosa', TRUE), 'status' => 'Dirawat'));
        $this->Simrs_model->update('kamar', $kamar_id, array('terisi' => $kamar->terisi + 1));
        $this->flash('Admisi rawat inap berhasil.');
        redirect('rawat_inap');
    }
    public function pulang($id) {
        $r = $this->Simrs_model->get_by_id('rawat_inap', $id);
        if (!$r || $r->status !== 'Dirawat') redirect('rawat_inap');
        $kamar = $this->Simrs_model->get_by_id('kamar', $r->kamar_id);
        $hari = max(1, (int)((strtotime(date('Y-m-d')) - strtotime($r->tanggal_masuk)) / 86400) + 1);
        $this->Simrs_model->update('rawat_inap', $id, array('tanggal_keluar' => date('Y-m-d'), 'status' => 'Pulang'));
        $this->Simrs_model->update('kamar', $kamar->id, array('terisi' => max(0, $kamar->terisi - 1)));
        $this->Simrs_model->buat_tagihan($r->pasien_id, NULL, array(
            array('deskripsi' => 'Kamar ' . $kamar->nama . ' (' . $hari . ' hari)', 'jumlah' => $hari, 'harga' => $kamar->tarif)));
        $this->flash('Pasien dipulangkan. Tagihan kamar ' . $hari . ' hari dibuat di Kasir.');
        redirect('rawat_inap');
    }
}
