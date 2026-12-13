<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** TOTP RFC 6238 untuk 2FA (Bab 45), kompatibel Google Authenticator. */
class Totp {
    public function generate_secret($length = 16) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < $length; $i++) $secret .= $chars[random_int(0, 31)];
        return $secret;
    }
    private function base32_decode($secret) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $buffer = 0; $bits = 0; $out = '';
        foreach (str_split(strtoupper($secret)) as $c) {
            $pos = strpos($chars, $c);
            if ($pos === FALSE) continue;
            $buffer = ($buffer << 5) | $pos; $bits += 5;
            if ($bits >= 8) { $bits -= 8; $out .= chr(($buffer >> $bits) & 0xFF); }
        }
        return $out;
    }
    public function code($secret, $time = NULL) {
        $counter = (int)floor(($time ?: time()) / 30);
        $bin = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac('sha1', $bin, $this->base32_decode($secret), TRUE);
        $offset = ord($hash[19]) & 0x0F;
        $value = ((ord($hash[$offset]) & 0x7F) << 24) | (ord($hash[$offset+1]) << 16)
            | (ord($hash[$offset+2]) << 8) | ord($hash[$offset+3]);
        return str_pad($value % 1000000, 6, '0', STR_PAD_LEFT);
    }
    public function verify($secret, $code) {
        $code = preg_replace('/\D/', '', (string)$code);
        foreach (array(-30, 0, 30) as $geser) {
            if (hash_equals($this->code($secret, time() + $geser), $code)) return TRUE;
        }
        return FALSE;
    }
    public function otpauth_url($secret, $username) {
        return 'otpauth://totp/SIMRS%20MediCare:' . rawurlencode($username)
            . '?secret=' . $secret . '&issuer=SIMRS%20MediCare';
    }
}
