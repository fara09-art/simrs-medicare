<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../application/libraries/Bisnis.php';
require_once __DIR__ . '/../../application/libraries/Pdf_writer.php';
require_once __DIR__ . '/../../application/libraries/Xlsx_writer.php';
require_once __DIR__ . '/../../application/libraries/Web_push.php';

/** Tes unit logika bisnis SIMRS MediCare (Bab 50). */
class BisnisTest extends TestCase {
    private $bisnis;
    protected function setUp(): void { $this->bisnis = new Bisnis(); }

    public function testTriaseKritisLevelSatu() {
        $this->assertSame('1 - Resusitasi',
            $this->bisnis->level_triase(98, 80, 36.5, 'Tidak sadar', 'pingsan'));
    }
    public function testTriaseNyeriDadaLevelDua() {
        $this->assertSame('2 - Emergent',
            $this->bisnis->level_triase(97, 90, 36.5, 'Sadar', 'nyeri dada'));
    }
    public function testSkorMst() {
        $this->assertSame(3, $this->bisnis->skor_mst('6-10 kg', 'Menurun'));
        $this->assertSame(0, $this->bisnis->skor_mst('Tidak turun', 'Baik'));
    }
    public function testKompatibilitasDarah() {
        $this->assertTrue($this->bisnis->kompatibel_darah('O+', 'AB'));
        $this->assertFalse($this->bisnis->kompatibel_darah('AB+', 'O'));
    }
    public function testPdfValid() {
        $pdf = new Pdf_writer();
        $this->assertStringStartsWith('%PDF-1.4', $pdf->buat('Kwitansi', array('Total')));
    }
    public function testXlsxValid() {
        $xlsx = new Xlsx_writer();
        $isi = $xlsx->buat(array('Data' => array(array('Nama', 'Nilai'), array('Pasien', 2))));
        $this->assertStringStartsWith('PK', $isi);
    }
    public function testKunciVapidDanJwt() {
        $kunci = Web_push::buat_kunci();
        putenv('VAPID_PUBLIC_KEY=' . $kunci['public']);
        putenv('VAPID_PRIVATE_KEY=' . $kunci['private']);
        $push = new Web_push();
        $this->assertTrue($push->siap());
        $jwt = $push->buat_jwt('https://fcm.googleapis.com/fcm/send/abc');
        $this->assertSame(3, count(explode('.', $jwt)));
    }
}
