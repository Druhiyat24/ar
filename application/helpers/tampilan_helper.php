<?php
defined('BASEPATH') or exit('No direct script access allowed');

/* =====================================================================
   SAKLAR EDISI DESEMBER / NATAL & JANUARI / TAHUN BARU
   (kembaran ap_dev/tampilan.php)

   LOGIN_EVENT  'auto'      = ikut tanggal: 1-30 DESEMBER edisi Natal,
                              31 DESEMBER s/d 31 JANUARI edisi Tahun Baru
                              (login + hiasan sidebar/navbar), tanggal lain biasa
                'natal'     = paksa edisi Natal
                'tahunbaru' = paksa edisi Tahun Baru
                'original'  = paksa tampilan biasa

   Boleh dicoba lewat alamat ?tampilan=natal atau ?tampilan=tahunbaru di
   halaman mana pun - hanya
   mengganti tampilan, tidak menyentuh menu, hak akses, maupun data.
   Bulan dihitung dgn waktu Jakarta supaya gantinya tepat tengah malam WIB.
   ===================================================================== */
if (!defined('LOGIN_EVENT')) {
    define('LOGIN_EVENT', 'auto');
}

if (!function_exists('login_event')) {
    function login_event()
    {
        $minta = isset($_GET['tampilan']) ? strtolower(trim((string) $_GET['tampilan'])) : '';
        $wajah = array('natal', 'tahunbaru', 'original');
        if (in_array($minta, $wajah, true)) {
            return $minta;
        }
        if (in_array(LOGIN_EVENT, $wajah, true)) {
            return LOGIN_EVENT;
        }
        $kini  = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        $bulan = (int) $kini->format('n');
        $tgl   = (int) $kini->format('j');
        if ($bulan === 12 && $tgl === 31) { return 'tahunbaru'; } // malam tahun baru
        if ($bulan === 12) { return 'natal'; }
        if ($bulan === 1)  { return 'tahunbaru'; }
        return 'original';
    }
}

/* Angka tahun di hiasan Tahun Baru ("HAPPY NEW YEAR 2027"). Di bulan
   Desember (pratinjau ?tampilan=tahunbaru) yang tampil tahun depan. */
if (!function_exists('tahun_baru_angka')) {
    function tahun_baru_angka()
    {
        $kini = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
        $tahun = (int) $kini->format('Y');
        return ((int) $kini->format('n') === 12) ? $tahun + 1 : $tahun;
    }
}
