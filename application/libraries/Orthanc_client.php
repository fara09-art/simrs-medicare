<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Klien PACS Orthanc untuk radiologi DICOM (Bab 27). */
class Orthanc_client {
    private $cfg;
    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('integrasi');
        $this->cfg = $CI->config->item('orthanc');
    }
    public function siap() { return !empty($this->cfg['base_url']); }
    private function request($method, $path, $body = NULL) {
        if (!$this->siap()) {
            return array('ok' => FALSE, 'pesan' => 'Server Orthanc belum dikonfigurasi (ORTHANC_URL).');
        }
        $ch = curl_init(rtrim($this->cfg['base_url'], '/') . $path);
        $header = array('Content-Type: application/json');
        if (!empty($this->cfg['username'])) {
            curl_setopt($ch, CURLOPT_USERPWD, $this->cfg['username'] . ':' . $this->cfg['password']);
        }
        curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $header));
        if ($body !== NULL) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        $respons = curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($respons === FALSE) return array('ok' => FALSE, 'pesan' => 'Gagal terhubung Orthanc: ' . $error);
        return array('ok' => $kode >= 200 && $kode < 300, 'kode' => $kode,
            'data' => json_decode($respons, TRUE), 'mentah' => $respons);
    }
    /** Cari studi DICOM berdasarkan nama/ID pasien. */
    public function cari_studi($nama_pasien) {
        return $this->request('POST', '/tools/find', array(
            'Level' => 'Study',
            'Query' => array('PatientName' => '*' . $nama_pasien . '*'),
            'Expand' => TRUE));
    }
    public function detail_studi($study_id) {
        return $this->request('GET', '/studies/' . urlencode($study_id));
    }
    /** URL viewer DICOM bawaan Orthanc untuk satu studi. */
    public function url_viewer($study_id) {
        return rtrim($this->cfg['base_url'], '/')
            . '/osimis-viewer/app/index.html?study=' . urlencode($study_id);
    }
    public function statistik() {
        return $this->request('GET', '/statistics');
    }
}
