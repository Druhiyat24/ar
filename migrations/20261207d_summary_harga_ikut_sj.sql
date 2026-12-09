-- 20261207d - Invoice Summary export: harga satuan yang salah ketik
--             dikembalikan ke harga di SJ.
--
-- KEJADIANNYA
-- 0260/E/NAG/1126 (id 26981): Sub Total 13.190,49 lawan Net Invoice Total
-- 13.047,49. Sesudah ditelusuri per warna + harga, sebabnya satu baris:
--
--   572 AURA BRANDED RAYS   di summary  286 x 2,3630 = 675,82
--                           di SJ       286 x 1,8630 = 532,82
--                                       beda 0,50 x 286 = 143,00
--
-- Qty-nya sama, cuma harganya yang meleset satu angka. Baris lain di invoice
-- itu sudah cocok dengan SJ-nya.
--
-- YANG DIKERJAKAN
-- Baris summary yang pasangan (warna + harga)-nya tidak ada di SJ, TAPI di
-- SJ ada satu kelompok warna sama dengan QTY YANG SAMA PERSIS dan belum
-- punya pasangan di summary - harganya diambil dari SJ. Qty tidak disentuh.
--
-- Syarat "qty-nya sama persis" itu penjaganya: yang dibetulkan cuma salah
-- ketik HARGA. Baris yang qty-nya memang beda (mis. qty satu warna dicatat
-- di warna lain) sengaja TIDAK ikut - itu perkara lain, lihat catatan di
-- bawah.
--
-- CATATAN UNTUK 26981
-- Di invoice itu ada tiga baris berharga 1,4800 yang qty-nya tertukar:
--
--   010 BLACK            summary  364 pcs   SJ  824 pcs
--   464 COLLEGIATE NAVY  summary  680 pcs   SJ  340 pcs
--   842 GOLDEN HOUR      summary  240 pcs   SJ  120 pcs
--   jumlah               summary 1284 pcs   SJ 1284 pcs   <- sama
--
-- Nilainya sama-sama 1.900,32, jadi TIDAK mempengaruhi Sub Total maupun Net.
-- Yang keliru cuma rincian per warnanya. Migrate ini sengaja tidak
-- menyentuhnya - memindahkan qty antar warna di invoice yang sudah dikirim
-- ke buyer itu keputusan tim AR, bukan sesuatu yang pantas dikerjakan diam-
-- diam oleh sebuah migrate.
--
-- Baris aslinya disalin ke tbl_book_invoice_exim_export_det_bak_20261207 -
-- tabel yang SAMA dengan migrate sebelumnya, dan baris yang sudah ada di
-- sana TIDAK ditimpa, jadi isinya tetap keadaan paling asli. Pembatalannya
-- 20261207b_batalkan_summary_export_samakan_sj.sql.
--
-- Aman dijalankan ulang: sesudah harganya cocok, tidak ada lagi yang
-- memenuhi syarat.

SET @inv = 26981;


-- =====================================================================
-- BAGIAN 0 - LIHAT DULU (tidak mengubah apa pun)
-- =====================================================================
SELECT  d.urutan, d.color_name,
        d.qty_invoiced                       AS qty,
        d.unit_cost_cm                       AS harga_sekarang,
        m.harga_sj                           AS harga_sj,
        ROUND(IF(d.disc < 100, d.total_cm / (1 - d.disc/100),
                 d.qty_invoiced * d.unit_cost_cm), 2)  AS nilai_sekarang,
        ROUND(d.qty_invoiced * m.harga_sj, 2)          AS nilai_nanti,
        ROUND(d.qty_invoiced * (d.unit_cost_cm - m.harga_sj), 2) AS berkurang
FROM tbl_book_invoice_exim_export_det d
INNER JOIN (
    SELECT s.id, MIN(j.harga) AS harga_sj
      FROM (SELECT d2.id, UPPER(TRIM(d2.color_name)) AS warna,
                   ROUND(d2.unit_cost_cm, 4) AS harga, d2.qty_invoiced AS qty
              FROM tbl_book_invoice_exim_export_det d2
             WHERE d2.id_book_invoice = @inv
               AND NOT EXISTS (SELECT 1 FROM tbl_book_invoice_exim_det e
                                WHERE e.id_book_invoice = @inv
                                  AND UPPER(TRIM(e.color)) = UPPER(TRIM(d2.color_name))
                                  AND ROUND(e.unit_price, 4) = ROUND(d2.unit_cost_cm, 4))) s
      INNER JOIN (
            SELECT k.warna, k.harga, k.qty FROM
              (SELECT UPPER(TRIM(color)) AS warna, ROUND(unit_price, 4) AS harga,
                      SUM(qty) AS qty
                 FROM tbl_book_invoice_exim_det WHERE id_book_invoice = @inv
                GROUP BY UPPER(TRIM(color)), ROUND(unit_price, 4)) k
             WHERE NOT EXISTS (SELECT 1 FROM tbl_book_invoice_exim_export_det d3
                                WHERE d3.id_book_invoice = @inv
                                  AND UPPER(TRIM(d3.color_name)) = k.warna
                                  AND ROUND(d3.unit_cost_cm, 4) = k.harga)) j
              ON j.warna = s.warna AND j.qty = s.qty
     GROUP BY s.id
    HAVING COUNT(*) = 1) m ON m.id = d.id
WHERE d.id_book_invoice = @inv
ORDER BY d.urutan;


-- =====================================================================
-- BAGIAN 1 - SALIN DULU BARIS ASLINYA
-- =====================================================================
CREATE TABLE IF NOT EXISTS tbl_book_invoice_exim_export_det_bak_20261207
    LIKE tbl_book_invoice_exim_export_det;

INSERT INTO tbl_book_invoice_exim_export_det_bak_20261207
SELECT d.* FROM tbl_book_invoice_exim_export_det d
 LEFT JOIN tbl_book_invoice_exim_export_det_bak_20261207 b ON b.id = d.id
 WHERE d.id_book_invoice = @inv AND b.id IS NULL;


-- =====================================================================
-- BAGIAN 2 - HARGANYA DIKEMBALIKAN KE HARGA SJ
-- =====================================================================
UPDATE tbl_book_invoice_exim_export_det d
INNER JOIN (
    SELECT s.id, MIN(j.harga) AS harga_sj
      FROM (SELECT d2.id, UPPER(TRIM(d2.color_name)) AS warna,
                   ROUND(d2.unit_cost_cm, 4) AS harga, d2.qty_invoiced AS qty
              FROM tbl_book_invoice_exim_export_det d2
             WHERE d2.id_book_invoice = @inv
               AND NOT EXISTS (SELECT 1 FROM tbl_book_invoice_exim_det e
                                WHERE e.id_book_invoice = @inv
                                  AND UPPER(TRIM(e.color)) = UPPER(TRIM(d2.color_name))
                                  AND ROUND(e.unit_price, 4) = ROUND(d2.unit_cost_cm, 4))) s
      INNER JOIN (
            SELECT k.warna, k.harga, k.qty FROM
              (SELECT UPPER(TRIM(color)) AS warna, ROUND(unit_price, 4) AS harga,
                      SUM(qty) AS qty
                 FROM tbl_book_invoice_exim_det WHERE id_book_invoice = @inv
                GROUP BY UPPER(TRIM(color)), ROUND(unit_price, 4)) k
             WHERE NOT EXISTS (SELECT 1 FROM tbl_book_invoice_exim_export_det d3
                                WHERE d3.id_book_invoice = @inv
                                  AND UPPER(TRIM(d3.color_name)) = k.warna
                                  AND ROUND(d3.unit_cost_cm, 4) = k.harga)) j
              ON j.warna = s.warna AND j.qty = s.qty
     GROUP BY s.id
    HAVING COUNT(*) = 1) m ON m.id = d.id
SET d.unit_cost_cm = m.harga_sj,
    -- total_cm disimpan SESUDAH diskon; cetakannya yang mengembalikan ke
    -- nilai kotor.
    d.total_cm     = ROUND(d.qty_invoiced * m.harga_sj * (1 - d.disc / 100), 4)
WHERE d.id_book_invoice = @inv;


-- =====================================================================
-- BAGIAN 3 - NYALAKAN PENANDA "SUMMARY DIRAPIKAN DARI AR"
--
-- Tanpa penanda ini cetakannya masih mengambil nilai lewat urutan_summary
-- (nomor urut dari aplikasi EXIM), bukan dari baris yang baru dibetulkan.
-- =====================================================================
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME   = 'tbl_book_invoice_exim_export_h'
                AND COLUMN_NAME  = 'summary_ar');
SET @sql := IF(@ada = 1,
    'UPDATE tbl_book_invoice_exim_export_h SET summary_ar = 1 WHERE id_book_invoice = @inv',
    'SELECT ''kolom summary_ar belum ada - migrate 20261013 dijalankan dulu'' AS catatan');
PREPARE p FROM @sql; EXECUTE p; DEALLOCATE PREPARE p;


-- =====================================================================
-- BAGIAN 4 - REKAP BOOKING IKUT DIHITUNG ULANG
--
-- Sama persis dengan yang dikerjakan aplikasi waktu Invoice Summary
-- disimpan dari AR (Model_nag::_rekap_ulang_export). tbl_invoice_pot
-- SENGAJA tidak disentuh - nilai piutang yang sudah dibukukan memang sudah
-- benar; itu justru angka yang kita tuju.
-- =====================================================================
UPDATE tbl_book_invoice_exim_pot p
INNER JOIN (SELECT id_book_invoice,
                   SUM(IF(disc < 100, total_cm / (1 - disc/100),
                          qty_invoiced * unit_cost_cm)) AS kotor,
                   SUM(total_cm)                        AS bersih
              FROM tbl_book_invoice_exim_export_det
             WHERE id_book_invoice = @inv
             GROUP BY id_book_invoice) s
        ON s.id_book_invoice = p.id_book_invoice
SET p.total       = ROUND(s.kotor, 4),
    p.discount    = ROUND(s.kotor - s.bersih, 4),
    p.twot        = ROUND(s.bersih - p.dp - p.dp_cbd - p.retur, 4),
    p.vat         = ROUND((s.bersih - p.dp - p.dp_cbd - p.retur) * p.vat_persen / 100, 4),
    p.grand_total = ROUND((s.bersih - p.dp - p.dp_cbd - p.retur)
                          * (1 + p.vat_persen / 100), 4)
WHERE p.id_book_invoice = @inv;


-- =====================================================================
-- BAGIAN 5 - HASILNYA
-- =====================================================================
SELECT  b.no_invoice,
        ROUND(s.sub_total, 2)   AS sub_total_cetakan,
        ROUND(sj.total_sj, 2)   AS total_baris_sj,
        ROUND(p.grand_total, 2) AS net_invoice_total,
        ROUND(s.sub_total - p.grand_total, 2) AS sisa_selisih
FROM tbl_book_invoice b
LEFT JOIN (SELECT id_book_invoice,
                  SUM(IF(total_cm <> 0 AND disc < 100, total_cm / (1 - disc/100),
                         qty_invoiced * unit_cost_cm)) AS sub_total
             FROM tbl_book_invoice_exim_export_det GROUP BY id_book_invoice) s
       ON s.id_book_invoice = b.id
LEFT JOIN (SELECT id_book_invoice, SUM(total_price) AS total_sj
             FROM tbl_book_invoice_exim_det GROUP BY id_book_invoice) sj
       ON sj.id_book_invoice = b.id
LEFT JOIN tbl_invoice_pot p ON p.id_book_invoice = b.id
WHERE b.id = @inv;
