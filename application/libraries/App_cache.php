<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Cache-aside sederhana berbasis file (Bab 20). Siap diganti Redis/APCu. */
class App_cache {
    private $dir;
    public function __construct() {
        $this->dir = APPPATH . 'cache/app/';
        if (!is_dir($this->dir)) @mkdir($this->dir, 0775, TRUE);
    }
    private function path($key) { return $this->dir . md5($key) . '.cache'; }
    public function get($key) {
        $p = $this->path($key);
        if (!is_file($p)) return NULL;
        $data = @unserialize(file_get_contents($p));
        if (!$data || $data['exp'] < time()) { @unlink($p); return NULL; }
        return $data['val'];
    }
    public function set($key, $val, $ttl = 300) {
        @file_put_contents($this->path($key), serialize(array('exp' => time() + $ttl, 'val' => $val)));
    }
    public function remember($key, $ttl, $callback) {
        $v = $this->get($key);
        if ($v !== NULL) return $v;
        $v = call_user_func($callback);
        $this->set($key, $v, $ttl);
        return $v;
    }
    public function clear() {
        $n = 0;
        foreach (glob($this->dir . '*.cache') ?: array() as $f) { if (@unlink($f)) $n++; }
        return $n;
    }
    public function stats() {
        $files = glob($this->dir . '*.cache') ?: array();
        $size = 0;
        foreach ($files as $f) $size += filesize($f);
        return array('files' => count($files), 'bytes' => $size,
            'opcache' => function_exists('opcache_get_status') && opcache_get_status() !== FALSE);
    }
}
