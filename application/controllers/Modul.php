<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Controller generik modul lanjutan SIMRS MediCare.
 * Definisi modul (tabel, field, status) ada di application/config/modules.php
 * sehingga setiap bab tutorial punya halaman daftar, tambah data,
 * ubah status alur kerja, hapus, cari, dan cetak yang konsisten.
 */
class Modul extends MY_Controller {
    private $modul;
    public function __construct() {
        parent::__construct();
        $this->config->load('modules');
        $this->modul = $this->config->item('modul');
    }
    private function def($slug) {
        if (!isset($this->modul[$slug])) show_404();
        return $this->modul[$slug];
    }
    public function index($slug) {
        $def = $this->def($slug);
        $q = trim((string)$this->input->get('q', TRUE));
        $this->db->order_by('id', 'DESC');
        if ($q !== '') {
            $this->db->group_start();
            foreach ($def['fields'] as $f) $this->db->or_like($f['name'], $q);
            $this->db->group_end();
        }
        $rows = $this->db->get($def['tabel'])->result();
        $statistik = array();
        foreach ($def['status'] as $s) {
            $statistik[$s] = $this->Simrs_model->count($def['tabel'], array('status' => $s));
        }
        $this->render('modul/index', array(
            'title' => $def['judul'], 'slug' => $slug, 'def' => $def,
            'rows' => $rows, 'statistik' => $statistik, 'q' => $q));
    }
    public function simpan($slug) {
        $def = $this->def($slug);
        $data = array('created_at' => date('Y-m-d H:i:s'));
        foreach ($def['fields'] as $f) {
            $v = $this->input->post($f['name'], TRUE);
            if ($f['type'] === 'number') $v = ($v === '' || $v === NULL) ? NULL : (float)$v;
            if (($f['type'] === 'date' || $f['type'] === 'datetime') && !$v) $v = NULL;
            if ($f['type'] === 'datetime' && $v) $v = str_replace('T', ' ', $v);
            $data[$f['name']] = $v;
        }
        $status = $this->input->post('status', TRUE);
        $data['status'] = in_array($status, $def['status']) ? $status : $def['status'][0];
        // Perhitungan otomatis jasa medis (Bab 32)
        if ($slug === 'jasa_medis' && empty($data['total_jasa'])) {
            $data['total_jasa'] = (float)$data['jumlah_layanan'] * (float)$data['tarif']
                * (float)$data['persentase'] / 100;
        }
        // Kode check-in portal otomatis (Bab 34)
        if ($slug === 'portal_booking' && empty($data['kode_checkin'])) {
            $data['kode_checkin'] = 'QR-' . strtoupper(substr(md5(uniqid('', TRUE)), 0, 8));
        }
        // Payload FHIR SATUSEHAT otomatis bila kosong (Bab 39)
        if ($slug === 'satusehat' && empty($data['payload'])) {
            $data['payload'] = json_encode(array(
                'resourceType' => $data['resource'],
                'id' => $data['referensi'],
                'meta' => array('lastUpdated' => date('c'))));
        }
        $this->Simrs_model->insert($def['tabel'], $data);
        $this->Simrs_model->audit('Tambah data ' . $def['judul']);
        $this->publish_event($slug, 'Data baru pada modul ' . $def['judul']);
        $this->flash('Data ' . $def['judul'] . ' tersimpan.');
        redirect('modul/index/' . $slug);
    }
    public function status($slug, $id) {
        $def = $this->def($slug);
        $status = $this->input->post('status', TRUE);
        if (in_array($status, $def['status'])) {
            $this->Simrs_model->update($def['tabel'], (int)$id, array('status' => $status));
            $this->Simrs_model->audit('Ubah status ' . $def['judul'] . ' #' . (int)$id . ' menjadi ' . $status);
            $this->publish_event($slug, $def['judul'] . ' #' . (int)$id . ' menjadi ' . $status);
            $this->flash('Status diperbarui menjadi ' . $status . '.');
        }
        redirect('modul/index/' . $slug);
    }
    public function hapus($slug, $id) {
        $def = $this->def($slug);
        $this->Simrs_model->delete($def['tabel'], (int)$id);
        $this->Simrs_model->audit('Hapus data ' . $def['judul'] . ' #' . (int)$id);
        $this->flash('Data dihapus.');
        redirect('modul/index/' . $slug);
    }
    public function cetak($slug, $id) {
        $def = $this->def($slug);
        $row = $this->Simrs_model->get_by_id($def['tabel'], (int)$id);
        if (!$row) show_404();
        $this->load->view('modul/cetak', array('def' => $def, 'row' => $row));
    }
    private function publish_event($jenis, $pesan) {
        if ($this->db->table_exists('app_event')) {
            $this->db->insert('app_event', array('jenis' => $jenis, 'pesan' => $pesan,
                'created_at' => date('Y-m-d H:i:s')));
        }
    }
}
