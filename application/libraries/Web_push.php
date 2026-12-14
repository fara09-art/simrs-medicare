<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Pengirim Web Push VAPID (Bab 41).
 * Mengirim push tanpa payload terenkripsi (service worker menampilkan
 * notifikasi bawaan). Kunci dibaca dari environment variable
 * VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY (base64url), atau dibuat sekali
 * lewat buat_kunci() lalu disimpan di environment server.
 */
class Web_push {
    private $public_key;
    private $private_key;
    private $subject;
    public function __construct() {
        $this->public_key = getenv('VAPID_PUBLIC_KEY') ?: '';
        $this->private_key = getenv('VAPID_PRIVATE_KEY') ?: '';
        $this->subject = getenv('VAPID_SUBJECT') ?: 'mailto:admin@medicare.local';
    }
    public function siap() { return $this->public_key && $this->private_key; }
    public function public_key() { return $this->public_key; }
    /** Buat pasangan kunci VAPID baru (EC P-256). */
    public static function buat_kunci() {
        $key = openssl_pkey_new(array('curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC));
        $detail = openssl_pkey_get_details($key);
        $public = "\x04" . str_pad($detail['ec']['x'], 32, "\x00", STR_PAD_LEFT)
            . str_pad($detail['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $private = str_pad($detail['ec']['d'], 32, "\x00", STR_PAD_LEFT);
        return array('public' => self::b64url($public), 'private' => self::b64url($private));
    }
    public static function b64url($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    public static function b64url_decode($data) {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4));
    }
    /** JWT ES256 untuk header Authorization VAPID. */
    public function buat_jwt($endpoint) {
        $bagian = parse_url($endpoint);
        $audience = $bagian['scheme'] . '://' . $bagian['host'];
        $header = self::b64url(json_encode(array('typ' => 'JWT', 'alg' => 'ES256')));
        $payload = self::b64url(json_encode(array('aud' => $audience,
            'exp' => time() + 12 * 3600, 'sub' => $this->subject)));
        $data = $header . '.' . $payload;
        $pem = $this->private_key_pem();
        openssl_sign($data, $tanda_tangan_der, $pem, OPENSSL_ALGO_SHA256);
        return $data . '.' . self::b64url($this->der_ke_raw($tanda_tangan_der));
    }
    private function private_key_pem() {
        // Bangun PEM EC dari kunci privat mentah + kunci publik (SEC1)
        $d = self::b64url_decode($this->private_key);
        $pub = self::b64url_decode($this->public_key);
        $der = hex2bin('30770201010420') . $d
            . hex2bin('a00a06082a8648ce3d030107a144034200') . $pub;
        return "-----BEGIN EC PRIVATE KEY-----\n"
            . chunk_split(base64_encode($der), 64, "\n")
            . "-----END EC PRIVATE KEY-----\n";
    }
    private function der_ke_raw($der) {
        $offset = 2;
        if (ord($der[1]) & 0x80) $offset += ord($der[1]) & 0x7f;
        $r_len = ord($der[$offset + 1]);
        $r = substr($der, $offset + 2, $r_len);
        $offset += 2 + $r_len;
        $s_len = ord($der[$offset + 1]);
        $s = substr($der, $offset + 2, $s_len);
        $r = str_pad(ltrim($r, "\x00"), 32, "\x00", STR_PAD_LEFT);
        $s = str_pad(ltrim($s, "\x00"), 32, "\x00", STR_PAD_LEFT);
        return $r . $s;
    }
    /** Kirim push ke satu endpoint langganan. */
    public function kirim($endpoint) {
        if (!$this->siap()) {
            return array('ok' => FALSE, 'pesan' => 'Kunci VAPID belum dikonfigurasi (VAPID_PUBLIC_KEY/PRIVATE_KEY).');
        }
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, array(CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_TIMEOUT => 30,
            CURLOPT_POST => TRUE, CURLOPT_POSTFIELDS => '',
            CURLOPT_HTTPHEADER => array(
                'TTL: 86400',
                'Authorization: vapid t=' . $this->buat_jwt($endpoint) . ', k=' . $this->public_key,
            )));
        curl_exec($ch);
        $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        return array('ok' => $kode >= 200 && $kode < 300, 'kode' => $kode,
            'pesan' => $error ?: 'HTTP ' . $kode);
    }
}
