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
| KENAPA ALAMATNYA LEBIH DARI SATU, DAN KENAPA LAN DULUAN (15 Des 2026).
|
| Satu jenis sumber boleh punya BEBERAPA alamat; dicoba berurutan sampai ada
| yang menjawab.
|
| Yang sebenarnya terjadi: SERVER AR TIDAK BISA MEMAKAI NAMA ddns-NYA SENDIRI.
| nag.ddns.net menunjuk ke IP publik kantor, dan server AR ada di dalam
| jaringan itu juga (10.10.5.60) - jadi waktu AR menembak nama itu, paketnya
| keluar lalu harus dipantulkan balik oleh router (hairpin NAT), dan router
| di sini tidak melakukannya. Hasilnya "Connection timed out" 8 detik, sama
| saja lewat port 80, 8080, maupun https 8243/8343. Dari komputer pemakai
| alamat yang sama justru jalan lancar, makanya sempat terlihat seperti soal
| port yang diblokir - bukan.
|
| Karena itu alamat LAN ditaruh PALING ATAS: tidak lewat NAT sama sekali,
| dan terbukti 0,04 detik (AP) dan 0,23 detik (ERP). Alamat ddns https
| ditinggal di bawahnya supaya AR tetap bisa menarik berkas kalau suatu saat
| dipindah ke luar jaringan kantor.
|
| Isi berkasnya sudah dibandingkan md5-nya lewat dua jalur itu - sama persis,
| jadi keduanya memang menunjuk deployment yang sama, bukan salinan lain.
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
| Alamat IP 10.10.5.x DI SINI TIDAK APA-APA, dan memang disengaja. Larangan
| memakai IP internal berlaku untuk tautan yang diklik pemakai di browser -
| ada pemakai yang tidak bisa membukanya. Yang di berkas ini bukan tautan:
| yang menembaknya server AR sendiri, dan hasilnya disalin ke uploads/
| debitnote/ milik AR, lalu pemakai membukanya dari AR. Browser pemakai tidak
| pernah menyentuh alamat ini.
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
    'http://10.10.5.60/ap/module/AP/file_pdf/',         // LAN - tanpa NAT
    'https://nag.ddns.net:8243/ap/module/AP/file_pdf/', // kalau AR di luar kantor
);
/* Sudah pasti AR dan AP satu mesin: http://10.10.5.60/ar/ dan /ap/ dijawab
   Apache yang sama (2.4.51 / PHP 7.4.24), dan itu mesin yang sama dengan
   nag.ddns.net:8243. Jadi jalur folder sebenarnya bisa dipakai - tinggal
   diisi path folder AP di disk, mis. FCPATH . '../ap/module/AP/file_pdf/'.
   Belum diisi karena path persisnya belum dicek langsung di servernya, dan
   lewat LAN sudah 0,04 detik - tidak ada yang mendesak. Folder yang tidak
   ada dilewati diam-diam, jadi salah isi pun tidak merusak apa-apa. */
$config['dok_reqdn_dir'] = array();

/* ---- Memo (aplikasi SIGNAL BIT / erp) ---- */
$config['dok_memo_url'] = array(
    'http://10.10.5.62:8080/erp/pages/shp/upload/',     // LAN - tanpa NAT
    'https://nag.ddns.net:8343/erp/pages/shp/upload/',  // kalau AR di luar kantor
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
