<?php
defined('BASEPATH') or exit('No direct script access allowed');
/* ===========================================================================
   LAPIS TAHUN BARU halaman login (edisi Januari) - dimuat views/auth/login.php
   tepat sesudah <body> kalau login_event() = 'tahunbaru' (helpers/tampilan_helper.php).

   SALINAN lapis Tahun Baru ap_dev/login_tahunbaru.php (CSS + matahari, kilau
   emas, salju), hanya alamat gambarnya yang diganti ke assets/nds/tahunbaru/.
   Kalau di ap_dev diubah, tempel juga ke sini. Gambar & letak kilau sama persis.
   =========================================================================== */
$asetThb = base_url('assets/nds/tahunbaru/');
?>
<style>
/* ===========================================================================
   LAPIS TAHUN BARU. Semua berawalan .thb supaya gampang dicabut lagi; tidak
   ada satu pun ukuran milik login biasa yang diubah.
   =========================================================================== */

/* Warna dasar = warna langit gambarnya, untuk bagian yang tidak tertutup gambar. */
.thb{ background:#cfdcef !important; }

/* Ditempel ke ATAS - di layar yang lebih lebar dari 16:9, yang terpotong
   gundukan salju bawah (bagian buatan), papan & matahari tetap utuh. */
.thb-latar{
  position:fixed; inset:0; z-index:0; pointer-events:none;
  background:url("<?= $asetThb ?>tahunbaru.webp?v=<?= @filemtime(FCPATH . 'assets/nds/tahunbaru/tahunbaru.webp') ?>") center top / cover no-repeat;
}

/* Pendar putih tipis di sisi kanan - tempat kartu berdiri - supaya logo &
   tulisan navy di luar kartu tetap terbaca di atas awan jingga. Ditempel di
   .thb-depan (lapis pemandangan paling atas) supaya gunung ikut berpendar sama. */
.thb-depan::after{
  content:""; position:absolute; inset:0;
  background:radial-gradient(ellipse 34% 46% at 73% 40%, rgba(255,255,255,.55), rgba(255,255,255,0) 100%);
}

/* ------------------------------------------------------------ salju turun --
   Langitnya terang: butir putih polos hilang, jadi diberi tepi biru tipis. */
.thb-butir{ position:fixed; inset:0; z-index:2; pointer-events:none; overflow:hidden; }
.thb-butir i{
  position:absolute; top:-6vh; display:block; border-radius:50%;
  background:rgba(255,255,255,.95);
  box-shadow:0 0 0 1px rgba(120,150,200,.18), 0 0 5px rgba(90,120,175,.35);
  animation:thb-turun linear infinite;
}
@keyframes thb-turun{
  0%  { transform:translate3d(0,-8vh,0);     opacity:0; }
  12% { opacity:1; } 88%{ opacity:1; }
  100%{ transform:translate3d(2.4vw,110vh,0); opacity:0; }
}

/* ------------------------------------------------------------- isi halaman --
   Hiasan bawaan login biasa & gambar 3D dimatikan - pemandangan sudah
   mengisi tempat itu. Kartu TIDAK diubah ukurannya. */
.thb .mn3-hias, .thb .mn3-butir{ display:none !important; }
.thb .mn3-art{ display:none !important; }
.thb .mn3-wrap{ position:relative; z-index:3; }
/* .mn3-art disembunyikan -> panel jadi anak grid pertama; dipatok ke kolom 2 */
.thb .mn3-panel{ grid-column:2 / 3 !important; }

/* Kartu kaca bawaan kotor di atas pemandangan - dibuat putih pekat. */
.thb .mn3-kartu{
  background:linear-gradient(160deg, #ffffff 0%, #f7fafe 100%) !important;
  -webkit-backdrop-filter:none !important; backdrop-filter:none !important;
  border-color:#ffffff !important;
  box-shadow:0 30px 64px -26px rgba(20,40,90,.55), 0 12px 26px -14px rgba(20,40,90,.35) !important;
}

/* Logo asli (tulisan navy) - langitnya terang. multiply dimatikan supaya
   warna logo tidak ikut tercampur jingga langit. */
.thb .mn3-logo{ mix-blend-mode:normal !important;
  filter:drop-shadow(0 0 10px rgba(255,255,255,.85)) drop-shadow(0 0 2px rgba(255,255,255,.9)); }
.thb .mn3-modul b{ color:#15336e !important;
  text-shadow:0 1px 0 rgba(255,255,255,.9), 0 0 10px rgba(255,255,255,.95) !important; }
.thb .mn3-kaki span{ color:#15336e !important;
  text-shadow:0 1px 0 rgba(255,255,255,.95), 0 0 12px rgba(255,255,255,.95) !important; }
.thb .mn3-kaki i{ background:linear-gradient(90deg, rgba(21,51,110,0), rgba(21,51,110,.4)) !important; }
.thb .mn3-kaki i:last-child{ background:linear-gradient(90deg, rgba(21,51,110,.4), rgba(21,51,110,0)) !important; }


/* --------------------------------------------- matahari & kilau emas --
   Wadah meniru persis "cover" + tempel atas pada gambar 2560x1440, jadi
   titik yang ditulis dlm PECAHAN gambar tetap jatuh di tempat yang sama di
   ukuran layar mana pun (cara yang sama dgn lampu kedip edisi Natal).
   GANTI GAMBAR = ukur ulang letaknya. */
:root{
  --thb-w: max(100vw, 177.78vh);   /* 2560/1440 */
  --thb-h: max(100vh, 56.25vw);    /* 1440/2560 */
}
.thb-titik{
  position:fixed; top:0; left:50%; z-index:2; pointer-events:none;
  width:var(--thb-w); height:var(--thb-h);
  transform:translateX(-50%);
}
/* sinar matahari terbit bernapas pelan */
.thb-surya{
  position:absolute; left:46.5%; top:34.6%;
  width:15%; aspect-ratio:1 / 1; border-radius:50%;
  transform:translate(-50%,-50%);
  background:radial-gradient(circle, rgba(255,247,215,.85) 0%, rgba(255,222,150,.42) 28%, rgba(255,205,120,0) 68%);
  animation:thb-napas 7s ease-in-out infinite;
}
@keyframes thb-napas{
  0%, 100% { opacity:.55; transform:translate(-50%,-50%) scale(.92); }
  50%      { opacity:1;   transform:translate(-50%,-50%) scale(1.08); }
}
/* bintang kilau empat sudut di ujung panah, koin, grafik & papan */
.thb-kilau{
  position:absolute; width:1.3%; aspect-ratio:1 / 1;
  background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath d='M10 0 C11 7 13 9 20 10 C13 11 11 13 10 20 C9 13 7 11 0 10 C7 9 9 7 10 0Z' fill='%23fff6d5'/%3E%3C/svg%3E") center / contain no-repeat;
  filter:drop-shadow(0 0 4px rgba(255,214,110,.95));
  animation:thb-kerlip ease-in-out infinite;
}
@keyframes thb-kerlip{
  0%, 100% { opacity:0;  transform:translate(-50%,-50%) scale(.3) rotate(0deg); }
  50%      { opacity:1;  transform:translate(-50%,-50%) scale(1)  rotate(45deg); }
}
/* ------------------------------------------------------------ kembang api --
   Digambar di <canvas> oleh skrip di bawah. Di atas kanvas ada .thb-depan =
   gambar latar yang sama tapi langitnya transparan (gunung, hutan, pinus, papan),
   jadi roket muncul dari balik gunung & serpihan jatuh di belakangnya.
   Ukuran & letak .thb-depan HARUS sama persis dgn .thb-latar. */
.thb-api{ position:fixed; top:0; left:0; width:100%; height:100%; z-index:1; pointer-events:none; }
.thb-depan{
  position:fixed; inset:0; z-index:1; pointer-events:none;
  background:url("<?= $asetThb ?>tahunbaru-depan.webp?v=<?= @filemtime(FCPATH . 'assets/nds/tahunbaru/tahunbaru-depan.webp') ?>") center top / cover no-repeat;
}
@media (prefers-reduced-motion: reduce){ .thb-butir, .thb-titik, .thb-api{ display:none; } }

/* ------------------------------------------------------------- layar tegak --
   Gambarnya sangat lebar; di layar tegak dijadikan PITA di bawah (papan +
   koin + grafik), di atasnya warna langit polos tempat kartu berdiri. */
@media (max-width:991.98px) and (max-aspect-ratio:13/10){
  .thb-titik, .thb-api, .thb-depan{ display:none; }
  .thb .mn3-wrap{
    grid-template-columns:1fr !important; justify-items:center;
    align-content:start; padding-top:7vh !important;
  }
  .thb .mn3-panel{ grid-column:auto !important; }
  /* pita = bagian pemandangan saja (1067 dari 1440 baris) */
  .thb-latar{
    top:auto; height:48vh;
    background-size:auto 134.96%; background-position:4% top;
    -webkit-mask-image:linear-gradient(180deg, rgba(0,0,0,0) 0%, #000 26%);
            mask-image:linear-gradient(180deg, rgba(0,0,0,0) 0%, #000 26%);
  }
  .thb{ background:linear-gradient(180deg, #b9cbe6 0%, #dde3ef 55%, #f2e1d4 100%) !important; }
}
@media (max-width:575.98px) and (max-aspect-ratio:13/10){
  .thb-latar{ height:40vh; }
  .thb .mn3-wrap{ padding-top:4vh !important; }
}

/* ------------------------------------------------------------ layar pendek --
   Tinggi <= 520px: tanpa ini tombol Login jatuh di bawah layar. */
@media (max-height:520px) and (min-width:576px){
  .thb .mn3-wrap{ padding:12px 3vw !important; }
  .thb .mn3-logo{ max-width:190px !important; margin-bottom:6px !important; }
  .thb .mn3-modul{ margin-bottom:10px !important; }
  .thb .mn3-modul b{ font-size:12px !important; }
  .thb .mn3-modul i{ height:2px !important; }
  .thb .mn3-kartu{ padding:14px 18px 12px !important; border-radius:16px !important; }
  .thb .mn3-isian{ margin-bottom:10px !important; }
  .thb .mn3-isian input{ height:40px !important; font-size:14px !important; padding:0 44px !important; }
  .thb .mn3-isian > i{ font-size:15px !important; }
  .thb .mn3-ingat{ margin-bottom:10px !important; font-size:12px !important; }
  .thb .mn3-tombol{ height:42px !important; font-size:15px !important; }
  .thb .mn3-kaki{ margin-top:10px !important; }
  .thb .mn3-kaki span{ font-size:11px !important; }
}
</style>

<!-- --------------------------- latar Tahun Baru --------------------------- -->
<div class="thb-latar" aria-hidden="true"></div>

<!-- sinar matahari + kilau emas, ditumpuk di atas gambar -->
<div class="thb-titik" aria-hidden="true">
  <span class="thb-surya"></span>
  <i class="thb-kilau" style="left:45.2%; top:39.6%; animation-duration:3.2s; animation-delay:0s"></i>
  <i class="thb-kilau" style="left:30.7%; top:56.4%; animation-duration:3.8s; animation-delay:1.3s"></i>
  <i class="thb-kilau" style="left:43.0%; top:47.9%; animation-duration:4.4s; animation-delay:2.4s"></i>
  <i class="thb-kilau" style="left:38.5%; top:20.8%; animation-duration:4.0s; animation-delay:.7s"></i>
  <i class="thb-kilau" style="left:23.4%; top:54.4%; animation-duration:3.6s; animation-delay:3.1s"></i>
</div>

<!-- kembang api: roket naik dari balik pegunungan lalu meletus di langit -->
<canvas class="thb-api" aria-hidden="true"></canvas>
<!-- gunung, hutan & pinus (langitnya transparan) DI ATAS kanvas: roket muncul dari baliknya -->
<div class="thb-depan" aria-hidden="true"></div>
<script>
/* Kembang api login Januari. Letak ditulis dlm PECAHAN gambar latar (2560x1440,
   "cover" + tempel atas), sama dgn .thb-titik, jadi cocok di ukuran layar mana pun.
   Supaya terasa nyata & menyatu dgn gambar:
   - roket berangkat dari BALIK gunung (.thb-depan menutupinya) & menebar percikan;
   - serpihan putih-panas -> warna -> bara, diperlambat udara & ditarik gravitasi,
     yang jatuh ke bawah punggung gunung hilang di belakangnya;
   - ada yang jauh (kecil, redup, rendah) & dekat; asap tipis tertinggal & terbawa angin;
   - jenis: bunga (warna, kadang berinti warna lain), dedalu (emas menjuntai),
     kerlip (emas berkelip di ujung), cincin (dilihat miring). */
(function () {
  var kanvas = document.querySelector('.thb-api');
  if (!kanvas || !kanvas.getContext) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var ctx = kanvas.getContext('2d');
  // warna garam logam kembang api sungguhan (merah, emas, biru, ungu, hijau, jingga, perak)
  var WARNA = ['255,64,96', '255,196,64', '72,148,255', '176,108,255', '64,222,140', '255,138,48', '235,240,255'];
  var EMAS = '255,190,80', BARA = '255,128,44', PUTIH = '255,250,236';
  var JENIS = ['bunga', 'bunga', 'bunga', 'bunga', 'dedalu', 'dedalu', 'kerlip', 'cincin'];
  var lebar = 0, tinggi = 0, sat = 1, gb = { x: 0, w: 1, h: 1 };
  var roket = [], bara = [], asap = [], kilat = [], cahayaSimpan = {};
  var jeda = .6, lalu = 0, jalan = false;

  function acak(a, b) { return a + Math.random() * (b - a); }
  function pilih(d) { return d[Math.floor(Math.random() * d.length)]; }
  function px(f) { return gb.x + f * gb.w; }
  function py(f) { return f * gb.h; }

  // bola cahaya (inti putih -> warna -> pudar), dilukis sekali per warna lalu dipakai ulang
  function cahaya(rgb) {
    if (cahayaSimpan[rgb]) return cahayaSimpan[rgb];
    var c = document.createElement('canvas'); c.width = c.height = 64;
    var g = c.getContext('2d'), r = g.createRadialGradient(32, 32, 0, 32, 32, 32);
    r.addColorStop(0, 'rgba(255,255,255,1)');
    r.addColorStop(.1, 'rgba(255,255,255,.9)');
    r.addColorStop(.22, 'rgba(' + rgb + ',1)');
    r.addColorStop(.4, 'rgba(' + rgb + ',.35)');
    r.addColorStop(1, 'rgba(' + rgb + ',0)');
    g.fillStyle = r; g.fillRect(0, 0, 64, 64);
    return (cahayaSimpan[rgb] = c);
  }
  // gumpalan asap abu kebiruan, sangat lembut
  var kabut = (function () {
    var c = document.createElement('canvas'); c.width = c.height = 64;
    var g = c.getContext('2d'), r = g.createRadialGradient(32, 32, 0, 32, 32, 32);
    r.addColorStop(0, 'rgba(206,204,216,1)');
    r.addColorStop(.6, 'rgba(206,204,216,.45)');
    r.addColorStop(1, 'rgba(206,204,216,0)');
    g.fillStyle = r; g.fillRect(0, 0, 64, 64);
    return c;
  })();

  function titik(rgb, x, y, d, alfa) {
    ctx.globalAlpha = alfa;
    ctx.drawImage(cahaya(rgb), x - d / 2, y - d / 2, d, d);
  }

  function ukur() {
    var r = Math.min(window.devicePixelRatio || 1, 1.5);
    lebar = window.innerWidth; tinggi = window.innerHeight;
    kanvas.width = Math.round(lebar * r); kanvas.height = Math.round(tinggi * r);
    ctx.setTransform(r, 0, 0, r, 0, 0);
    gb.w = Math.max(lebar, tinggi * 16 / 9);
    gb.h = Math.max(tinggi, lebar * 9 / 16);
    gb.x = (lebar - gb.w) / 2;
    sat = gb.h / 1080;   // ukuran titik ikut besar layar
  }

  // k = kedekatan (.55 jauh .. 1 dekat): jauh = lebih kecil, redup & meletus lebih rendah
  function luncur(tunda) {
    var x0 = acak(.48, .97), k = acak(.55, 1);
    var logo = x0 > .58 && x0 < .86;   // di atas logo meletus tinggi supaya logo tetap bersih
    var y1 = logo ? acak(.05, .12) : (k < .75 ? acak(.16, .27) : acak(.07, .2));
    roket.push({ sx: px(x0), sy: py(acak(.47, .52)), tx: px(x0 + acak(-.02, .02)), ty: py(y1),
                 x: px(x0), y: py(.5), t: -tunda, lama: acak(1.2, 1.7), k: k, jedaAsap: 0 });
  }

  function serpih(jenis, x, y, vx, vy, k, rgb) {
    var b = { jenis: jenis, x: x, y: y, vx: vx, vy: vy, k: k, rgb: rgb, umur: 0, jejak: [],
              hidup: acak(1.4, 2.1), hambat: .32, berat: .1, ekor: 9, ukuran: acak(18, 24) };
    if (jenis === 'dedalu') { b.rgb = EMAS; b.hidup = acak(2.8, 3.6); b.hambat = .25; b.berat = .05; b.ekor = 24; b.ukuran = acak(14, 18); }
    if (jenis === 'kerlip') { b.rgb = EMAS; b.hidup = acak(1.6, 2.3); }
    bara.push(b);
  }

  function ledak(x, y, k) {
    var jenis = pilih(JENIS), kuat = gb.h * .22 * k, w1 = pilih(WARNA), w2 = pilih(WARNA);
    var n = Math.round((jenis === 'bunga' ? acak(110, 150) : acak(70, 100)) * (.6 + .4 * k));
    var miring = acak(.55, .9), putar = acak(-.5, .5);   // cincin: sedikit miring, tidak terlalu lonjong
    for (var i = 0; i < n; i++) {
      var s = Math.random() * Math.PI * 2, vx, vy;
      if (jenis === 'cincin') {
        s = Math.PI * 2 * i / n;
        var cx = Math.cos(s) * kuat * .6 * acak(.96, 1.04), cy = Math.sin(s) * kuat * .6 * miring;
        vx = cx * Math.cos(putar) - cy * Math.sin(putar);
        vy = cx * Math.sin(putar) + cy * Math.cos(putar);
      } else {
        // arah acak di permukaan bola lalu dilihat dari depan: tepinya lebih rapat, spt aslinya
        var z = acak(-1, 1), v = kuat * Math.sqrt(1 - z * z) * acak(.9, 1.05);
        vx = Math.cos(s) * v; vy = Math.sin(s) * v;
      }
      serpih(jenis, x, y, vx, vy, k, w1);
    }
    if (jenis === 'bunga' && Math.random() < .5) {
      for (var j = 0; j < n / 3; j++) {
        var s2 = Math.random() * Math.PI * 2, v2 = kuat * .45 * acak(.8, 1);
        serpih('bunga', x, y, Math.cos(s2) * v2, Math.sin(s2) * v2, k, w2);
      }
    }
    kilat.push({ x: x, y: y, umur: 0, k: k, r: gb.h * .17 * k,
                 warna: (jenis === 'dedalu' || jenis === 'kerlip') ? EMAS : w1 });
    for (var a = 0; a < 7; a++) {
      asap.push({ x: x + acak(-.4, .4) * kuat, y: y + acak(-.3, .45) * kuat, r: gb.h * .03 * k,
                  rAkhir: gb.h * acak(.07, .11) * k, umur: 0, hidup: acak(5, 7), alfa: acak(.08, .13) * (.6 + .4 * k) });
    }
  }

  function bingkai(kini) {
    if (!jalan) return;
    var dt = Math.min(.05, Math.max(0, (kini - lalu) / 1000)); lalu = kini;
    ctx.clearRect(0, 0, lebar, tinggi);
    ctx.lineCap = 'round'; ctx.lineJoin = 'round';

    jeda -= dt;
    if (jeda <= 0 && bara.length < 1400) {
      luncur(0);
      if (Math.random() < .3) { luncur(acak(.15, .4)); if (Math.random() < .4) luncur(acak(.45, .8)); }
      jeda = acak(.9, 2);
    }

    // asap: membesar pelan, terbawa angin ke kanan, lalu hilang
    var i, u;
    for (i = asap.length - 1; i >= 0; i--) {
      var m = asap[i]; m.umur += dt;
      if (m.umur >= m.hidup) { asap.splice(i, 1); continue; }
      u = m.umur / m.hidup;
      m.x += gb.w * .01 * dt; m.y -= gb.h * .004 * dt;
      var rr = m.r + (m.rAkhir - m.r) * Math.sqrt(u);
      ctx.globalAlpha = m.alfa * (u < .1 ? u / .1 : 1 - (u - .1) / .9);
      ctx.drawImage(kabut, m.x - rr, m.y - rr, rr * 2, rr * 2);
    }

    // langit sekitar ledakan ikut terang sebentar + kilatan putih di titik ledak
    for (i = kilat.length - 1; i >= 0; i--) {
      var c = kilat[i]; c.umur += dt;
      if (c.umur > .9) { kilat.splice(i, 1); continue; }
      var g = ctx.createRadialGradient(c.x, c.y, 0, c.x, c.y, c.r);
      g.addColorStop(0, 'rgba(' + c.warna + ',1)'); g.addColorStop(1, 'rgba(' + c.warna + ',0)');
      ctx.globalAlpha = .28 * c.k * (1 - c.umur / .9); ctx.fillStyle = g;
      ctx.beginPath(); ctx.arc(c.x, c.y, c.r, 0, Math.PI * 2); ctx.fill();
      if (c.umur < .15) titik(PUTIH, c.x, c.y, gb.h * .08 * c.k, 1 - c.umur / .15);
    }

    // roket: melambat menjelang puncak, bergoyang sedikit, menebar percikan & asap tipis
    for (i = roket.length - 1; i >= 0; i--) {
      var r = roket[i]; r.t += dt;
      if (r.t < 0) continue;
      var f = Math.min(1, r.t / r.lama), e = 1 - Math.pow(1 - f, 2.2);
      r.x = r.sx + (r.tx - r.sx) * e + Math.sin(r.t * 21) * .8;
      r.y = r.sy + (r.ty - r.sy) * e;
      for (var p = 0; p < 2; p++) {
        bara.push({ jenis: 'percik', x: r.x, y: r.y, vx: acak(-20, 20) * sat, vy: acak(5, 40) * sat, k: r.k,
                    rgb: EMAS, umur: 0, jejak: [], hidup: acak(.25, .6), hambat: .2, berat: .05, ekor: 4, ukuran: acak(8, 11) });
      }
      r.jedaAsap -= dt;
      if (r.jedaAsap <= 0) {
        r.jedaAsap = .05;
        asap.push({ x: r.x, y: r.y, r: gb.h * .004, rAkhir: gb.h * .014 * r.k, umur: 0, hidup: acak(1.6, 2.4), alfa: .1 * r.k });
      }
      titik(EMAS, r.x, r.y, 36 * sat * r.k, .55);
      titik(PUTIH, r.x, r.y, 14 * sat * r.k, 1);
      if (f >= 1) { ledak(r.x, r.y, r.k); roket.splice(i, 1); }
    }

    // serpihan: putih-panas -> warna -> bara; ekornya garis tipis dari posisi sebelumnya
    for (i = bara.length - 1; i >= 0; i--) {
      var b = bara[i]; b.umur += dt;
      if (b.umur >= b.hidup) { bara.splice(i, 1); continue; }
      var h = Math.pow(b.hambat, dt);
      b.vx *= h; b.vy = b.vy * h + b.berat * gb.h * dt;
      b.x += b.vx * dt; b.y += b.vy * dt;
      b.jejak.push(b.x, b.y);
      if (b.jejak.length > b.ekor * 2) b.jejak.splice(0, 2);
      u = b.umur / b.hidup;
      var alfa = (u < .7 ? 1 : 1 - (u - .7) / .3) * (.6 + .4 * b.k) * acak(.8, 1);
      var warna = u < .08 ? PUTIH : (u > .72 && b.jenis === 'bunga' ? BARA : b.rgb);
      var d = b.ukuran * sat * (.5 + .5 * b.k) * (1 - u * .5);
      if (b.jenis === 'kerlip' && u > .5) {
        if (Math.random() < .3) { titik(PUTIH, b.x, b.y, d * 2.2, alfa); continue; }
        alfa *= .25;
      }
      // ekor meruncing: seluruh jejak tipis & samar, separuh depannya lebih tebal & terang
      var j = b.jejak;
      if (j.length >= 4) {
        ctx.strokeStyle = 'rgb(' + b.rgb + ')';
        var tengah = Math.floor(j.length / 4) * 2, q;
        ctx.lineWidth = Math.max(.5, d * .08);
        ctx.globalAlpha = alfa * .35;
        ctx.beginPath(); ctx.moveTo(j[0], j[1]);
        for (q = 2; q <= tengah; q += 2) ctx.lineTo(j[q], j[q + 1]);
        ctx.stroke();
        ctx.lineWidth = Math.max(.7, d * .14);
        ctx.globalAlpha = alfa * .75;
        ctx.beginPath(); ctx.moveTo(j[tengah], j[tengah + 1]);
        for (q = tengah + 2; q < j.length; q += 2) ctx.lineTo(j[q], j[q + 1]);
        ctx.stroke();
      }
      titik(warna, b.x, b.y, d, alfa);
    }
    ctx.globalAlpha = 1;
    requestAnimationFrame(bingkai);
  }

  // berhenti saat kanvas disembunyikan (layar tegak) atau tab tidak dilihat
  function atur() {
    var tampak = !document.hidden && window.getComputedStyle(kanvas).display !== 'none';
    if (tampak && !jalan) { jalan = true; lalu = performance.now(); requestAnimationFrame(bingkai); }
    if (!tampak) jalan = false;
  }
  window.addEventListener('resize', function () { ukur(); atur(); });
  document.addEventListener('visibilitychange', atur);
  ukur(); atur();
})();
</script>

<div class="thb-butir" aria-hidden="true">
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

