<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pengirim notifikasi Email SMTP & WhatsApp gateway (Bab 36). */
class Notifikasi_sender {
    private $cfg;
    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('integrasi');
        $this->cfg = $CI->config->item('notifikasi');
    }
    public function kirim($kanal, $tujuan, $judul, $pesan) {
        if ($kanal === 'In-App') return array('ok' => TRUE, 'pesan' => 'Terkirim in-app.');
        if ($kanal === 'Email') return $this->kirim_email($tujuan, $judul, $pesan);
        if ($kanal === 'WhatsApp') return $this->kirim_wa($tujuan, $pesan);
        return array('ok' => FALSE, 'pesan' => 'Kanal tidak dikenal.');
    }
    private function kirim_email($tujuan, $judul, $pesan) {
        if (empty($this->cfg['smtp_host'])) {
            return array('ok' => FALSE, 'pesan' => 'SMTP belum dikonfigurasi (SMTP_HOST).');
        }
        $CI =& get_instance();
        $CI->load->library('email');
        $CI->email->initialize(array(
            'protocol' => 'smtp', 'smtp_host' => $this->cfg['smtp_host'],
            'smtp_port' => (int)$this->cfg['smtp_port'],
            'smtp_user' => $this->cfg['smtp_user'], 'smtp_pass' => $this->cfg['smtp_pass'],
            'smtp_crypto' => 'tls', 'mailtype' => 'text', 'charset' => 'utf-8'));
        $CI->email->from($this->cfg['smtp_from'], 'SIMRS MediCare');
        $CI->email->to($tujuan);
        $CI->email->subject($judul);
        $CI->email->message($pesan);
        return $CI->email->send()
            ? array('ok' => TRUE, 'pesan' => 'Email terkirim.')
            : array('ok' => FALSE, 'pesan' => 'Gagal kirim email: ' . $CI->email->print_debugger(array('headers')));
    }
    private function kirim_wa($tujuan, $pesan) {
        if (empty($this->cfg['wa_gateway_url'])) {
            return array('ok' => FALSE, 'pesan' => 'WhatsApp gateway belum dikonfigurasi (WA_GATEWAY_URL).');
        }
        $ch = curl_init($this->cfg['wa_gateway_url']);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30, CURLOPT_POST => TRUE,
            CURLOPT_HTTPHEADER => array('Content-Type: application/json',
                'Authorization: Bearer ' . $this->cfg['wa_token']),
            CURLOPT_POSTFIELDS => json_encode(array('to' => $tujuan, 'message' => $pesan)),
        ));
        $respons = curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return array('ok' => $kode >= 200 && $kode < 300,
            'pesan' => 'Respons gateway WA: HTTP ' . $kode);
    }
}
