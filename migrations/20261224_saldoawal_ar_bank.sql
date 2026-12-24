-- =====================================================================
-- Saldo awal AR: rekening tujuan pembayaran.
--
-- MASALAHNYA. Di Projection Report kolom "Bank & Acc No" dibaca dari tabel
-- asal dokumennya (lihat peta_bank_invoice() di Model_report):
--
--   tbl_book_invoice.id_bank -> masterbank.id      (invoice booking)
--   tbl_invoice_nb.bank      -> masterbank.id      (invoice manual)
--   tbl_debitnote_h.akun     -> masterbank.no_rek  (debit note)
--   saldoawal_ar             -> TIDAK ADA SAMA SEKALI
--
-- Baris saldo awal itu pindahan nilai waktu sistem mulai dipakai - tidak
-- pernah punya dokumen invoice di aplikasi, jadi tidak pernah punya
-- rekening. Itulah kenapa barisnya keluar bertanda '-' di laporan, mis.
-- INDRIANI SUTRISNA, SH di PR/1226/00007.
--
-- YANG DIKERJAKAN. saldoawal_ar dikasih kolom rekening sendiri, lalu
-- diisi BCA - 008-997-1979 untuk baris IDR.
--
-- Yang disimpan ID-nya ke masterbank, bukan tulisan jadi: saldo awal itu
-- tagihan yang MASIH HIDUP, bukan potret. Kalau rekeningnya diganti, satu
-- baris di masterbank cukup - sama persis dengan invoice biasa. (Beda
-- dengan tbl_history_projection_det, yang memang potret dan menyimpan
-- tulisan jadinya - lihat 20261105_projection_type_bank.sql.)
--
-- DOKUMEN PROYEKSI YANG SUDAH TERSIMPAN ikut benar tanpa disentuh:
-- get_history_projection_detail() menambal kolom yang isinya masih kosong
-- atau '-' dari keadaan tabel hari ini - satu pintu dengan layar
-- Realization yang sudah lama begitu. Jadi PR/1226/00007 dan dokumen lama
-- lainnya langsung ikut terbaca, potretnya sendiri tidak ditulis ulang.
--
-- BARIS USD SENGAJA TIDAK DIISI - lihat LANGKAH 4.
--
-- AMAN DIULANG: penambahan kolomnya dijaga information_schema, pengisian
-- nilainya hanya menyentuh baris yang masih kosong.
-- =====================================================================


-- ---------------------------------------------------------------------
-- LANGKAH 1 - lihat dulu keadaannya.
--
-- Yang pertama: kolomnya sudah ada atau belum (sebelum dijalankan 0 baris).
-- Yang kedua: berapa baris saldo awal per mata uang.
-- ---------------------------------------------------------------------
SELECT table_name, column_name, column_type
  FROM information_schema.columns
 WHERE table_schema = DATABASE()
   AND table_name   = 'saldoawal_ar'
   AND column_name  = 'id_bank';

SELECT curr,
       COUNT(*)                  AS jml_baris,
       COUNT(DISTINCT customer)  AS jml_customer
  FROM saldoawal_ar
 GROUP BY curr
 ORDER BY curr;


-- ---------------------------------------------------------------------
-- LANGKAH 2 - kolom rekeningnya.
--
-- Boleh NULL, dan NULL memang punya arti: "rekeningnya belum ditentukan",
-- yang di laporan keluar sebagai '-'. Sama dengan tbl_book_invoice.id_bank.
-- ---------------------------------------------------------------------
SET @sql := (
    SELECT IF(COUNT(*) = 0,
        'ALTER TABLE saldoawal_ar
            ADD COLUMN id_bank INT(11) NULL DEFAULT NULL AFTER curr',
        'SELECT ''saldoawal_ar: kolom id_bank sudah ada'' AS catatan')
      FROM information_schema.columns
     WHERE table_schema = DATABASE()
       AND table_name   = 'saldoawal_ar'
       AND column_name  = 'id_bank'
);
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;


-- ---------------------------------------------------------------------
-- LANGKAH 3 - isi baris IDR dengan BCA - 008-997-1979.
--
-- Nomor rekeningnya DICARI di masterbank, tidak ditulis id-nya langsung:
-- id baris masterbank bisa berbeda antar basis data, nomor rekeningnya
-- tidak. Tanda hubungnya dibuang dulu waktu mencocokkan, supaya tidak
-- bergantung pada cara nomornya ditulis.
--
-- Kalau rekeningnya ternyata tidak ketemu, @bca_idr bernilai NULL dan
-- UPDATE-nya TIDAK menyentuh satu baris pun - bukan mengisi NULL. LANGKAH 5
-- akan memperlihatkannya.
-- ---------------------------------------------------------------------
SET @bca_idr := (
    SELECT id FROM masterbank
     WHERE REPLACE(REPLACE(no_rek, '-', ''), ' ', '') = '0089971979'
     ORDER BY id LIMIT 1
);

SELECT IFNULL(@bca_idr, 'TIDAK KETEMU - LANGKAH 3 tidak mengubah apa pun') AS id_masterbank_bca_idr;

UPDATE saldoawal_ar
   SET id_bank = @bca_idr
 WHERE @bca_idr IS NOT NULL
   AND curr    = 'IDR'
   AND (id_bank IS NULL OR id_bank = 0);


-- ---------------------------------------------------------------------
-- LANGKAH 4 - baris USD. SENGAJA DIBIARKAN, BELUM DIJALANKAN.
--
-- Saldo awal yang USD ada 185 baris / 8 customer (KANMAX, UNICHELA,
-- CHARLESS WAIN, MORIRIN, AVIREX, ABACUS, YAKJIN, PENTEX). BCA
-- 008-997-1979 itu rekening IDR, jadi menempelkannya ke tagihan USD berarti
-- menyuruh buyer mengirim USD ke rekening rupiah - itu salah, bukan cuma
-- jelek di laporan.
--
-- Calon yang masuk akal di masterbank: BCA USD 008-998-1982. TAPI itu
-- tebakan saya, bukan keputusan tim AR. Buang tanda komentar di bawah ini
-- HANYA kalau rekening itu memang yang dipakai; kalau rekeningnya lain,
-- ganti nomornya.
--
-- Selama blok ini dibiarkan, baris USD tetap keluar '-' seperti sekarang.
-- ---------------------------------------------------------------------
-- SET @bca_usd := (
--     SELECT id FROM masterbank
--      WHERE REPLACE(REPLACE(no_rek, '-', ''), ' ', '') = '0089981982'
--      ORDER BY id LIMIT 1
-- );
--
-- UPDATE saldoawal_ar
--    SET id_bank = @bca_usd
--  WHERE @bca_usd IS NOT NULL
--    AND curr    = 'USD'
--    AND (id_bank IS NULL OR id_bank = 0);


-- ---------------------------------------------------------------------
-- LANGKAH 5 - periksa hasilnya.
--
-- Yang pertama: kolomnya sudah ada (harus 1 baris).
-- Yang kedua: sebaran isinya per mata uang. Harapannya IDR terisi semua,
--             USD masih kosong (selama LANGKAH 4 belum dijalankan).
-- Yang ketiga: baris INDRIANI SUTRISNA, SH - yang jadi asal mula
--             pertanyaannya - sudah bernama bank atau belum.
-- ---------------------------------------------------------------------
SELECT table_name, column_name, column_type
  FROM information_schema.columns
 WHERE table_schema = DATABASE()
   AND table_name   = 'saldoawal_ar'
   AND column_name  = 'id_bank';

SELECT sa.curr,
       SUM(sa.id_bank IS NULL OR sa.id_bank = 0) AS belum_ada_rekening,
       SUM(sa.id_bank IS NOT NULL
           AND sa.id_bank <> 0)                  AS sudah_ada_rekening,
       COUNT(*)                                  AS jml_baris
  FROM saldoawal_ar sa
 GROUP BY sa.curr
 ORDER BY sa.curr;

SELECT sa.no_invoice, sa.customer, sa.curr,
       IFNULL(CONCAT(mb.nama_bank, ' - ', mb.no_rek), '-') AS bank_acc
  FROM saldoawal_ar sa
  LEFT JOIN masterbank mb ON mb.id = sa.id_bank
 WHERE sa.customer LIKE '%INDRIANI%'
 ORDER BY sa.due_date;
