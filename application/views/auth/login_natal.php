<?php
defined('BASEPATH') or exit('No direct script access allowed');
/* ===========================================================================
   LAPIS NATAL halaman login (edisi Desember) - dimuat views/auth/login.php
   tepat sesudah <body> kalau login_event() = 'natal' (helpers/tampilan_helper.php).

   SALINAN lapis Natal ap_dev/login_natal.php (CSS + titik lampu + salju),
   hanya alamat gambarnya yang diganti ke assets/nds/natal/. Kalau di ap_dev
   diubah, tempel juga ke sini. Gambar latar & posisi lampu sama persis.
   =========================================================================== */
$asetNatal = base_url('assets/nds/natal/');
?>
<style>
/* ===========================================================================
   LAPIS NATAL. Semua berawalan .ntl supaya gampang dicabut lagi; tidak ada
   satu pun ukuran milik login biasa yang diubah.
   =========================================================================== */

/* Warna langit & salju dicuplik dari latarnya sendiri, dipakai sebagai warna
   dasar halaman supaya bagian yang tidak tertutup gambar tetap menyatu. */
/* HANYA latar. Warna tulisan JANGAN disetel di <body>: isi kartu mewarisi
   dari sini, jadi kalau body dibuat terang "Remember me" ikut terang dan
   hilang di kartu yang putih. Tulisan di luar kartu diwarnai satu per satu
   di bawah. */
.ntl{ background:#081a3b !important; }

/* Gambar aslinya 2,4:1 - di layar 16:9 kiri-kanannya terpotong 26% (terasa
   ter-zoom). Jadi hamparan saljunya diperpanjang ke bawah sampai 16:9
   (2560x1440, scratchpad natal_169.py): di layar 16:9 gambar tampil UTUH.
   Ditempel ke ATAS - di layar yang lebih lebar, yang terpotong salju bawah. */
.ntl-latar{
  position:fixed; inset:0; z-index:0; pointer-events:none;
  background:url("<?= $asetNatal ?>natal.webp") center top / cover no-repeat;
}

/* Sedikit gelap di sisi kanan saja - tempat kartu berdiri - supaya tulisan di
   luar kartu tetap terbaca. Hanya di area langit; salju di bawah dibiarkan
   putih (kalau ikut digelapkan jadi abu-abu kotor). */
.ntl-latar::after{
  content:""; position:absolute; inset:0;
  background:linear-gradient(90deg, rgba(8,26,59,0) 42%, rgba(8,26,59,.42) 78%, rgba(8,26,59,.55) 100%);
  -webkit-mask-image:linear-gradient(180deg, #000 45%, rgba(0,0,0,0) 62%);
          mask-image:linear-gradient(180deg, #000 45%, rgba(0,0,0,0) 62%);
}

/* ------------------------------------------------------------ salju turun --
   Butir kecil & agak redup; salju sungguhan tidak menyolok. */
.ntl-butir{ position:fixed; inset:0; z-index:2; pointer-events:none; overflow:hidden; }
.ntl-butir i{
  position:absolute; top:-6vh; display:block; border-radius:50%;
  animation:ntl-turun linear infinite;
}
.ntl-butir i{ background:rgba(255,255,255,.92); box-shadow:0 0 6px rgba(255,255,255,.6); }
@keyframes ntl-turun{
  0%  { transform:translate3d(0,-8vh,0);     opacity:0; }
  12% { opacity:1; } 88%{ opacity:1; }
  100%{ transform:translate3d(2.4vw,110vh,0); opacity:0; }
}
@media (prefers-reduced-motion: reduce){ .ntl-butir{ display:none; } }

/* ------------------------------------------------------------- isi halaman --
   Hiasan bawaan login biasa dimatikan (dirancang untuk latar terang polos),
   gambar 3D-nya juga - pemandangan Natal sudah mengisi tempat itu. Kartunya
   sendiri TIDAK diubah ukurannya. */
.ntl .mn3-hias, .ntl .mn3-butir{ display:none !important; }
.ntl .mn3-art{ display:none !important; }
.ntl .mn3-wrap{ position:relative; z-index:3; }
/* .mn3-art disembunyikan, jadi panel jadi anak grid PERTAMA dan jatuh ke
   kolom kiri. Dipatok ke kolom 2 supaya tetap di kanan seperti biasa. */
.ntl .mn3-panel{ grid-column:2 / 3 !important; }

/* Kartu bawaan itu kaca setengah tembus - bagus di latar terang polos, tapi
   di atas pemandangan dia jadi kotor. Dibuat putih pekat. */
.ntl .mn3-kartu{
  background:linear-gradient(160deg, #ffffff 0%, #f7fafe 100%) !important;
  -webkit-backdrop-filter:none !important; backdrop-filter:none !important;
  border-color:#ffffff !important;
  box-shadow:0 30px 64px -26px rgba(0,0,0,.72), 0 12px 26px -14px rgba(0,0,0,.45) !important;
}

/* Logo NDS tetap DI LUAR kotak seperti login biasa (permintaan pemakai).
   Tulisan navy-nya hilang di langit malam, jadi dipakai salinan bertulisan
   putih: assets/nds/natal/logo-putih.png (semua tulisan putih, lambang N tetap
   warna asli). Logo asli assets/nds/logo.png tidak disentuh. */
.ntl .mn3-logo{ filter:drop-shadow(0 2px 6px rgba(0,0,0,.45)); }

/* Tulisan di luar kartu: terang di atas langit malam. */
.ntl .mn3-modul b{ color:#f2f7ff !important; }
/* Kaki halaman berdiri di atas hamparan salju yang putih - jadi gelap +
   pendar putih. */
.ntl .mn3-kaki span{ color:#15336e !important;
  text-shadow:0 1px 0 rgba(255,255,255,.95), 0 0 12px rgba(255,255,255,.95) !important; }
.ntl .mn3-kaki i{ background:linear-gradient(90deg, rgba(21,51,110,0), rgba(21,51,110,.4)) !important; }
.ntl .mn3-kaki i:last-child{ background:linear-gradient(90deg, rgba(21,51,110,.4), rgba(21,51,110,0)) !important; }


/* ------------------------------------------------------------ lampu kedip --
   Lampu di rangkaian cemara itu bagian dari GAMBAR, jadi tidak bisa
   dianimasikan langsung. Yang dilakukan: titik cahaya CSS ditumpuk PERSIS di
   atas tiap bola lampu yang tergambar, lalu titik itu yang dibuat berkedip.

   Supaya tumpukannya tetap tepat di segala ukuran layar, wadahnya dibuat
   meniru persis "cover" + tempel atas pada gambar 2560x1440 (--ntl-w/--ntl-h).
   Letak tiap titik ditulis sebagai PECAHAN ukuran itu, jadi ikut bergeser
   bersama gambarnya.

   Posisi titiknya hasil pindai gambar (scratchpad natal_baru.py, 27 Nov),
   bukan ditebak dengan mata. GANTI GAMBAR = pindai ulang posisinya. */
:root{
  --ntl-w: max(100vw, 177.78vh);   /* 2560/1440 */
  --ntl-h: max(100vh, 56.25vw);    /* 1440/2560 */
}
.ntl-lampu{
  position:fixed; top:0; left:50%; z-index:1; pointer-events:none;
  width:var(--ntl-w); height:var(--ntl-h);
  transform:translateX(-50%);
}
.ntl-lampu i{
  position:absolute; display:block;
  width:1.5%; aspect-ratio:1 / 1; border-radius:50%;
  background:radial-gradient(circle,
    rgba(255,244,205,.95) 0%, rgba(255,214,120,.6) 34%, rgba(255,196,80,0) 70%);
  animation:ntl-kedip ease-in-out infinite;
  will-change:opacity, transform;
}
@keyframes ntl-kedip{
  0%, 100% { opacity:.08; transform:translate(-50%,-50%) scale(.75); }
  50%      { opacity:.95; transform:translate(-50%,-50%) scale(1.25); }
}
@media (prefers-reduced-motion: reduce){ .ntl-lampu{ display:none; } }

/* ------------------------------------------------------------- layar tegak --
   Latarnya 2,4:1 - sangat lebar. Di layar tegak kalau dipaksa "cover" yang
   kelihatan tinggal seiris kecil di tengah. Jadi di sini gambarnya dijadikan
   PITA di bagian bawah layar (itu bagian yang ada isinya), dan di atasnya
   warna langit polos tempat kartu berdiri. Sambungannya dipudarkan. */
/* Pita hanya untuk layar yang BENTUKNYA tegak/kotak. HP posisi tidur
   (844x390 = 2,16:1) bentuknya mirip gambarnya, jadi tetap latar penuh. */
@media (max-width:991.98px) and (max-aspect-ratio:13/10){
  /* latarnya jadi PITA di bawah, letak lampunya tidak lagi sejajar - dimatikan */
  .ntl-lampu{ display:none; }
  .ntl .mn3-wrap{
    grid-template-columns:1fr !important; justify-items:center;
    /* isinya dinaikkan - kalau dibiarkan di tengah, sepertiga layar atas
       kosong melompong sedangkan kaki halaman jatuh di atas pemandangan */
    align-content:start; padding-top:7vh !important;
  }
  .ntl .mn3-panel{ grid-column:auto !important; }
  /* Di sini kaki halaman berdiri di atas langit polos, bukan di atas salju -
     jadi tulisannya terang, kebalikan dari aturan layar lebar. */
  .ntl .mn3-kaki span{ color:#dce9fb !important;
    text-shadow:0 1px 10px rgba(0,0,0,.6), 0 0 14px rgba(0,0,0,.45) !important; }
  .ntl .mn3-kaki i{ background:linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,.45)) !important; }
  .ntl .mn3-kaki i:last-child{ background:linear-gradient(90deg, rgba(255,255,255,.45), rgba(255,255,255,0)) !important; }
  /* Pita = bagian pemandangan saja (1067 dari 1440 baris), salju tambahan
     di bawahnya tidak ikut. 22% = papan, buku & manusia salju masuk bingkai. */
  .ntl-latar{
    top:auto; height:48vh;
    background-size:auto 134.96%; background-position:22% top;
    -webkit-mask-image:linear-gradient(180deg, rgba(0,0,0,0) 0%, #000 26%);
            mask-image:linear-gradient(180deg, rgba(0,0,0,0) 0%, #000 26%);
  }
  .ntl-latar::after{ display:none; }
  .ntl{ background:linear-gradient(180deg, #071630 0%, #0d2851 58%, #13315b 100%) !important; }
}
@media (max-width:575.98px) and (max-aspect-ratio:13/10){
  .ntl-latar{ height:40vh; }
  .ntl .mn3-wrap{ padding-top:4vh !important; }
}

/* ------------------------------------------------------------ layar pendek --
   Tinggi <= 520px: HP posisi tidur, atau jendela peramban yang dipendekkan.
   Tanpa ini tombol Login jatuh di bawah layar dan harus digulir dulu. */
@media (max-height:520px) and (min-width:576px){
  .ntl .mn3-wrap{ padding:12px 3vw !important; }
  .ntl .mn3-logo{ max-width:190px !important; margin-bottom:6px !important; }
  .ntl .mn3-modul{ margin-bottom:10px !important; }
  .ntl .mn3-modul b{ font-size:12px !important; }
  .ntl .mn3-modul i{ height:2px !important; }
  .ntl .mn3-kartu{ padding:14px 18px 12px !important; border-radius:16px !important; }
  .ntl .mn3-isian{ margin-bottom:10px !important; }
  .ntl .mn3-isian input{ height:40px !important; font-size:14px !important; padding:0 44px !important; }
  .ntl .mn3-isian > i{ font-size:15px !important; }
  .ntl .mn3-ingat{ margin-bottom:10px !important; font-size:12px !important; }
  .ntl .mn3-tombol{ height:42px !important; font-size:15px !important; }
  .ntl .mn3-kaki{ margin-top:10px !important; }
  .ntl .mn3-kaki span{ font-size:11px !important; }
}
</style>

<!-- ------------------------------ latar Natal ------------------------------ -->
<div class="ntl-latar" aria-hidden="true"></div>

<!-- Titik cahaya yang ditumpuk di atas lampu yang tergambar. -->
<div class="ntl-lampu" aria-hidden="true">
  <i style="left:22.49%; top:1.36%; animation-duration:2.4s; animation-delay:0.45s"></i>
  <i style="left:4.96%; top:2.26%; animation-duration:3.0s; animation-delay:0.22s"></i>
  <i style="left:17.66%; top:2.26%; animation-duration:2.8s; animation-delay:1.10s"></i>
  <i style="left:35.32%; top:2.48%; animation-duration:1.9s; animation-delay:1.52s"></i>
  <i style="left:12.58%; top:2.71%; animation-duration:1.9s; animation-delay:1.30s"></i>
  <i style="left:26.81%; top:4.07%; animation-duration:1.9s; animation-delay:0.27s"></i>
  <i style="left:18.55%; top:4.52%; animation-duration:2.6s; animation-delay:2.48s"></i>
  <i style="left:21.35%; top:4.97%; animation-duration:2.0s; animation-delay:0.67s"></i>
  <i style="left:15.88%; top:5.19%; animation-duration:2.9s; animation-delay:2.84s"></i>
  <i style="left:33.67%; top:5.19%; animation-duration:2.8s; animation-delay:1.19s"></i>
  <i style="left:29.48%; top:5.88%; animation-duration:3.6s; animation-delay:0.14s"></i>
  <i style="left:31.51%; top:6.10%; animation-duration:3.3s; animation-delay:0.87s"></i>
  <i style="left:8.13%; top:7.91%; animation-duration:2.1s; animation-delay:0.35s"></i>
  <i style="left:4.57%; top:8.14%; animation-duration:2.4s; animation-delay:2.45s"></i>
  <i style="left:6.61%; top:8.36%; animation-duration:2.1s; animation-delay:1.74s"></i>
  <i style="left:19.19%; top:8.59%; animation-duration:3.0s; animation-delay:1.12s"></i>
  <i style="left:25.67%; top:9.26%; animation-duration:2.8s; animation-delay:0.19s"></i>
  <i style="left:17.15%; top:9.48%; animation-duration:1.9s; animation-delay:0.62s"></i>
  <i style="left:3.94%; top:11.29%; animation-duration:3.0s; animation-delay:1.28s"></i>
  <i style="left:14.74%; top:11.52%; animation-duration:2.4s; animation-delay:1.76s"></i>
  <i style="left:1.65%; top:13.10%; animation-duration:2.6s; animation-delay:0.90s"></i>
</div>

<div class="ntl-butir" aria-hidden="true">
  <i style="left:3%; width:4px; height:4px; animation-duration:15s; animation-delay:0s"></i>
  <i style="left:9%; width:3px; height:3px; animation-duration:20s; animation-delay:5s"></i>
  <i style="left:16%; width:5px; height:5px; animation-duration:13s; animation-delay:2s"></i>
  <i style="left:23%; width:3px; height:3px; animation-duration:18s; animation-delay:8s"></i>
  <i style="left:30%; width:4px; height:4px; animation-duration:16s; animation-delay:1s"></i>
  <i style="left:37%; width:5px; height:5px; animation-duration:12s; animation-delay:6s"></i>
  <i style="left:44%; width:3px; height:3px; animation-duration:19s; animation-delay:3s"></i>
  <i style="left:51%; width:4px; height:4px; animation-duration:15s; animation-delay:9s"></i>
  <i style="left:58%; width:5px; height:5px; animation-duration:13s; animation-delay:2s"></i>
  <i style="left:65%; width:3px; height:3px; animation-duration:20s; animation-delay:7s"></i>
  <i style="left:72%; width:4px; height:4px; animation-duration:16s; animation-delay:4s"></i>
  <i style="left:79%; width:3px; height:3px; animation-duration:18s; animation-delay:1s"></i>
  <i style="left:86%; width:5px; height:5px; animation-duration:14s; animation-delay:8s"></i>
  <i style="left:93%; width:4px; height:4px; animation-duration:17s; animation-delay:5s"></i>
</div>
