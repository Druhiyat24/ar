<?php
defined('BASEPATH') or exit('No direct script access allowed');



/* ---- Request Debit Note (aplikasi AP) ---- */
$config['dok_reqdn_url'] = array(
    'http://10.10.5.60/ap/module/AP/file_pdf/',
    'https://nag.ddns.net:8243/ap/module/AP/file_pdf/',
);

$config['dok_reqdn_dir'] = array();

/* ---- Memo (aplikasi SIGNAL BIT) ---- */
$config['dok_memo_url'] = array(
    'http://10.10.5.62:8080/erp/pages/shp/upload/', 
    'https://nag.ddns.net:8343/erp/pages/shp/upload/',
);
$config['dok_memo_dir'] = array();

$config['dok_ssl_abaikan'] = TRUE;

/* Batas ukuran satu berkas yang ditarik (byte). */
$config['dok_maks_byte'] = 104857600; // 100 MB
