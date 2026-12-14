<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Laporan keuangan dari jurnal akuntansi (Bab 33). */
class Keuangan extends MY_Controller {
    public function index() {
        $jurnal = $this->db->order_by('id', 'DESC')->get('jurnal')->result();
        $pendapatan = 0; $beban = 0; $kas = 0; $piutang = 0;
        foreach ($jurnal as $j) {
            $jumlah = (float)$j->jumlah;
            if (stripos($j->akun_kredit, 'pendapatan') !== FALSE) $pendapatan += $jumlah;
            if (stripos($j->akun_debit, 'beban') !== FALSE
                || stripos($j->akun_debit, 'biaya') !== FALSE) $beban += $jumlah;
            if (stripos($j->akun_debit, 'kas') !== FALSE) $kas += $jumlah;
            if (stripos($j->akun_kredit, 'kas') !== FALSE) $kas -= $jumlah;
            if (stripos($j->akun_debit, 'piutang') !== FALSE) $piutang += $jumlah;
        }
        // Piutang penjamin dari tagihan belum lunas
        $tagihan = $this->db->select_sum('total')->get_where('tagihan',
            array('status' => 'Belum Lunas'))->row();
        $piutang_tagihan = $tagihan && $tagihan->total ? (float)$tagihan->total : 0;
        $this->render('keuangan/index', array('title' => 'Laporan Keuangan',
            'pendapatan' => $pendapatan, 'beban' => $beban,
            'laba' => $pendapatan - $beban, 'kas' => $kas,
            'piutang' => $piutang + $piutang_tagihan, 'jurnal' => $jurnal));
    }
}
