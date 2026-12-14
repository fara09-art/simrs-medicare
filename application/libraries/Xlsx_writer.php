<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Pembuat file .xlsx asli (Office Open XML) tanpa library eksternal. */
class Xlsx_writer {
    /** $sheets: array nama_sheet => array baris, tiap baris array sel */
    public function buat($sheets) {
        $files = $this->daftar_file($sheets);
        if (!class_exists('ZipArchive')) return $this->zip_manual($files);
        $zip = new ZipArchive();
        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        foreach ($files as $nama_file => $isi_file) $zip->addFromString($nama_file, $isi_file);
        $zip->close();
        $isi = file_get_contents($tmp);
        @unlink($tmp);
        return $isi;
    }
    /** Penulis ZIP metode store murni PHP bila ekstensi zip tidak tersedia. */
    private function zip_manual($files) {
        $lokal = ''; $sentral = ''; $offset = 0;
        foreach ($files as $nama => $isi) {
            $crc = crc32($isi); $ukuran = strlen($isi);
            $header = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 0, $crc, $ukuran, $ukuran,
                strlen($nama), 0) . $nama;
            $lokal .= $header . $isi;
            $sentral .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 0, $crc,
                $ukuran, $ukuran, strlen($nama), 0, 0, 0, 0, 0, $offset) . $nama;
            $offset += strlen($header) + $ukuran;
        }
        $akhir = pack('VvvvvVVv', 0x06054b50, 0, 0, count($files), count($files),
            strlen($sentral), strlen($lokal), 0);
        return $lokal . $sentral . $akhir;
    }
    private function daftar_file($sheets) {
        $files = array();
        $nama = array_keys($sheets);
        $files['[Content_Types].xml'] = $this->content_types(count($nama));
        $files['_rels/.rels'] = (
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $files['xl/workbook.xml'] = $this->workbook($nama);
        $files['xl/_rels/workbook.xml.rels'] = $this->workbook_rels(count($nama));
        $i = 1;
        foreach ($sheets as $rows) {
            $files['xl/worksheets/sheet' . $i . '.xml'] = $this->sheet($rows);
            $i++;
        }
        return $files;
    }
    public function unduh($nama_file, $sheets) {
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nama_file . '"');
        echo $this->buat($sheets);
    }
    private function content_types($n) {
        $s = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        for ($i = 1; $i <= $n; $i++) {
            $s .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" '
                . 'ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return $s . '</Types>';
    }
    private function workbook($nama) {
        $s = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>';
        foreach ($nama as $i => $n) {
            $s .= '<sheet name="' . htmlspecialchars(substr($n, 0, 31), ENT_QUOTES) . '" sheetId="'
                . ($i + 1) . '" r:id="rId' . ($i + 1) . '"/>';
        }
        return $s . '</sheets></workbook>';
    }
    private function workbook_rels($n) {
        $s = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        for ($i = 1; $i <= $n; $i++) {
            $s .= '<Relationship Id="rId' . $i . '" '
                . 'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" '
                . 'Target="worksheets/sheet' . $i . '.xml"/>';
        }
        return $s . '</Relationships>';
    }
    private function kolom($i) {
        $huruf = '';
        do { $huruf = chr(65 + ($i % 26)) . $huruf; $i = intdiv($i, 26) - 1; } while ($i >= 0);
        return $huruf;
    }
    private function sheet($rows) {
        $s = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach (array_values($rows) as $r => $row) {
            $s .= '<row r="' . ($r + 1) . '">';
            foreach (array_values($row) as $c => $sel) {
                $ref = $this->kolom($c) . ($r + 1);
                if (is_numeric($sel)) {
                    $s .= '<c r="' . $ref . '"><v>' . $sel . '</v></c>';
                } else {
                    $s .= '<c r="' . $ref . '" t="inlineStr"><is><t>'
                        . htmlspecialchars((string)$sel, ENT_QUOTES) . '</t></is></c>';
                }
            }
            $s .= '</row>';
        }
        return $s . '</sheetData></worksheet>';
    }
}
