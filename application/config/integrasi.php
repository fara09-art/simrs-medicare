<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Konfigurasi integrasi eksternal (Bab 36, 38, 39).
 * Isi lewat environment variable di server produksi, JANGAN commit
 * kredensial asli ke GitHub. Tanpa kredensial, data tetap masuk antrian.
 */
$config['bpjs'] = array(
    'base_url'  => getenv('BPJS_BASE_URL') ?: 'https://apijkn.bpjs-kesehatan.go.id/vclaim-rest',
    'antrean_url' => getenv('BPJS_ANTREAN_URL') ?: 'https://apijkn.bpjs-kesehatan.go.id/antreanrs',
    'cons_id'   => getenv('BPJS_CONS_ID') ?: '',
    'secret_key' => getenv('BPJS_SECRET_KEY') ?: '',
    'user_key'  => getenv('BPJS_USER_KEY') ?: '',
    'kode_ppk'  => getenv('BPJS_KODE_PPK') ?: '',
);
$config['satusehat'] = array(
    'auth_url' => getenv('SATUSEHAT_AUTH_URL') ?: 'https://api-satusehat.kemkes.go.id/oauth2/v1',
    'base_url' => getenv('SATUSEHAT_BASE_URL') ?: 'https://api-satusehat.kemkes.go.id/fhir-r4/v1',
    'client_id' => getenv('SATUSEHAT_CLIENT_ID') ?: '',
    'client_secret' => getenv('SATUSEHAT_CLIENT_SECRET') ?: '',
    'organization_id' => getenv('SATUSEHAT_ORG_ID') ?: '',
);
$config['notifikasi'] = array(
    'smtp_host' => getenv('SMTP_HOST') ?: '',
    'smtp_port' => getenv('SMTP_PORT') ?: 587,
    'smtp_user' => getenv('SMTP_USER') ?: '',
    'smtp_pass' => getenv('SMTP_PASS') ?: '',
    'smtp_from' => getenv('SMTP_FROM') ?: 'noreply@medicare.local',
    'wa_gateway_url' => getenv('WA_GATEWAY_URL') ?: '',
    'wa_token' => getenv('WA_TOKEN') ?: '',
);

$config['orthanc'] = array(
    'base_url' => getenv('ORTHANC_URL') ?: '',
    'username' => getenv('ORTHANC_USER') ?: '',
    'password' => getenv('ORTHANC_PASS') ?: '',
);
