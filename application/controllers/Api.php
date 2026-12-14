<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * REST API SIMRS MediCare (Bab 21).
 * Autentikasi token: POST api/login {username,password} -> {token}
 * Header berikutnya: Authorization: Bearer <token>
 */
class Api extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Simrs_model');
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
    }
    private function json($data, $code = 200) {
        http_response_code($code);
        echo json_encode($data);
        exit;
    }
    private function body() {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, TRUE);
        return is_array($json) ? $json : $this->input->post();
    }
    private function auth_user() {
        $header = $this->input->get_request_header('Authorization', TRUE);
        if (!$header || stripos($header, 'Bearer ') !== 0) {
            $this->json(array('error' => 'Token tidak ada. Login dulu ke api/login.'), 401);
        }
        $token = trim(substr($header, 7));
        $row = $this->db->select('api_token.*, users.nama, users.username, users.role')
            ->from('api_token')->join('users', 'users.id = api_token.user_id')
            ->where('api_token.token', $token)
            ->where('api_token.expired_at >', date('Y-m-d H:i:s'))
            ->get()->row();
        if (!$row) $this->json(array('error' => 'Token tidak valid atau kedaluwarsa.'), 401);
        return $row;
    }
    public function index() {
        $this->json(array('nama' => 'API SIMRS MediCare', 'versi' => '1.0',
            'endpoint' => array('POST api/login', 'GET api/referensi', 'GET api/antrian',
                'GET api/pasien', 'POST api/pasien', 'POST api/pendaftaran')));
    }
    public function login() {
        $b = $this->body();
        $user = $this->Simrs_model->user_by_username(isset($b['username']) ? $b['username'] : '');
        if (!$user || !password_verify(isset($b['password']) ? $b['password'] : '', $user->password)) {
            $this->json(array('error' => 'Username atau password salah.'), 401);
        }
        $token = bin2hex(random_bytes(24));
        $this->db->insert('api_token', array('user_id' => $user->id, 'token' => $token,
            'created_at' => date('Y-m-d H:i:s'),
            'expired_at' => date('Y-m-d H:i:s', time() + 86400)));
        $this->json(array('token' => $token, 'user' => array(
            'nama' => $user->nama, 'username' => $user->username, 'role' => $user->role)));
    }
    public function referensi() {
        $this->auth_user();
        $this->load->library('app_cache');
        $data = $this->app_cache->remember('api_referensi', 300, function () {
            return array(
                'poli' => $this->Simrs_model->get_all('poli', 'nama ASC'),
                'dokter' => $this->Simrs_model->dokter_list(),
                'kamar' => $this->Simrs_model->get_all('kamar', 'nama ASC'));
        });
        $this->json($data);
    }
    public function antrian() {
        $this->auth_user();
        $this->json(array('tanggal' => date('Y-m-d'),
            'antrian' => $this->Simrs_model->kunjungan_list(date('Y-m-d'))));
    }
    public function pasien() {
        $this->auth_user();
        if ($this->input->method() === 'post') {
            $b = $this->body();
            if (empty($b['nama'])) $this->json(array('error' => 'Nama pasien wajib diisi.'), 422);
            $no_rm = 'RM' . date('Ymd') . str_pad($this->Simrs_model->count('pasien') + 1, 4, '0', STR_PAD_LEFT);
            $data = array('no_rm' => $no_rm, 'nama' => $b['nama'],
                'nik' => isset($b['nik']) ? $b['nik'] : NULL,
                'tanggal_lahir' => isset($b['tanggal_lahir']) ? $b['tanggal_lahir'] : NULL,
                'jenis_kelamin' => isset($b['jenis_kelamin']) ? $b['jenis_kelamin'] : NULL,
                'telepon' => isset($b['telepon']) ? $b['telepon'] : NULL,
                'alamat' => isset($b['alamat']) ? $b['alamat'] : NULL,
                'created_at' => date('Y-m-d H:i:s'));
            if (!empty($b['nik']) && $this->db->field_exists('nik_hash', 'pasien')) {
                $data['nik_hash'] = hash('sha256', $b['nik']);
            }
            $id = $this->Simrs_model->insert('pasien', $data);
            $this->json(array('id' => $id, 'no_rm' => $no_rm), 201);
        }
        $q = trim((string)$this->input->get('q', TRUE));
        $this->db->order_by('id', 'DESC')->limit(100);
        if ($q !== '') $this->db->group_start()->like('nama', $q)->or_like('no_rm', $q)->group_end();
        $this->json(array('pasien' => $this->db->get('pasien')->result()));
    }
    /** Simpan langganan Web Push PWA (Bab 41). */
    public function push_subscribe() {
        $user = $this->auth_user();
        $b = $this->body();
        if (empty($b['endpoint'])) $this->json(array('error' => 'endpoint wajib diisi.'), 422);
        $keys = isset($b['keys']) ? $b['keys'] : array();
        $this->db->insert('push_subscription', array('user_id' => $user->user_id,
            'endpoint' => $b['endpoint'],
            'p256dh' => isset($keys['p256dh']) ? $keys['p256dh'] : NULL,
            'auth' => isset($keys['auth']) ? $keys['auth'] : NULL,
            'created_at' => date('Y-m-d H:i:s')));
        $this->json(array('ok' => TRUE), 201);
    }
    public function pendaftaran() {
        $this->auth_user();
        $b = $this->body();
        foreach (array('pasien_id', 'poli_id', 'dokter_id') as $wajib) {
            if (empty($b[$wajib])) $this->json(array('error' => $wajib . ' wajib diisi.'), 422);
        }
        $poli = $this->Simrs_model->get_by_id('poli', (int)$b['poli_id']);
        if (!$poli) $this->json(array('error' => 'Poli tidak ditemukan.'), 404);
        $urut = $this->Simrs_model->count('kunjungan',
            array('poli_id' => (int)$b['poli_id'], 'tanggal' => date('Y-m-d'))) + 1;
        $no_antrian = $poli->kode . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
        $id = $this->Simrs_model->insert('kunjungan', array(
            'pasien_id' => (int)$b['pasien_id'], 'poli_id' => (int)$b['poli_id'],
            'dokter_id' => (int)$b['dokter_id'], 'tanggal' => date('Y-m-d'),
            'no_antrian' => $no_antrian,
            'keluhan' => isset($b['keluhan']) ? $b['keluhan'] : NULL,
            'penjamin' => isset($b['penjamin']) ? $b['penjamin'] : 'Umum',
            'status' => 'Menunggu', 'created_at' => date('Y-m-d H:i:s')));
        $this->Simrs_model->buat_tagihan((int)$b['pasien_id'], $id, array(
            array('deskripsi' => 'Biaya pendaftaran', 'jumlah' => 1, 'harga' => 25000),
            array('deskripsi' => 'Konsultasi ' . $poli->nama, 'jumlah' => 1, 'harga' => 75000)));
        $this->json(array('id' => $id, 'no_antrian' => $no_antrian), 201);
    }
}
