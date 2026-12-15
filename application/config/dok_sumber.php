<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Tempat berkas lampiran Request DN & Memo
|--------------------------------------------------------------------------
|
| Dipakai Arnag::tarik_dn_doc - waktu sebuah Debit Note disimpan, lampiran
| yang sudah menempel di Request DN / Memo-nya DISALIN ke uploads/debitnote/
| milik AR sendiri. Yang disalin berkas fisiknya, jadi DN tetap punya bukti
| walau berkas di aplikasi asalnya nanti dihapus.
|
| CARA MENGAMBILNYA - LEWAT HTTP.
|
| AR berada di server yang BERBEDA dari AP maupun SIGNAL BIT, jadi berkasnya
| ditarik lewat alamat di bawah. Berkasnya statis, tidak dijaga login, jadi
| tidak perlu akun layanan seperti sj_luar.php.
|
| Yang menarik berkasnya SERVER AR, bukan browser pemakai. Jadi pemakai yang
| tidak bisa membuka alamat aplikasi asalnya tetap bisa melihat dan memakai
| lampirannya - sesudah tersalin, dibuka dari AR sendiri.
|
| KENAPA ALAMATNYA LEBIH DARI SATU (15 Des 2026).
|
| Satu jenis sumber boleh punya BEBERAPA alamat; dicoba berurutan sampai ada
| yang menjawab. Alasannya nyata: port 80 dan 8080 di nag.ddns.net TIDAK
| tembus dari luar jaringan kantor - server AR kena "Connection timed out"
| 8 detik per berkas, sementara dari komputer di kantor alamat yang sama
| jalan lancar. Alamat https (8243 / 8343) tembus dari dua-duanya, jadi itu
| yang ditaruh paling atas; alamat http lama ditinggal sebagai cadangan
| supaya di dalam kantor tetap jalan walau sertifikatnya nanti bermasalah.
|
| Alamat yang terbukti hidup DIINGAT selama satu permintaan, jadi DN dengan
| 5 lampiran tidak menunggu timeout alamat mati 5 kali - cuma sekali.
|
| _dir sengaja DIKOSONGKAN. Isinya daftar folder di disk, dan itu cuma berguna
| kalau suatu saat AR ditaruh satu server dengan aplikasi asalnya (lebih cepat,
| tidak lewat jaringan). Selama kosong, langsung lewat HTTP. Kalau diisi,
| folder yang tidak ada dilewati diam-diam. Catatan: ukuran berkas di layar
| hanya bisa ditampilkan lewat jalur folder; lewat HTTP yang ditampilkan nomor
| sumbernya - sengaja, supaya daftar lampiran tidak perlu menembak jaringan
| sekali per berkas hanya untuk mencari tahu ukurannya.
|
| Pakai NAMA DOMAIN (ddns), jangan alamat IP 10.10.5.x - yang menarik berkas
| memang server AR, bukan browser pemakai, tapi alamat domain tetap dipilih
| supaya satu nilai ini berlaku dari mana saja.
|
| Semuanya bisa ditimpa lewat environment kalau di server tidak mau ditulis di
| berkas ini: DOK_REQDN_URL / DOK_REQDN_DIR / DOK_MEMO_URL / DOK_MEMO_DIR /
| DOK_SSL_ABAIKAN. Untuk _URL dan _DIR, beberapa nilai dipisah titik koma.
|
| NAMA BERKAS - jangan diutak-atik di sini, ini cuma catatan:
|   Request DN  req_dn_dok. ADA DUA ERA KOLOM YANG TERBALIK - era lama
|               file_name = nama asli & file_name_as = nama fisik, era baru
|               sebaliknya. Yang dipakai: mana pun yang diawali kode no_req
|               (mis. RQDNNAG092600967). Lihat Model_nag::_dn_sumber_reqdn.
|   Memo        memo_file.file_name sudah berupa nama fisik apa adanya, dengan
|               awalan "<detik>_" dan sisanya ter-rawurlencode - jadi di disk
|               namanya benar-benar memuat '%'. Lewat HTTP harus di-rawurlencode
|               LAGI supaya '%' jadi '%25' (kalau tidak, Apache men-decode
|               %20 jadi spasi lalu 404). Aturan yang sama dipakai aplikasi
|               asalnya di memo_upload_fungsi.php.
|
*/

/* ---- Request Debit Note (aplikasi AP) ---- */
$config['dok_reqdn_url'] = array(
    'https://nag.ddns.net:8243/ap/module/AP/file_pdf/', // tembus dari luar
    'http://nag.ddns.net/ap/module/AP/file_pdf/',       // cadangan, dalam kantor
);
/* BELUM DIPASTIKAN - jangan diisi sebelum dicek di servernya.
   /ar dan /ap sama-sama dijawab Apache 2.4.51 / PHP 7.4.24 di port 8243,
   jadi MUNGKIN keduanya satu disk. Kalau benar, mengisi baris ini membuat
   lampiran disalin langsung dari folder - tanpa jaringan sama sekali, dan
   soal hairpin NAT di atas hilang sendiri. Misalnya:
       FCPATH . '../ap/module/AP/file_pdf/'
   Tapi 8243 bisa juga cuma reverse proxy ke dua mesin berbeda: AP live
   masih jalan di PHP 5.x (mysql_query), tidak cocok dengan PHP 7.4.24 yang
   dilaporkan port itu. Jadi dibiarkan kosong dulu - lewat https saja. */
$config['dok_reqdn_dir'] = array();

/* ---- Memo (aplikasi SIGNAL BIT / erp) ---- */
$config['dok_memo_url'] = array(
    'https://nag.ddns.net:8343/erp/pages/shp/upload/',  // tembus dari luar
    'http://nag.ddns.net:8080/erp/pages/shp/upload/',   // cadangan, dalam kantor
);
$config['dok_memo_dir'] = array();

/* Sertifikat https di 8243 & 8343 dipasang sendiri (self-signed), bukan dari
   penerbit yang dikenal, jadi pemeriksaannya DIMATIKAN - kalau tidak, setiap
   tarikan gagal dengan "SSL certificate problem" dan fitur ini mati total.
   Yang ditarik berkas lampiran dari server perusahaan sendiri, server ke
   server, bukan data login. Begitu nanti dipasang sertifikat resmi, cukup
   isi FALSE di sini (atau DOK_SSL_ABAIKAN=0 di environment). */
$config['dok_ssl_abaikan'] = TRUE;

/* Batas ukuran satu berkas yang ditarik (byte). Lebih dari ini dilewati dengan
   pesan, bukan diam-diam dipotong. */
$config['dok_maks_byte'] = 104857600; // 100 MB
