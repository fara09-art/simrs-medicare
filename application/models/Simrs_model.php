<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Simrs_model extends CI_Model {
    public function get_all($table, $order = 'id DESC') { return $this->db->order_by($order)->get($table)->result(); }
    public function get_by_id($table, $id) { return $this->db->get_where($table, array('id' => $id))->row(); }
    public function insert($table, $data) { $this->db->insert($table, $data); return $this->db->insert_id(); }
    public function update($table, $id, $data) { return $this->db->where('id', $id)->update($table, $data); }
    public function delete($table, $id) { return $this->db->where('id', $id)->delete($table); }
    public function count($table, $where = array()) {
        if ($where) $this->db->where($where);
        return $this->db->count_all_results($table);
    }
    public function user_by_username($u) { return $this->db->get_where('users', array('username' => $u, 'aktif' => 1))->row(); }

    public function dokter_list() {
        return $this->db->select('dokter.*, poli.nama AS nama_poli')->from('dokter')
            ->join('poli', 'poli.id = dokter.poli_id', 'left')->order_by('dokter.nama')->get()->result();
    }
    public function kunjungan_list($tanggal = NULL) {
        $this->db->select('kunjungan.*, pasien.nama AS nama_pasien, pasien.no_rm, poli.nama AS nama_poli, dokter.nama AS nama_dokter')
            ->from('kunjungan')->join('pasien', 'pasien.id = kunjungan.pasien_id')
            ->join('poli', 'poli.id = kunjungan.poli_id', 'left')
            ->join('dokter', 'dokter.id = kunjungan.dokter_id', 'left');
        if ($tanggal) $this->db->where('kunjungan.tanggal', $tanggal);
        return $this->db->order_by('kunjungan.id DESC')->get()->result();
    }
    public function kunjungan_detail($id) {
        return $this->db->select('kunjungan.*, pasien.nama AS nama_pasien, pasien.no_rm, pasien.alergi, poli.nama AS nama_poli, dokter.nama AS nama_dokter')
            ->from('kunjungan')->join('pasien', 'pasien.id = kunjungan.pasien_id')
            ->join('poli', 'poli.id = kunjungan.poli_id', 'left')
            ->join('dokter', 'dokter.id = kunjungan.dokter_id', 'left')
            ->where('kunjungan.id', $id)->get()->row();
    }
    public function rawat_inap_list() {
        return $this->db->select('rawat_inap.*, pasien.nama AS nama_pasien, pasien.no_rm, kamar.nama AS nama_kamar, kamar.kelas, kamar.tarif')
            ->from('rawat_inap')->join('pasien', 'pasien.id = rawat_inap.pasien_id')
            ->join('kamar', 'kamar.id = rawat_inap.kamar_id', 'left')
            ->order_by('rawat_inap.id DESC')->get()->result();
    }
    public function tagihan_list() {
        return $this->db->select('tagihan.*, pasien.nama AS nama_pasien, pasien.no_rm')
            ->from('tagihan')->join('pasien', 'pasien.id = tagihan.pasien_id')
            ->order_by('tagihan.id DESC')->get()->result();
    }
    public function tagihan_detail($id) {
        $t = $this->db->select('tagihan.*, pasien.nama AS nama_pasien, pasien.no_rm')
            ->from('tagihan')->join('pasien', 'pasien.id = tagihan.pasien_id')
            ->where('tagihan.id', $id)->get()->row();
        if ($t) {
            $t->items = $this->db->get_where('tagihan_detail', array('tagihan_id' => $id))->result();
            $t->bayar = $this->db->get_where('pembayaran', array('tagihan_id' => $id))->result();
            $t->terbayar = 0; foreach ($t->bayar as $b) $t->terbayar += $b->jumlah;
        }
        return $t;
    }
    public function buat_tagihan($pasien_id, $kunjungan_id, $items) {
        $total = 0; foreach ($items as $i) $total += $i['jumlah'] * $i['harga'];
        $id = $this->insert('tagihan', array('pasien_id' => $pasien_id, 'kunjungan_id' => $kunjungan_id,
            'total' => $total, 'status' => 'Belum Lunas', 'created_at' => date('Y-m-d H:i:s')));
        foreach ($items as $i) $this->insert('tagihan_detail', array('tagihan_id' => $id,
            'deskripsi' => $i['deskripsi'], 'jumlah' => $i['jumlah'], 'harga' => $i['harga'],
            'subtotal' => $i['jumlah'] * $i['harga']));
        return $id;
    }
    public function tambah_detail_tagihan_kunjungan($kunjungan_id, $deskripsi, $jumlah, $harga) {
        $t = $this->db->get_where('tagihan', array('kunjungan_id' => $kunjungan_id))->row();
        if (!$t) return FALSE;
        $this->insert('tagihan_detail', array('tagihan_id' => $t->id, 'deskripsi' => $deskripsi,
            'jumlah' => $jumlah, 'harga' => $harga, 'subtotal' => $jumlah * $harga));
        $this->update('tagihan', $t->id, array('total' => $t->total + $jumlah * $harga));
        return $t->id;
    }
    public function kunjungan_per_poli() {
        return $this->db->select('poli.nama, COUNT(kunjungan.id) AS total')->from('poli')
            ->join('kunjungan', 'kunjungan.poli_id = poli.id', 'left')
            ->group_by('poli.id, poli.nama')->order_by('poli.nama')->get()->result();
    }
    public function pendapatan() {
        $r = $this->db->select_sum('jumlah')->get('pembayaran')->row();
        return $r && $r->jumlah ? $r->jumlah : 0;
    }
    public function audit($aktivitas) {
        $this->insert('audit_log', array('user_id' => $this->session->userdata('user_id'),
            'aktivitas' => $aktivitas, 'created_at' => date('Y-m-d H:i:s')));
    }
}
