-- ============================================================================
-- DN/NAG/1226/1176: kolom Value USD di cetakan tidak bisa dijumlah (selisih 0,01)
-- ============================================================================
-- Dijalankan MANUAL di database produksi (signalbit_erp).
--
-- MASALAHNYA
-- Debit Note ini punya 7 baris detail. Nilai USD tiap baris dibulatkan
-- sendiri-sendiri, lalu cetakan "memo" (report_debit_note_memo) menggabungkan
-- baris yang Supplier Invoice-nya sama jadi SATU baris dengan menjumlahkan
-- angka yang sudah dibulatkan itu:
--
--     3.610.800 / 18.407 = 196,16
--     2.100.120 / 18.407 = 114,09
--       571.650 / 18.407 =  31,06
--     5.200.000 / 18.407 = 282,50   <- baris terbesar
--       865.800 / 18.407 =  47,04
--       200.000 / 18.407 =  10,87
--     1.150.000 / 18.407 =  62,48
--     ------------------------------
--                 jumlah = 744,20
--
-- Sedangkan Grand Total-nya (tbl_debitnote_h.eqv_curr) dihitung dari total
-- IDR-nya yang dikurskan SEKALI - dan itu yang benar, itu yang ditagih:
--
--     13.698.370 / 18.407 = 744,1935 -> 744,19
--
-- Jadi di kertas tertulis baris 744,20 tapi Grand Total 744,19.
--
-- PENYEBAB & PERBAIKAN KODENYA
-- Dua angka itu dulu dihitung di tempat yang berbeda dengan aturan pembulatan
-- yang berbeda, dan tidak pernah dicocokkan. Sekarang keduanya lewat
-- Model_nag::dn_bulatkan_nilai(): sisa pembulatan ditempelkan ke baris
-- bernilai TERBESAR, sehingga jumlah baris selalu persis sama dengan
-- Grand Total-nya. Itu berlaku untuk DN yang disimpan SESUDAH kodenya naik.
--
-- Berkas ini membereskan DN yang sudah terlanjur tersimpan ITU SAJA:
-- baris terbesarnya (id 18138, 5.200.000) diturunkan sesen.
--
--     744,20 - 0,01 = 744,19  = Grand Total
--
-- Total IDR-nya TIDAK disentuh - yang berubah hanya angka USD satu baris.
--
-- AMAN DIULANG: syarat "amount = 282.50" membuat perintahnya tidak
-- mengerjakan apa-apa kalau sudah pernah dijalankan.
-- ============================================================================

-- ---------------------------------------------------------------------------
-- SEBELUM - jumlah barisnya harus 744,20 dan Grand Total-nya 744,19
-- ---------------------------------------------------------------------------
SELECT h.no_dn,
       h.eqv_curr                      AS grand_total,
       ROUND(SUM(d.amount), 2)         AS jumlah_baris,
       ROUND(SUM(d.amount) - h.eqv_curr, 2) AS selisih
  FROM tbl_debitnote_h h
  INNER JOIN tbl_debitnote_det d ON d.no_dn = h.no_dn
 WHERE h.no_dn = 'DN/NAG/1226/1176'
 GROUP BY h.no_dn, h.eqv_curr;

-- ---------------------------------------------------------------------------
-- PERBAIKANNYA
-- ---------------------------------------------------------------------------
UPDATE tbl_debitnote_det
   SET amount = 282.49
 WHERE no_dn  = 'DN/NAG/1226/1176'
   AND id     = 18138
   AND value  = 5200000.00
   AND amount = 282.50;

-- ---------------------------------------------------------------------------
-- SESUDAH - selisihnya harus 0,00
-- ---------------------------------------------------------------------------
SELECT h.no_dn,
       h.eqv_curr                      AS grand_total,
       ROUND(SUM(d.amount), 2)         AS jumlah_baris,
       ROUND(SUM(d.amount) - h.eqv_curr, 2) AS selisih
  FROM tbl_debitnote_h h
  INNER JOIN tbl_debitnote_det d ON d.no_dn = h.no_dn
 WHERE h.no_dn = 'DN/NAG/1226/1176'
 GROUP BY h.no_dn, h.eqv_curr;

-- ---------------------------------------------------------------------------
-- Rincian barisnya, buat dicocokkan dengan cetakannya
-- ---------------------------------------------------------------------------
SELECT id, value, rate, amount
  FROM tbl_debitnote_det
 WHERE no_dn = 'DN/NAG/1226/1176'
 ORDER BY id;
