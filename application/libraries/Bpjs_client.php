<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Klien bridging BPJS Kesehatan VClaim & Antrean Online (Bab 38). */
class Bpjs_client {
    private $cfg;
    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('integrasi');
        $this->cfg = $CI->config->item('bpjs');
    }
    public function siap() {
        return !empty($this->cfg['cons_id']) && !empty($this->cfg['secret_key'])
            && !empty($this->cfg['user_key']);
    }
    /** Tanda tangan BPJS: base64(HMAC-SHA256(consId&timestamp, secret)). */
    public function signature($timestamp) {
        return base64_encode(hash_hmac('sha256',
            $this->cfg['cons_id'] . '&' . $timestamp, $this->cfg['secret_key'], TRUE));
    }
    private function headers() {
        $timestamp = (string)time();
        return array(
            'X-cons-id: ' . $this->cfg['cons_id'],
            'X-timestamp: ' . $timestamp,
            'X-signature: ' . $this->signature($timestamp),
            'user_key: ' . $this->cfg['user_key'],
            'Content-Type: application/json',
        );
    }
    private function request($method, $url, $body = NULL) {
        if (!$this->siap()) {
            return array('ok' => FALSE, 'pesan' => 'Kredensial BPJS belum dikonfigurasi (BPJS_CONS_ID/SECRET_KEY/USER_KEY).');
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $this->headers(),
        ));
        if ($body !== NULL) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        $respons = curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($respons === FALSE) return array('ok' => FALSE, 'pesan' => 'Gagal terhubung BPJS: ' . $error);
        return array('ok' => $kode >= 200 && $kode < 300, 'kode' => $kode,
            'data' => json_decode($respons, TRUE), 'mentah' => $respons);
    }
    public function peserta_by_kartu($no_kartu, $tanggal = NULL) {
        $tanggal = $tanggal ?: date('Y-m-d');
        return $this->request('GET',
            $this->cfg['base_url'] . '/Peserta/nokartu/' . urlencode($no_kartu)
            . '/tglSEP/' . $tanggal);
    }
    public function rujukan($no_rujukan) {
        return $this->request('GET',
            $this->cfg['base_url'] . '/Rujukan/' . urlencode($no_rujukan));
    }
    public function buat_sep($data) {
        return $this->request('POST', $this->cfg['base_url'] . '/SEP/2.0/insert',
            array('request' => array('t_sep' => $data)));
    }
    public function antrean_tambah($data) {
        return $this->request('POST', $this->cfg['antrean_url'] . '/antrean/add', $data);
    }
    public function antrean_update_task($kode_booking, $task_id) {
        return $this->request('POST', $this->cfg['antrean_url'] . '/antrean/updatewaktu',
            array('kodebooking' => $kode_booking, 'taskid' => (int)$task_id,
                'waktu' => time() * 1000));
    }
}
