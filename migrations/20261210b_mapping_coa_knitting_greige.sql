-- =============================================================================
-- Mapping COA knitting: pisahkan kain GREIGE dari kain MATANG
-- =============================================================================
--
-- LATAR BELAKANG
-- Kunci pemilihan COA di mastercoa_v2 selama ini cuma empat: shipp_tipe
-- (Local/Export), so_tipe (FOB/CMT), cus_ctg (Third/Related Party) dan grade
-- (A/B). Keempatnya tidak bisa membedakan penjualan kain GREIGE dari kain
-- MATANG, padahal COA-nya beda sendiri. Akibatnya SEMUA invoice knitting
-- jatuh ke COA kain matang - termasuk invoice ber-SJ GG/OUT yang jelas-jelas
-- penjualan greige.
--
-- PERBAIKANNYA
-- Tambah satu kunci lagi: kain_tipe, isinya 'Greige' atau 'Matang'. Di sisi
-- aplikasi, Model_nag::_sql_kain_tipe() menentukan jenis kain invoice dari
-- nomor surat jalannya - SJ GG/OUT berarti Greige, selain itu Matang - lalu
-- ikut dipakai sebagai syarat join ke mastercoa_v2.
--
-- Baris mapping yang kain_tipe-nya KOSONG berlaku untuk semua jenis kain.
-- Itu sebabnya NAG, PPN keluaran, DP dan uang muka tidak ikut terpengaruh:
-- kolom kain_tipe-nya sengaja dibiarkan kosong.
--
-- URUTAN PEMASANGAN - PENTING
-- Berkas SQL ini harus dijalankan LEBIH DULU, baru kode AR-nya di-deploy.
-- Kalau kodenya duluan, kolom kain_tipe belum ada dan approve invoice akan
-- gagal dengan "Unknown column 'b.kain_tipe'".
-- Sebaliknya kalau SQL ini jalan duluan tanpa kode baru, tidak ada yang rusak:
-- kolomnya cuma menganggur.
--
-- Jalankan di: signalbit_erp
-- Dibuat     : 2026-12-10
-- =============================================================================


-- -----------------------------------------------------------------------------
-- LANGKAH 1 - kolom kunci baru
-- -----------------------------------------------------------------------------
-- Aman diulang (MariaDB 10.11).
ALTER TABLE mastercoa_v2
    ADD COLUMN IF NOT EXISTS kain_tipe VARCHAR(20) NULL DEFAULT NULL AFTER grade;


-- -----------------------------------------------------------------------------
-- LANGKAH 2 - isi mapping knitting lengkap (64 baris)
-- -----------------------------------------------------------------------------
-- Delapan kombinasi shipp x so x customer, masing-masing dua grade dan dua
-- jenis kain. Dipakai tabel sementara supaya matriksnya kebaca sebagai tabel,
-- bukan 64 UPDATE terpisah yang gampang salah ketik.
--
-- Yang berubah dari keadaan sekarang:
--   - 16 baris NAK_credit kain matang  -> cuma ditambah kain_tipe = 'Matang'
--   -  8 baris NAK_pot    kain matang  -> cuma ditambah kain_tipe = 'Matang'
--   - 16 baris NAK_credit kain greige  -> BARU dipetakan (sebelumnya kosong)
--   - 24 baris NAK_pot    sisanya      -> BARU dipetakan (sebelumnya kosong)
--
-- Catatan soal NAK_pot: sebelum ini mapping potongan knitting cuma ada untuk
-- CMT. Invoice knitting FOB yang ada discount-nya TIDAK akan membentuk baris
-- potongan sama sekali (join-nya INNER JOIN), jadi jurnalnya tidak balance
-- sebesar discount itu. Sampai hari ini belum pernah kejadian - tidak ada satu
-- pun invoice NAK yang discount-nya di atas nol - tapi lubangnya ditutup
-- sekalian di sini.

DROP TEMPORARY TABLE IF EXISTS tmp_map_knitting;
CREATE TEMPORARY TABLE tmp_map_knitting (
    no_coa      VARCHAR(20) PRIMARY KEY,
    shipp_tipe  VARCHAR(20),
    so_tipe     VARCHAR(20),
    cus_ctg     VARCHAR(30),
    grade       VARCHAR(5),
    kain_tipe   VARCHAR(20),
    inv_type    VARCHAR(30)
);

INSERT INTO tmp_map_knitting
    (no_coa, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe, inv_type)
VALUES
-- ========================= PENJUALAN (NAK_credit) ===========================
-- --- FOB: penjualan kain -----------------------------------------------------
    ('4.05.01','Export','FOB','Third Party'  ,'A','Matang','NAK_credit'),
    ('4.05.02','Export','FOB','Third Party'  ,'B','Matang','NAK_credit'),
    ('4.03.01','Export','FOB','Third Party'  ,'A','Greige','NAK_credit'),
    ('4.03.02','Export','FOB','Third Party'  ,'B','Greige','NAK_credit'),
    ('4.06.01','Local' ,'FOB','Third Party'  ,'A','Matang','NAK_credit'),
    ('4.06.02','Local' ,'FOB','Third Party'  ,'B','Matang','NAK_credit'),
    ('4.04.01','Local' ,'FOB','Third Party'  ,'A','Greige','NAK_credit'),
    ('4.04.02','Local' ,'FOB','Third Party'  ,'B','Greige','NAK_credit'),
    ('4.15.01','Export','FOB','Related Party','A','Matang','NAK_credit'),
    ('4.15.02','Export','FOB','Related Party','B','Matang','NAK_credit'),
    ('4.13.01','Export','FOB','Related Party','A','Greige','NAK_credit'),
    ('4.13.02','Export','FOB','Related Party','B','Greige','NAK_credit'),
    ('4.16.01','Local' ,'FOB','Related Party','A','Matang','NAK_credit'),
    ('4.16.02','Local' ,'FOB','Related Party','B','Matang','NAK_credit'),
    ('4.14.01','Local' ,'FOB','Related Party','A','Greige','NAK_credit'),
    ('4.14.02','Local' ,'FOB','Related Party','B','Greige','NAK_credit'),
-- --- CMT: penjualan jasa rajut ----------------------------------------------
    ('4.25.01','Export','CMT','Third Party'  ,'A','Matang','NAK_credit'),
    ('4.25.02','Export','CMT','Third Party'  ,'B','Matang','NAK_credit'),
    ('4.23.01','Export','CMT','Third Party'  ,'A','Greige','NAK_credit'),
    ('4.23.02','Export','CMT','Third Party'  ,'B','Greige','NAK_credit'),
    ('4.26.01','Local' ,'CMT','Third Party'  ,'A','Matang','NAK_credit'),
    ('4.26.02','Local' ,'CMT','Third Party'  ,'B','Matang','NAK_credit'),
    ('4.24.01','Local' ,'CMT','Third Party'  ,'A','Greige','NAK_credit'),
    ('4.24.02','Local' ,'CMT','Third Party'  ,'B','Greige','NAK_credit'),
    ('4.35.01','Export','CMT','Related Party','A','Matang','NAK_credit'),
    ('4.35.02','Export','CMT','Related Party','B','Matang','NAK_credit'),
    ('4.33.01','Export','CMT','Related Party','A','Greige','NAK_credit'),
    ('4.33.02','Export','CMT','Related Party','B','Greige','NAK_credit'),
    ('4.36.01','Local' ,'CMT','Related Party','A','Matang','NAK_credit'),
    ('4.36.02','Local' ,'CMT','Related Party','B','Matang','NAK_credit'),
    ('4.34.01','Local' ,'CMT','Related Party','A','Greige','NAK_credit'),
    ('4.34.02','Local' ,'CMT','Related Party','B','Greige','NAK_credit'),
-- ================== POTONGAN PENJUALAN (NAK_pot) ============================
-- --- FOB ---------------------------------------------------------------------
    ('4.65.01','Export','FOB','Third Party'  ,'A','Matang','NAK_pot'),
    ('4.65.02','Export','FOB','Third Party'  ,'B','Matang','NAK_pot'),
    ('4.63.01','Export','FOB','Third Party'  ,'A','Greige','NAK_pot'),
    ('4.63.02','Export','FOB','Third Party'  ,'B','Greige','NAK_pot'),
    ('4.66.01','Local' ,'FOB','Third Party'  ,'A','Matang','NAK_pot'),
    ('4.66.02','Local' ,'FOB','Third Party'  ,'B','Matang','NAK_pot'),
    ('4.64.01','Local' ,'FOB','Third Party'  ,'A','Greige','NAK_pot'),
    ('4.64.02','Local' ,'FOB','Third Party'  ,'B','Greige','NAK_pot'),
    ('4.75.01','Export','FOB','Related Party','A','Matang','NAK_pot'),
    ('4.75.02','Export','FOB','Related Party','B','Matang','NAK_pot'),
    ('4.73.01','Export','FOB','Related Party','A','Greige','NAK_pot'),
    ('4.73.02','Export','FOB','Related Party','B','Greige','NAK_pot'),
    ('4.76.01','Local' ,'FOB','Related Party','A','Matang','NAK_pot'),
    ('4.76.02','Local' ,'FOB','Related Party','B','Matang','NAK_pot'),
    ('4.74.01','Local' ,'FOB','Related Party','A','Greige','NAK_pot'),
    ('4.74.02','Local' ,'FOB','Related Party','B','Greige','NAK_pot'),
-- --- CMT ---------------------------------------------------------------------
    ('4.85.01','Export','CMT','Third Party'  ,'A','Matang','NAK_pot'),
    ('4.85.02','Export','CMT','Third Party'  ,'B','Matang','NAK_pot'),
    ('4.83.01','Export','CMT','Third Party'  ,'A','Greige','NAK_pot'),
    ('4.83.02','Export','CMT','Third Party'  ,'B','Greige','NAK_pot'),
    ('4.86.01','Local' ,'CMT','Third Party'  ,'A','Matang','NAK_pot'),
    ('4.86.02','Local' ,'CMT','Third Party'  ,'B','Matang','NAK_pot'),
    ('4.84.01','Local' ,'CMT','Third Party'  ,'A','Greige','NAK_pot'),
    ('4.84.02','Local' ,'CMT','Third Party'  ,'B','Greige','NAK_pot'),
    ('4.95.01','Export','CMT','Related Party','A','Matang','NAK_pot'),
    ('4.95.02','Export','CMT','Related Party','B','Matang','NAK_pot'),
    ('4.93.01','Export','CMT','Related Party','A','Greige','NAK_pot'),
    ('4.93.02','Export','CMT','Related Party','B','Greige','NAK_pot'),
    ('4.96.01','Local' ,'CMT','Related Party','A','Matang','NAK_pot'),
    ('4.96.02','Local' ,'CMT','Related Party','B','Matang','NAK_pot'),
    ('4.94.01','Local' ,'CMT','Related Party','A','Greige','NAK_pot'),
    ('4.94.02','Local' ,'CMT','Related Party','B','Greige','NAK_pot');

-- Pengaman: harus 64 baris. Kalau bukan, JANGAN lanjut.
SELECT COUNT(*) AS harus_64 FROM tmp_map_knitting;

-- Pengaman: semua no_coa-nya harus ketemu di mastercoa_v2 - harus 64 juga.
SELECT COUNT(*) AS harus_64_juga
  FROM tmp_map_knitting t
 INNER JOIN mastercoa_v2 m ON m.no_coa = t.no_coa;

UPDATE mastercoa_v2 m
 INNER JOIN tmp_map_knitting t ON t.no_coa = m.no_coa
   SET m.shipp_tipe = t.shipp_tipe,
       m.so_tipe    = t.so_tipe,
       m.cus_ctg    = t.cus_ctg,
       m.grade      = t.grade,
       m.kain_tipe  = t.kain_tipe,
       m.inv_type   = t.inv_type;

DROP TEMPORARY TABLE IF EXISTS tmp_map_knitting;


-- -----------------------------------------------------------------------------
-- LANGKAH 3 - periksa hasilnya
-- -----------------------------------------------------------------------------
-- Harus keluar 64 baris, dan setiap kombinasi
-- (inv_type, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe) hanya sekali.
SELECT inv_type, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe, no_coa, nama_coa
  FROM mastercoa_v2
 WHERE inv_type IN ('NAK_credit','NAK_pot')
 ORDER BY inv_type, so_tipe, shipp_tipe, cus_ctg, kain_tipe, grade;

-- Harus NOL baris. Kalau ada isinya berarti mapping-nya kembar dan jurnalnya
-- akan menggandakan baris - perbaiki dulu sebelum kode barunya dipakai.
SELECT inv_type, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe, COUNT(*) n
  FROM mastercoa_v2
 WHERE inv_type IN ('NAK_credit','NAK_pot')
 GROUP BY inv_type, shipp_tipe, so_tipe, cus_ctg, grade, kain_tipe
HAVING n > 1;

-- Harus NOL baris juga: tidak boleh ada mapping NAK yang kain_tipe-nya kosong,
-- karena kode baru mencocokkannya persis.
SELECT no_coa, nama_coa, inv_type
  FROM mastercoa_v2
 WHERE inv_type IN ('NAK_credit','NAK_pot')
   AND (kain_tipe IS NULL OR kain_tipe = '');
