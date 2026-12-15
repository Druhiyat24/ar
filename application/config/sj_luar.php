<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Akun layanan untuk cetakan Surat Jalan dari program lain
|--------------------------------------------------------------------------
|
| Dipakai modal detail invoice (Arnag::lihat_sj_knitting & lihat_sj_material):
| halaman cetak SJ di kedua program ini dijaga login, sedangkan cookie sesinya
| samesite=lax - tidak pernah ikut terkirim dari iframe. Jadi AR yang
| mengambilkan PDF-nya dengan akun di bawah ini, lalu mengalirkannya ke layar.
| Akunnya cuma dipakai untuk membaca cetakan SJ.
|
|   sj_knitting  aplikasi knitting  - SJ OFC/OUT
|   sj_wip       nds_wip            - SJ GK/OUT (out material)
|
| sj_erp BEDA SENDIRI: cetakan SJ garment (FG/GACC/GEN/WIP/SCR/SPCK) memang
| terbuka, jadi tidak perlu akun dan tidak lewat AR - alamatnya langsung
| dipasang di <iframe> modal detail invoice. Justru karena itu alamatnya ada
| DUA: browser menolak iframe http di dalam halaman https (mixed content),
| jadi yang dipakai harus yang skemanya sama dengan cara AR dibuka. Yang
| memilih Arnag::_sj_erp_alamat().
|
| Nilainya bisa ditimpa lewat environment (SJ_KNITTING_URL / _USER / _PASS,
| SJ_WIP_URL / _USER / _PASS, SJ_ERP_URL) kalau di server tidak mau ditulis
| di berkas ini. SJ_ERP_URL boleh lebih dari satu, dipisah titik koma.
|
*/

/* ---- cetakan SJ garment di SIGNAL BIT / erp (tanpa login) ---- */
$config['sj_erp_url'] = array(
    'https://nag.ddns.net:8343/erp/pages/forms/', // dipakai saat AR dibuka https
    'http://nag.ddns.net:8080/erp/pages/forms/',  // dipakai saat AR dibuka http
);

$config['sj_knitting_url']  = 'http://nag.ddns.net:8888/knitting/public/index.php/';
$config['sj_knitting_user'] = 'guest';
$config['sj_knitting_pass'] = 'guest';

$config['sj_wip_url']  = 'http://nag.ddns.net:8003/nds_wip/public/index.php/';
$config['sj_wip_user'] = 'guest';
$config['sj_wip_pass'] = 'guest';
