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
        if (function_exists('apcu_fetch')) {
            $ok = FALSE; $v = apcu_fetch('medicare_' . $key, $ok);
            if ($ok) return $v;
        }
        $p = $this->path($key);
        if (!is_file($p)) return NULL;
        $data = @unserialize(file_get_contents($p));
        if (!$data || $data['exp'] < time()) { @unlink($p); return NULL; }
        return $data['val'];
    }
    public function set($key, $val, $ttl = 300) {
        if (function_exists('apcu_store')) apcu_store('medicare_' . $key, $val, $ttl);
        if (class_exists('Redis') && getenv('REDIS_HOST')) {
            try { $r = new Redis(); $r->connect(getenv('REDIS_HOST'), (int)(getenv('REDIS_PORT') ?: 6379));
                $r->setex('medicare_' . $key, $ttl, serialize($val)); } catch (Exception $e) {}
        }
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
            'opcache' => function_exists('opcache_get_status') && opcache_get_status() !== FALSE,
            'apcu' => function_exists('apcu_fetch'), 'redis' => class_exists('Redis') && (bool)getenv('REDIS_HOST'));
    }
}
