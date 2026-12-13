<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pengaturan RS, cache, dan backup database (Bab 20 & 22). */
class Pengaturan extends MY_Controller {
    public function index() {
        $this->load->library('app_cache');
        $pengaturan = array();
        if ($this->db->table_exists('pengaturan')) {
            foreach ($this->db->get('pengaturan')->result() as $r) $pengaturan[$r->kunci] = $r->nilai;
        }
        $this->render('pengaturan/index', array('title' => 'Pengaturan, Cache & Backup',
            'pengaturan' => $pengaturan, 'cache' => $this->app_cache->stats(),
            'tabel' => $this->db->list_tables()));
    }
    public function simpan() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->flash('Hanya admin yang dapat mengubah pengaturan.', 'error'); redirect('pengaturan');
        }
        foreach (array('nama_rs', 'alamat_rs', 'telepon_rs', 'email_rs') as $kunci) {
            $nilai = $this->input->post($kunci, TRUE);
            $ada = $this->db->get_where('pengaturan', array('kunci' => $kunci))->row();
            if ($ada) $this->db->where('kunci', $kunci)->update('pengaturan', array('nilai' => $nilai));
            else $this->db->insert('pengaturan', array('kunci' => $kunci, 'nilai' => $nilai));
        }
        $this->Simrs_model->audit('Ubah pengaturan rumah sakit');
        $this->flash('Pengaturan tersimpan.');
        redirect('pengaturan');
    }
    public function bersihkan_cache() {
        $this->load->library('app_cache');
        $n = $this->app_cache->clear();
        $this->flash('Cache dibersihkan: ' . $n . ' file.');
        redirect('pengaturan');
    }
    public function backup() {
        if ($this->session->userdata('role') !== 'admin') show_404();
        $out = "-- Backup SIMRS MediCare " . date('Y-m-d H:i:s') . "\nSET FOREIGN_KEY_CHECKS=0;\n";
        foreach ($this->db->list_tables() as $tabel) {
            $rows = $this->db->get($tabel)->result_array();
            $out .= "\n-- Tabel: $tabel (" . count($rows) . " baris)\n";
            foreach ($rows as $row) {
                $cols = implode(', ', array_keys($row));
                $vals = array();
                foreach ($row as $v) {
                    $vals[] = ($v === NULL) ? 'NULL' : $this->db->escape($v);
                }
                $out .= "INSERT INTO $tabel ($cols) VALUES (" . implode(', ', $vals) . ");\n";
            }
        }
        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $this->Simrs_model->audit('Backup database');
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename=backup-simrs-' . date('Ymd-His') . '.sql');
        echo $out;
    }
    public function health() {
        header('Content-Type: application/json');
        $db_ok = FALSE;
        try { $db_ok = (bool)$this->db->query('SELECT 1'); } catch (Exception $e) { $db_ok = FALSE; }
        echo json_encode(array('status' => $db_ok ? 'ok' : 'db_error',
            'waktu' => date('c'), 'php' => PHP_VERSION));
    }
}
