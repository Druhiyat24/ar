<?php
defined('BASEPATH') or exit('No direct script access allowed');

/* =====================================================================
   SAKLAR EDISI DESEMBER / NATAL (kembaran ap_dev/tampilan.php)

   LOGIN_EVENT  'auto'     = ikut tanggal: sepanjang DESEMBER edisi Natal
                             (login + hiasan sidebar/navbar), bulan lain biasa
                'natal'    = paksa edisi Natal
                'original' = paksa tampilan biasa

   Boleh dicoba lewat alamat ?tampilan=natal di halaman mana pun - hanya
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
        if ($minta === 'natal' || $minta === 'original') {
            return $minta;
        }
        if (LOGIN_EVENT === 'natal' || LOGIN_EVENT === 'original') {
            return LOGIN_EVENT;
        }
        $bulan = (int) (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('n');
        return ($bulan === 12) ? 'natal' : 'original';
    }
}
