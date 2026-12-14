<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Klien SATUSEHAT Kemenkes: OAuth2 + FHIR R4 (Bab 39). */
class Satusehat_client {
    private $cfg;
    private $token;
    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('integrasi');
        $this->cfg = $CI->config->item('satusehat');
    }
    public function siap() {
        return !empty($this->cfg['client_id']) && !empty($this->cfg['client_secret']);
    }
    public function ambil_token() {
        if ($this->token) return $this->token;
        if (!$this->siap()) return NULL;
        $ch = curl_init($this->cfg['auth_url'] . '/accesstoken?grant_type=client_credentials');
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30, CURLOPT_POST => TRUE,
            CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
            CURLOPT_POSTFIELDS => http_build_query(array(
                'client_id' => $this->cfg['client_id'],
                'client_secret' => $this->cfg['client_secret'])),
        ));
        $respons = json_decode(curl_exec($ch), TRUE);
        curl_close($ch);
        $this->token = isset($respons['access_token']) ? $respons['access_token'] : NULL;
        return $this->token;
    }
    /** Kirim satu resource FHIR (Patient/Encounter/Condition/dll). */
    public function kirim_resource($resource, $payload) {
        if (!$this->siap()) {
            return array('ok' => FALSE, 'pesan' => 'Kredensial SATUSEHAT belum dikonfigurasi (SATUSEHAT_CLIENT_ID/SECRET).');
        }
        $token = $this->ambil_token();
        if (!$token) return array('ok' => FALSE, 'pesan' => 'Gagal mengambil token SATUSEHAT.');
        if (is_string($payload)) $payload = json_decode($payload, TRUE);
        $ch = curl_init($this->cfg['base_url'] . '/' . $resource);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30, CURLOPT_POST => TRUE,
            CURLOPT_HTTPHEADER => array('Content-Type: application/json',
                'Authorization: Bearer ' . $token),
            CURLOPT_POSTFIELDS => json_encode($payload),
        ));
        $respons = curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return array('ok' => $kode >= 200 && $kode < 300, 'kode' => $kode,
            'data' => json_decode($respons, TRUE), 'mentah' => $respons);
    }
    /** Bentuk resource Patient FHIR dari data pasien lokal. */
    public function payload_patient($pasien) {
        return array(
            'resourceType' => 'Patient',
            'active' => TRUE,
            'identifier' => array(array(
                'system' => 'https://fhir.kemkes.go.id/id/nik',
                'value' => isset($pasien->nik) ? $pasien->nik : '')),
            'name' => array(array('use' => 'official', 'text' => $pasien->nama)),
            'gender' => (isset($pasien->jenis_kelamin) && $pasien->jenis_kelamin === 'P')
                ? 'female' : 'male',
            'birthDate' => isset($pasien->tanggal_lahir) ? $pasien->tanggal_lahir : NULL,
            'managingOrganization' => array(
                'reference' => 'Organization/' . $this->cfg['organization_id']),
        );
    }
}
