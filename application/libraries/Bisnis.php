<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Logika bisnis klinis SIMRS MediCare (Bab 26, 29, 43, 49). */
class Bisnis {
    /** Level triase ESI 1-5 dari tanda vital & keluhan (Bab 26). */
    public function level_triase($spo2, $nadi, $suhu, $kesadaran, $keluhan) {
        $keluhan = strtolower((string)$keluhan);
        $kritis = array('tidak sadar', 'henti napas', 'henti jantung', 'kejang', 'perdarahan hebat');
        foreach ($kritis as $k) if (strpos($keluhan, $k) !== FALSE) return '1 - Resusitasi';
        if (strtolower((string)$kesadaran) === 'tidak sadar') return '1 - Resusitasi';
        if (($spo2 && $spo2 < 90) || ($nadi && ($nadi > 130 || $nadi < 40))) return '2 - Emergent';
        $darurat = array('nyeri dada', 'sesak', 'stroke', 'lumpuh', 'trauma kepala');
        foreach ($darurat as $k) if (strpos($keluhan, $k) !== FALSE) return '2 - Emergent';
        if (($spo2 && $spo2 < 95) || ($nadi && $nadi > 110) || ($suhu && $suhu >= 39)) return '3 - Urgent';
        $sedang = array('demam', 'muntah', 'diare', 'nyeri perut', 'luka');
        foreach ($sedang as $k) if (strpos($keluhan, $k) !== FALSE) return '4 - Less Urgent';
        return '5 - Non Urgent';
    }
    /** Skor Malnutrition Screening Tool (Bab 29). */
    public function skor_mst($penurunan_bb, $nafsu_makan) {
        $skor = 0;
        $bb = strtolower((string)$penurunan_bb);
        if (strpos($bb, '>15') !== FALSE || strpos($bb, 'lebih dari 15') !== FALSE) $skor += 4;
        elseif (strpos($bb, '11-15') !== FALSE || strpos($bb, '11 - 15') !== FALSE) $skor += 3;
        elseif (strpos($bb, '6-10') !== FALSE || strpos($bb, '6 - 10') !== FALSE) $skor += 2;
        elseif (strpos($bb, '1-5') !== FALSE || strpos($bb, '1 - 5') !== FALSE) $skor += 1;
        elseif (strpos($bb, 'ya') !== FALSE || strpos($bb, 'turun') !== FALSE) $skor += 2;
        $nafsu = strtolower((string)$nafsu_makan);
        if (strpos($nafsu, 'menurun') !== FALSE || strpos($nafsu, 'kurang') !== FALSE
            || strpos($nafsu, 'tidak') !== FALSE) $skor += 1;
        return $skor;
    }
    public function risiko_gizi($skor) {
        if ($skor >= 2) return 'Risiko malnutrisi - rujuk ahli gizi';
        return 'Risiko rendah';
    }
    /** Kompatibilitas ABO donor -> penerima (Bab 49). */
    public function kompatibel_darah($golongan_donor, $golongan_pasien) {
        $donor = strtoupper(preg_replace('/[^A-Za-z]/', '', (string)$golongan_donor));
        $pasien = strtoupper(preg_replace('/[^A-Za-z]/', '', (string)$golongan_pasien));
        if (!$donor || !$pasien) return NULL; // belum bisa dinilai
        $peta = array(
            'O' => array('O', 'A', 'B', 'AB'),
            'A' => array('A', 'AB'),
            'B' => array('B', 'AB'),
            'AB' => array('AB'),
        );
        return isset($peta[$donor]) && in_array($pasien, $peta[$donor]);
    }
    /** Persentase kelengkapan rekam medis dari field yang terisi (Bab 43). */
    public function kelengkapan_rm($data) {
        $wajib = array('diagnosa_icd', 'prosedur_icd', 'tracer');
        $terisi = 0;
        foreach ($wajib as $f) if (!empty($data[$f])) $terisi++;
        return (int)round($terisi / count($wajib) * 100);
    }
    /** Estimasi tarif INA-CBG sederhana dari kelompok diagnosa (Bab 43). */
    public function estimasi_inacbg($diagnosa_icd, $tarif_rs) {
        $awalan = strtoupper(substr((string)$diagnosa_icd, 0, 1));
        $faktor = array('J' => 1.2, 'I' => 1.5, 'K' => 1.3, 'O' => 1.4, 'S' => 1.6, 'T' => 1.6);
        $f = isset($faktor[$awalan]) ? $faktor[$awalan] : 1.1;
        return round((float)$tarif_rs * $f);
    }
}
