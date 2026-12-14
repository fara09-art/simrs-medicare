<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pembuat PDF teks sederhana tanpa library eksternal (pengganti Dompdf untuk kwitansi/laporan). */
class Pdf_writer {
    public function buat($judul, $baris) {
        $isi = "BT /F1 16 Tf 50 800 Td (" . $this->escape($judul) . ") Tj ET\n";
        $y = 770;
        foreach ($baris as $b) {
            $isi .= "BT /F1 11 Tf 50 $y Td (" . $this->escape($b) . ") Tj ET\n";
            $y -= 18;
            if ($y < 50) break;
        }
        $objek = array();
        $objek[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objek[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objek[3] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] "
            . "/Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>";
        $objek[4] = "<< /Length " . strlen($isi) . " >>\nstream\n" . $isi . "endstream";
        $objek[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $pdf = "%PDF-1.4\n";
        $offset = array();
        foreach ($objek as $i => $o) {
            $offset[$i] = strlen($pdf);
            $pdf .= "$i 0 obj\n$o\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; $i++) $pdf .= sprintf("%010d 00000 n \n", $offset[$i]);
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
    private function escape($s) {
        return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'),
            preg_replace('/[^\x20-\x7E]/', '', (string)$s));
    }
    public function unduh($nama_file, $judul, $baris) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nama_file . '"');
        echo $this->buat($judul, $baris);
    }
}
