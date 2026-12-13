<?php defined('BASEPATH') OR exit('No direct script access allowed');
/** Server-Sent Events (Bab 40): event bus dari tabel app_event. */
class Realtime extends MY_Controller {
    public function stream() {
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('X-Accel-Buffering: no');
        $terakhir = (int)$this->input->get('last_id');
        if (!$terakhir && $this->db->table_exists('app_event')) {
            $row = $this->db->select_max('id')->get('app_event')->row();
            $terakhir = $row ? (int)$row->id : 0;
        }
        // Kirim event terbaru lalu tutup; EventSource akan menyambung ulang otomatis.
        if ($this->db->table_exists('app_event')) {
            $events = $this->db->where('id >', $terakhir)->order_by('id', 'ASC')
                ->limit(20)->get('app_event')->result();
            foreach ($events as $e) {
                echo 'id: ' . (int)$e->id . "\n";
                echo 'data: ' . str_replace(array("\r", "\n"), ' ', $e->pesan) . "\n\n";
            }
        }
        echo "retry: 5000\n";
        echo "data: \n\n";
        @ob_flush(); flush();
    }
}
