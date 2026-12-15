import re, sqlite3, pathlib, shutil, subprocess, time, sys
import urllib.request, urllib.parse, http.cookiejar, json

SRC = pathlib.Path(__file__).resolve().parent.parent
DST = pathlib.Path('/tmp/simrs-test')
if DST.exists(): shutil.rmtree(DST)
shutil.copytree(SRC, DST)

sql = (SRC/'database/simrs_medicare.sql').read_text()
lines = []
for line in sql.splitlines():
    if line.startswith(('CREATE DATABASE','USE ','--')): continue
    if 'SHA2(' in line: continue
    line = line.replace('ENGINE=InnoDB','').replace('INT AUTO_INCREMENT PRIMARY KEY','INTEGER PRIMARY KEY AUTOINCREMENT')
    line = line.replace('NOW()',"datetime('now')")
    lines.append(line)
db = sqlite3.connect(DST/'simrs.sqlite')
db.executescript('\n'.join(lines)); db.commit(); db.close()

cfg = (DST/'application/config/config.php').read_text()
cfg = re.sub(r"\$config\['base_url'\] = .*?;", "$config['base_url'] = 'http://127.0.0.1:8099/';", cfg)
(DST/'application/config/config.php').write_text(cfg)
dbcfg = (DST/'application/config/database.php').read_text()
for kunci, nilai in [('hostname',"''"),('username',"''"),('password',"''"),
                     ('database',f"'{DST}/simrs.sqlite'"),('dbdriver',"'sqlite3'")]:
    dbcfg = re.sub(rf"'{kunci}' => .*?,", f"'{kunci}' => {nilai},", dbcfg)
(DST/'application/config/database.php').write_text(dbcfg)

server = subprocess.Popen(['php','-S','127.0.0.1:8099','-t',str(DST)],
    stdout=open('/tmp/php-server.log','w'), stderr=subprocess.STDOUT)
time.sleep(2)
BASE='http://127.0.0.1:8099/'
cj = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
hasil=[]
def req(path, data=None, headers=None, raw=False):
    body=None; hd=headers or {}
    if data is not None:
        if raw: body=data.encode(); hd['Content-Type']='application/json'
        else: body=urllib.parse.urlencode(data).encode()
    r=urllib.request.Request(BASE+path,data=body,headers=hd)
    try:
        with opener.open(r,timeout=15) as resp:
            return resp.status, resp.read().decode('utf-8','ignore')
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode('utf-8','ignore')
def csrf(html):
    m=re.search(r'name="csrf_test_name" value="([^"]+)"',html)
    return m.group(1) if m else ''
def cek(nama,kondisi,detail=''):
    hasil.append((nama,bool(kondisi)))
    print(('[OK] ' if kondisi else '[GAGAL] ')+nama+(' '+detail if detail and not kondisi else ''))

try:
    s,h=req('auth/login'); cek('Halaman login', s==200 and 'SIMRS MediCare' in h, str(s))
    s,h=req('auth/login',{'csrf_test_name':csrf(h),'username':'admin','password':'admin123'})
    cek('Login admin', 'Dashboard' in h, h[:200])
    for path in ['dashboard','pasien','pendaftaran','rawat_jalan','rawat_inap','farmasi',
                 'kasir','master','laporan','profil','pengaturan','datamart','laporan_rl','keuangan']:
        s,h=req(path); cek('Menu '+path, s==200 and 'Fatal' not in h, str(s)+' '+h[:150])
    slugs=['penjamin','tindakan','icd10','lab','igd','radiologi','operasi','gizi','logistik',
        'kepegawaian','jasa_medis','akuntansi','portal_booking','kios','notifikasi','formulir',
        'bpjs','satusehat','casemix','bank_darah','cppt']
    for slug in slugs:
        s,h=req('modul/index/'+slug)
        cek('Modul '+slug, s==200 and 'Tambah Data' in h, str(s)+' '+h[:150])
        s,h=req('modul/simpan/'+slug,{'csrf_test_name':csrf(h),'status':''})
        cek('Simpan modul '+slug, s==200, str(s))
    # pendalaman
    s,h=req('modul/index/lab'); tok=csrf(h)
    s,h=req('modul/simpan/lab',{'csrf_test_name':tok,'pasien_id':'1','tarif':'150000',
        'pemeriksaan':'Gula darah','status':'Order'})
    cek('Lab billing otomatis', 'Tagihan kasir' in h, h[:250])
    s,h=req('modul/index/igd'); tok=csrf(h)
    s,h=req('modul/simpan/igd',{'csrf_test_name':tok,'pasien_id':'1','keluhan':'nyeri dada',
        'spo2':'97','nadi':'90','suhu':'36.5','kesadaran':'Sadar','status':'Triase'})
    cek('Triase ESI otomatis', '2 - Emergent' in h, h[:250])
    s,h=req('modul/index/gizi'); tok=csrf(h)
    s,h=req('modul/simpan/gizi',{'csrf_test_name':tok,'pasien_id':'1','tarif':'50000',
        'penurunan_bb':'6-10 kg','nafsu_makan':'Menurun','diet':'Diet lunak','status':'Order'})
    cek('Skor MST + billing gizi', 'Skor MST otomatis: 3' in h and 'Tagihan kasir' in h, h[:250])
    s,h=req('modul/index/akuntansi'); tok=csrf(h)
    s,h=req('modul/simpan/akuntansi',{'csrf_test_name':tok,'akun_debit':'Kas','akun_kredit':'Pendapatan',
        'jumlah_debit':'100000','jumlah_kredit':'90000','status':'Posting'})
    cek('Jurnal tidak seimbang ditolak', 'tidak seimbang' in h, h[:250])
    s,h=req('farmasi'); tok=csrf(h)
    s,h=req('farmasi/layani_resep',{'csrf_test_name':tok,'nama_obat':'Paracetamol','jumlah':'5','pasien_id':'1'})
    cek('Resep FEFO + billing', 'FEFO' in h and 'Tagihan kasir' in h, h[:250])
    s,h=req('kasir/kwitansi_pdf/1'); cek('Kwitansi PDF', s==200 and h.startswith('%PDF'), str(s))
    s,h=req('laporan/ekspor_excel'); cek('Ekspor XLSX asli', s==200 and h[:2]=='PK', str(s))
    s,h=req('laporan_rl/ekspor'); cek('Ekspor RL XLSX', s==200 and h[:2]=='PK', str(s))
    s,h=req('modul/datatable/lab?draw=1&start=0&length=5')
    cek('DataTables server-side', s==200 and 'recordsTotal' in h, h[:150])
    s,h=req('portal'); cek('Portal publik', s==200 and 'Booking' in h, str(s))
    s,h=req('portal/minta_otp',{'no_rm':'RM202612130001','telepon':'081234567890'})
    cek('Minta OTP portal', 'Kode OTP dikirim' in h, h[:250])
    s,h=req('kios'); cek('Kios publik', s==200, str(s))
    s,h=req('api/login',json.dumps({'username':'admin','password':'admin123'}),raw=True)
    token=json.loads(h).get('token','') if s==200 else ''
    cek('API login token', bool(token), h[:200])
    hd={'Authorization':'Bearer '+token}
    for path in ['api/referensi','api/antrian','api/pasien']:
        s,h=req(path,headers=hd); cek('API '+path, s==200, str(s))
    s,h=req('datamart'); tok=csrf(h)
    s,h=req('datamart/etl',{'csrf_test_name':tok}); cek('ETL data mart', 'ETL selesai' in h, h[:150])
    s,h=req('pengaturan/backup'); cek('Backup database', s==200 and 'INSERT INTO' in h, str(s))
    s,h=req('pengaturan/health'); cek('Health check', '"ok"' in h, h[:100])
    s,h=req('realtime/stream'); cek('SSE realtime', s==200 and 'retry:' in h, str(s))
    s,h=req('manifest.json'); cek('PWA manifest', s==200 and 'MediCare' in h, str(s))
    # kasir bayar -> jurnal otomatis
    s,h=req('kasir/detail/1'); tok=csrf(h)
    s,h=req('kasir/bayar/1',{'csrf_test_name':tok,'jumlah':'10000','metode':'Tunai'})
    cek('Pembayaran kasir', 'Pembayaran tercatat' in h, h[:200])
    s,h=req('keuangan'); cek('Jurnal otomatis di laporan keuangan', 'Pendapatan' in h, h[:200])
    # daftar akun baru
    req('auth/logout')
    s,h=req('auth/daftar'); cek('Halaman daftar', s==200 and 'Daftar Akun' in h, str(s))
    s,h=req('auth/daftar',{'csrf_test_name':csrf(h),'nama':'Admin Baru','username':'adminbaru',
        'role':'kasir','password':'password123','konfirmasi':'password123'})
    cek('Pendaftar pertama jadi admin masuk dashboard', 'Dashboard' in h, h[:200])
    req('auth/logout')
    s,h=req('auth/daftar')
    s,h=req('auth/daftar',{'csrf_test_name':csrf(h),'nama':'Petugas Baru','username':'petugasbaru',
        'role':'kasir','password':'password123','konfirmasi':'password123'})
    cek('Daftar berikutnya menunggu aktivasi admin', 'menunggu diaktifkan' in h, h[:200])
    req('auth/logout')
    s,h=req('auth/daftar')
    s,h=req('auth/daftar',{'csrf_test_name':csrf(h),'nama':'Duplikat','username':'petugasbaru',
        'role':'kasir','password':'password123','konfirmasi':'password123'})
    cek('Username duplikat ditolak', 'sudah dipakai' in h, h[:200])
    s,h=req('auth/login'); tok=csrf(h)
    s,h=req('auth/login',{'csrf_test_name':tok,'username':'admin','password':'admin123'})
    cek('Login admin lagi', 'Dashboard' in h, h[:200])
    # lupa password
    req('auth/logout')
    s,h=req('auth/lupa'); cek('Halaman lupa password', s==200 and 'Lupa Password' in h, str(s))
    s,h=req('auth/lupa',{'csrf_test_name':csrf(h),'username':'adminbaru'})
    cek('Minta tautan reset', 'tautan reset password sudah dikirim' in h, h[:200])
    s,h=req('auth/reset/tokenngawur')
    cek('Token reset ngawur ditolak', 'tidak valid' in h, h[:200])
    s,h=req('auth/login'); tok=csrf(h)
    s,h=req('auth/login',{'csrf_test_name':tok,'username':'admin','password':'admin123'})
    cek('Login admin lagi setelah lupa', 'Dashboard' in h, h[:200])
    # 2FA
    s,h=req('profil'); tok=csrf(h)
    s,h=req('profil/aktifkan_2fa',{'csrf_test_name':tok})
    m=re.search(r'<code>([A-Z2-7]{16})</code>',h)
    secret=m.group(1) if m else ''
    cek('Aktifkan 2FA + secret', bool(secret), h[:200])
    req('auth/logout')
    s,h=req('auth/login'); tok=csrf(h)
    s,h=req('auth/login',{'csrf_test_name':tok,'username':'admin','password':'admin123'})
    cek('Login minta 2FA', 'Verifikasi Dua Faktor' in h, h[:200])
    code=subprocess.run(['php','-r',f'define("BASEPATH","x"); include "{DST}/application/libraries/Totp.php"; $t=new Totp(); echo $t->code("{secret}");'],
        capture_output=True,text=True).stdout.strip()
    s,h=req('auth/verifikasi_2fa',{'csrf_test_name':csrf(h),'kode':code})
    cek('Verifikasi 2FA masuk dashboard', 'Dashboard' in h, h[:200])
finally:
    server.terminate()
gagal=[n for n,ok in hasil if not ok]
print(f"\n{len(hasil)-len(gagal)}/{len(hasil)} skenario lulus")
if gagal: print('Gagal:',', '.join(gagal))
sys.exit(1 if gagal else 0)
