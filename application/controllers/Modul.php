<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Controller generik modul lanjutan SIMRS MediCare.
 * Definisi modul (tabel, field, status) ada di application/config/modules.php
 * sehingga setiap bab tutorial punya halaman daftar, tambah data,
 * ubah status alur kerja, hapus, cari, dan cetak yang konsisten.
 */
class Modul extends MY_Controller {
    private $modul;
    // Modul klinis yang otomatis masuk billing kasir (Bab 15, 27-29, 49)
    private $modul_billing = array('lab', 'radiologi', 'operasi', 'gizi', 'bank_darah');
    private $modul_relasi = array('lab', 'radiologi', 'operasi', 'gizi', 'bank_darah',
        'igd', 'cppt', 'formulir', 'casemix');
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
            'rows' => $rows, 'statistik' => $statistik, 'q' => $q,
            'pasien_list' => $this->Simrs_model->get_all('pasien', 'nama ASC'),
            'relasi' => in_array($slug, $this->modul_relasi),
            'billing' => in_array($slug, $this->modul_billing)));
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
        $pesan_tambahan = $this->logika_bisnis($slug, $data);
        $id_baru = $this->Simrs_model->insert($def['tabel'], $data);
        $pesan_tambahan .= $this->billing_otomatis($slug, $def, $id_baru, $data);
        $this->Simrs_model->audit('Tambah data ' . $def['judul']);
        $this->publish_event($slug, 'Data baru pada modul ' . $def['judul']);
        $this->flash('Data ' . $def['judul'] . ' tersimpan.' . $pesan_tambahan);
        redirect('modul/index/' . $slug);
    }
    public function status($slug, $id) {
        $def = $this->def($slug);
        $status = $this->input->post('status', TRUE);
        if (in_array($status, $def['status'])) {
            $this->Simrs_model->update($def['tabel'], (int)$id, array('status' => $status));
            $this->Simrs_model->audit('Ubah status ' . $def['judul'] . ' #' . (int)$id . ' menjadi ' . $status);
            $this->publish_event($slug, $def['judul'] . ' #' . (int)$id . ' menjadi ' . $status);
            $tambahan = '';
            if ($status === 'Selesai' && in_array($slug, $this->modul_billing)) {
                $row = $this->Simrs_model->get_by_id($def['tabel'], (int)$id);
                if ($row && empty($row->tagihan_id)) {
                    $tambahan = $this->billing_otomatis($slug, $def, (int)$id, (array)$row);
                }
            }
            $this->flash('Status diperbarui menjadi ' . $status . '.' . $tambahan);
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
    /** Relasi pasien, tarif, dan logika bisnis per modul. Mengembalikan pesan tambahan. */
    private function logika_bisnis($slug, &$data) {
        $pesan = '';
        $this->load->library('bisnis');
        if (in_array($slug, $this->modul_relasi) && $this->db->field_exists('pasien_id', $this->modul[$slug]['tabel'])) {
            $pasien_id = (int)$this->input->post('pasien_id');
            $data['pasien_id'] = $pasien_id ?: NULL;
            if ($pasien_id && empty($data['pasien'])) {
                $pasien = $this->Simrs_model->get_by_id('pasien', $pasien_id);
                if ($pasien) $data['pasien'] = $pasien->nama . ' / ' . $pasien->no_rm;
            }
        }
        if (in_array($slug, $this->modul_billing)) {
            $data['tarif'] = (float)$this->input->post('tarif');
        }
        if ($slug === 'igd') {
            foreach (array('spo2', 'nadi') as $f) $data[$f] = $this->input->post($f) !== '' ? (int)$this->input->post($f) : NULL;
            $data['suhu'] = $this->input->post('suhu') !== '' ? (float)$this->input->post('suhu') : NULL;
            $data['kesadaran'] = $this->input->post('kesadaran', TRUE);
            $data['level_triase'] = $this->bisnis->level_triase($data['spo2'], $data['nadi'],
                $data['suhu'], $data['kesadaran'], isset($data['keluhan']) ? $data['keluhan'] : '');
            $pesan .= ' Level triase otomatis: ' . $data['level_triase'] . '.';
        }
        if ($slug === 'gizi') {
            $data['penurunan_bb'] = $this->input->post('penurunan_bb', TRUE);
            $data['nafsu_makan'] = $this->input->post('nafsu_makan', TRUE);
            $data['skor_mst'] = $this->bisnis->skor_mst($data['penurunan_bb'], $data['nafsu_makan']);
            $pesan .= ' Skor MST otomatis: ' . $data['skor_mst']
                . ' (' . $this->bisnis->risiko_gizi($data['skor_mst']) . ').';
        }
        if ($slug === 'bank_darah' && !empty($data['pasien_id'])) {
            $pasien = $this->Simrs_model->get_by_id('pasien', $data['pasien_id']);
            if ($pasien) {
                $cocok = $this->bisnis->kompatibel_darah($data['golongan'], $pasien->golongan_darah);
                if ($cocok === TRUE) {
                    $data['hasil_uji_silang'] = 'Kompatibel (ABO) dengan golongan pasien ' . $pasien->golongan_darah;
                    $pesan .= ' Uji silang ABO: kompatibel.';
                } elseif ($cocok === FALSE) {
                    $data['hasil_uji_silang'] = 'TIDAK kompatibel dengan golongan pasien ' . $pasien->golongan_darah;
                    $pesan .= ' PERINGATAN: golongan darah tidak kompatibel dengan pasien!';
                }
            }
        }
        if ($slug === 'akuntansi') {
            $data['jumlah_debit'] = (float)$this->input->post('jumlah_debit');
            $data['jumlah_kredit'] = (float)$this->input->post('jumlah_kredit');
            if ($data['jumlah_debit'] <= 0 && !empty($data['jumlah'])) {
                $data['jumlah_debit'] = $data['jumlah_kredit'] = (float)$data['jumlah'];
            }
            if (abs($data['jumlah_debit'] - $data['jumlah_kredit']) > 0.01) {
                $this->flash('Jurnal tidak seimbang: debit harus sama dengan kredit.', 'error');
                redirect('modul/index/akuntansi');
            }
            $data['jumlah'] = $data['jumlah_debit'];
            $pesan .= ' Jurnal seimbang terverifikasi.';
        }
        if ($slug === 'casemix') {
            $data['kelengkapan'] = $this->bisnis->kelengkapan_rm($data);
            if (empty($data['tarif_inacbg']) && !empty($data['tarif_rs'])) {
                $data['tarif_inacbg'] = $this->bisnis->estimasi_inacbg($data['diagnosa_icd'], $data['tarif_rs']);
            }
            $pesan .= ' Kelengkapan RM otomatis: ' . $data['kelengkapan'] . '%.';
        }
        if ($slug === 'jasa_medis' && empty($data['jumlah_layanan']) && !empty($data['dokter'])) {
            $dokter = $this->db->like('nama', $data['dokter'])->get('dokter')->row();
            if ($dokter) {
                $data['jumlah_layanan'] = $this->Simrs_model->count('kunjungan',
                    array('dokter_id' => $dokter->id, 'status' => 'Selesai'));
                $data['total_jasa'] = (float)$data['jumlah_layanan'] * (float)$data['tarif']
                    * (float)$data['persentase'] / 100;
                $pesan .= ' Jumlah layanan dihitung dari kunjungan selesai dokter ini.';
            }
        }
        if ($slug === 'radiologi') {
            $this->load->library('orthanc_client');
            if ($this->orthanc_client->siap() && !empty($data['pasien'])) {
                $studi = $this->orthanc_client->cari_studi($data['pasien']);
                if ($studi['ok'] && !empty($studi['data'])) {
                    $pesan .= ' Studi DICOM ditemukan di PACS: '
                        . $this->orthanc_client->url_viewer($studi['data'][0]['ID']);
                }
            }
        }
        if ($slug === 'kepegawaian') {
            $data['latitude'] = $this->input->post('latitude', TRUE);
            $data['longitude'] = $this->input->post('longitude', TRUE);
            if ($data['latitude'] && $data['longitude']) {
                $data['waktu_presensi'] = date('Y-m-d H:i:s');
                $pesan .= ' Presensi lokasi tercatat.';
            }
        }
        return $pesan;
    }
    /** Buat tagihan kasir otomatis untuk modul klinis bertarif. */
    private function billing_otomatis($slug, $def, $id, $data) {
        if (!in_array($slug, $this->modul_billing)) return '';
        $pasien_id = isset($data['pasien_id']) ? (int)$data['pasien_id'] : 0;
        $tarif = isset($data['tarif']) ? (float)$data['tarif'] : 0;
        if (!$pasien_id || $tarif <= 0) return '';
        $label = $def['judul'];
        foreach (array('pemeriksaan', 'tindakan', 'diet', 'komponen') as $f) {
            if (!empty($data[$f])) { $label .= ': ' . $data[$f]; break; }
        }
        $tagihan_id = $this->Simrs_model->buat_tagihan($pasien_id,
            !empty($data['kunjungan_id']) ? (int)$data['kunjungan_id'] : NULL,
            array(array('deskripsi' => $label, 'jumlah' => 1, 'harga' => $tarif)));
        if ($this->db->field_exists('tagihan_id', $def['tabel'])) {
            $this->Simrs_model->update($def['tabel'], $id, array('tagihan_id' => $tagihan_id));
        }
        return ' Tagihan kasir #' . $tagihan_id . ' dibuat otomatis.';
    }
    /** Endpoint DataTables server-side (Bab 7). */
    public function datatable($slug) {
        $def = $this->def($slug);
        $draw = (int)$this->input->get('draw');
        $start = (int)$this->input->get('start');
        $length = (int)$this->input->get('length') ?: 10;
        $search = isset($_GET['search']['value']) ? trim($_GET['search']['value']) : '';
        $total = $this->Simrs_model->count($def['tabel']);
        $this->db->order_by('id', 'DESC');
        if ($search !== '') {
            $this->db->group_start();
            foreach ($def['fields'] as $f) $this->db->or_like($f['name'], $search);
            $this->db->group_end();
        }
        $filtered = $this->db->count_all_results($def['tabel'], FALSE);
        $rows = $this->db->limit($length, $start)->get()->result();
        $data = array();
        foreach ($rows as $r) {
            $baris = array((int)$r->id);
            foreach (array_slice($def['fields'], 0, 4) as $f) $baris[] = $r->{$f['name']} ?? '';
            $baris[] = $r->status ?? '';
            $data[] = $baris;
        }
        header('Content-Type: application/json');
        echo json_encode(array('draw' => $draw, 'recordsTotal' => $total,
            'recordsFiltered' => $filtered, 'data' => $data));
    }
    private function publish_event($jenis, $pesan) {
        if ($this->db->table_exists('app_event')) {
            $this->db->insert('app_event', array('jenis' => $jenis, 'pesan' => $pesan,
                'created_at' => date('Y-m-d H:i:s')));
        }
    }
}
