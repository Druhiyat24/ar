-- =====================================================================
-- Proforma Invoice 0001/L/NAK/1226: IDR -> USD, bank ke 008-751-5757
--
-- KENAPA DUA-DUANYA SATU PEKERJAAN
--   Mata uang yang dicetak di Proforma Invoice TIDAK disimpan di baris
--   PI-nya. Yang dipakai cetakan itu curr milik BANK yang dipilih:
--
--     tbl_invoice_proforma.id_bank -> b_masterbank.curr
--     (Model_nag::report_proforma_invoice, dipakai
--      views/arnag/reportproformainvoice_v2.php baris 49)
--
--   Jadi begitu banknya dipindah ke rekening USD 008-751-5757, label
--   IDR di kolom Unit Price / Total / Grand Total ikut berubah jadi USD
--   dengan sendirinya. Angkanya TIDAK dihitung ulang - memang tidak
--   boleh: harga 2.75/yard itu harga USD yang terlanjur tercetak IDR.
--
--   Kolom curr di baris SO-nya tetap diikutkan supaya tidak ada sisa
--   "IDR" di data. Layar lain membacanya, dan waktu PI ini dibuka lagi
--   untuk diedit, curr barisnya disalin dari tabel ini
--   (Model_nag::pi_siapkan_edit) - kalau tidak ikut diubah, "IDR"-nya
--   akan muncul lagi di layar edit.
--
-- YANG SENGAJA TIDAK DISENTUH
--   - Angka total, PPN, dan DP. Hanya satuan mata uangnya yang salah.
--   - SO sumbernya (SO/NAK/1226/00009). Kalau nanti ada baris SO BARU
--     ditambahkan ke PI ini, curr-nya ikut SO itu lagi; perbaiki di
--     aplikasi SO-nya kalau memang SO-nya yang salah mata uang.
--   - tbl_invoice_proforma_alokasi. Lihat LANGKAH 4.
--
-- AMAN DIULANG: dijalankan dua kali hasilnya sama.
-- =====================================================================


-- ---------------------------------------------------------------------
-- ISI DI SINI
-- ---------------------------------------------------------------------
SET @no_pi       = '0001/L/NAK/1226';
SET @no_rek_baru = '008-751-5757';
SET @curr_baru   = 'USD';


-- ---------------------------------------------------------------------
-- LANGKAH 1 - lihat keadaan sekarang.
-- Harus muncul 1 baris, bank sekarang 008-759-5858 / IDR.
-- ---------------------------------------------------------------------
SELECT p.id, p.no_proforma_invoice, p.status, DATE(p.tgl_proforma_inv) AS tgl,
       p.id_bank, b.bank_name, b.bank_account, b.curr AS curr_cetakan,
       p.total, p.ppn, p.twot
  FROM tbl_invoice_proforma p
  LEFT JOIN b_masterbank b ON b.id = p.id_bank
 WHERE p.no_proforma_invoice = @no_pi;

-- Baris SO-nya.
SELECT 'detail_so' AS tabel, d.id, d.no_so, d.produk_detail, d.curr,
       d.qty, d.uom, d.unit_price, d.total_price
  FROM tbl_invoice_proforma_detail_so d
 WHERE d.no_invoice_proforma = @no_pi
 ORDER BY d.id;

-- Baris ringkasan per SO (tabel ini bisa kosong untuk PI dari SO).
SELECT 'detail' AS tabel, d.id, d.so_no, d.curr, d.qty, d.unit_price, d.total_price
  FROM tbl_invoice_proforma_detail d
 WHERE d.no_invoice_proforma = @no_pi
 ORDER BY d.id;


-- ---------------------------------------------------------------------
-- LANGKAH 2 - kunci id bank tujuannya.
--
-- Dicari lewat NOMOR REKENING, bukan id - id bank di database live belum
-- tentu sama dengan di salinan. Spasi & tanda hubung diabaikan supaya
-- tetap ketemu walau penulisannya beda.
--
-- @id_bank_baru HARUS keluar angka. Kalau NULL, rekeningnya belum
-- terdaftar di Master Bank atau masih bermata uang IDR - daftarkan /
-- betulkan dulu di sana, JANGAN lanjut ke LANGKAH 3.
-- ---------------------------------------------------------------------
SET @id_bank_baru = (
    SELECT b.id
      FROM b_masterbank b
     WHERE REPLACE(REPLACE(b.bank_account, '-', ''), ' ', '')
           = REPLACE(REPLACE(@no_rek_baru, '-', ''), ' ', '')
       AND UPPER(b.curr) = UPPER(@curr_baru)
     ORDER BY (COALESCE(b.status, 'Active') = 'Active') DESC, b.id
     LIMIT 1);

SELECT @id_bank_baru AS id_bank_baru,
       b.bank_name, b.bank_account, b.curr, COALESCE(b.status, 'Active') AS status,
       b.swift_code, b.bank_address
  FROM b_masterbank b
 WHERE b.id = @id_bank_baru;


-- ---------------------------------------------------------------------
-- LANGKAH 3 - ubah datanya.
--
-- Tidak ada yang berubah selama @id_bank_baru masih NULL.
-- ---------------------------------------------------------------------

-- 3A. Bank PI-nya -> ini yang membuat cetakan berubah jadi USD.
UPDATE tbl_invoice_proforma p
   SET p.id_bank = @id_bank_baru
 WHERE p.no_proforma_invoice = @no_pi
   AND @id_bank_baru IS NOT NULL;

-- 3B. Mata uang baris SO-nya.
UPDATE tbl_invoice_proforma_detail_so d
   SET d.curr = @curr_baru
 WHERE d.no_invoice_proforma = @no_pi
   AND @id_bank_baru IS NOT NULL;

-- 3C. Mata uang baris ringkasannya (tidak berpengaruh kalau memang kosong).
UPDATE tbl_invoice_proforma_detail d
   SET d.curr = @curr_baru
 WHERE d.no_invoice_proforma = @no_pi
   AND @id_bank_baru IS NOT NULL;


-- ---------------------------------------------------------------------
-- LANGKAH 4 - PERIKSA ALOKASI. Jangan dilewat.
--
-- Kalau PI ini sudah pernah dialokasikan/dibayar, alokasinya tercatat
-- bermata uang IDR berikut jurnalnya. Mengubah curr-nya di sini akan
-- membuat jurnal lama tidak cocok lagi.
--
-- Kalau query ini KOSONG: aman, selesai.
-- Kalau ADA barisnya: STOP, kabari dulu - alokasinya yang harus
-- di-reverse lebih dulu, bukan curr-nya yang ditimpa.
-- ---------------------------------------------------------------------
SELECT a.*
  FROM tbl_invoice_proforma_alokasi a
 WHERE a.no_proforma_invoice = @no_pi;


-- ---------------------------------------------------------------------
-- LANGKAH 5 - hasil akhir, persis seperti yang dibaca cetakan.
-- curr_cetakan harus USD, no_rek 008-751-5757, dan curr_baris USD.
-- ---------------------------------------------------------------------
SELECT p.no_proforma_invoice AS no_pi,
       b.bank_name           AS banker,
       b.bank_account        AS no_rek,
       b.swift_code          AS swift,
       b.curr                AS curr_cetakan,
       GROUP_CONCAT(DISTINCT d.curr) AS curr_baris,
       p.total, p.ppn, p.twot
  FROM tbl_invoice_proforma p
  LEFT JOIN b_masterbank b ON b.id = p.id_bank
  LEFT JOIN tbl_invoice_proforma_detail_so d
         ON d.no_invoice_proforma = p.no_proforma_invoice
 WHERE p.no_proforma_invoice = @no_pi
 GROUP BY p.id;
