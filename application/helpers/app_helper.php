<?php defined('BASEPATH') OR exit('No direct script access allowed');
if (!function_exists('e')) { function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
if (!function_exists('rupiah')) { function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); } }
if (!function_exists('tgl')) { function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; } }
if (!function_exists('badge_status')) {
    function badge_status($s) {
        $map = array('Menunggu'=>'warning','Diperiksa'=>'info','Selesai'=>'success','Batal'=>'secondary',
                     'Belum Lunas'=>'danger','Lunas'=>'success','Dirawat'=>'primary','Pulang'=>'success');
        $c = isset($map[$s]) ? $map[$s] : 'secondary';
        return '<span class="badge bg-' . $c . '">' . e($s) . '</span>';
    }
}
