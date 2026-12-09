-- 20261207b - BATALKAN migrate 20261207.
--
-- Mengembalikan baris Invoice Summary ke keadaan sebelum
-- 20261207_summary_export_samakan_dengan_sj.sql dijalankan, dari salinan di
-- tbl_book_invoice_exim_export_det_bak_20261207.
--
-- Ubah @inv ke invoice yang mau dikembalikan, lalu jalankan seluruhnya.
-- Aman dijalankan ulang.

SET @inv = 26981;


-- =====================================================================
-- 1. Kembalikan baris summary-nya dari salinan
-- =====================================================================
UPDATE tbl_book_invoice_exim_export_det d
INNER JOIN tbl_book_invoice_exim_export_det_bak_20261207 b ON b.id = d.id
SET d.total_pieces      = b.total_pieces,
    d.total_pieces_unit = b.total_pieces_unit,
    d.qty_invoiced      = b.qty_invoiced,
    d.unit_cost_cm      = b.unit_cost_cm,
    d.unit_cost_fob     = b.unit_cost_fob,
    d.disc              = b.disc,
    d.total_cm          = b.total_cm,
    d.total_fob         = b.total_fob
WHERE d.id_book_invoice = @inv;


-- =====================================================================
-- 2. Rekap booking-nya ikut dihitung ulang dari baris yang sudah kembali
--    (rumusnya sama dengan Model_nag::_rekap_ulang_export)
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
-- 3. Penanda summary_ar
--
-- 20261207 menyalakannya (= 1). Kalau SEBELUMNYA invoice ini belum pernah
-- dirapikan dari AR, nilainya dulu 0 dan harus dikembalikan - bedanya nyata:
-- waktu 0, cetakan mengambil nilai tiap baris lewat urutan_summary (nomor
-- urut dari aplikasi EXIM); waktu 1, dari nilai yang tersimpan di barisnya.
--
-- Bagian 4 di bawah memperlihatkan dua-duanya. Kalau yang cocok dengan
-- angka di layar sebelum ini adalah kolom 'kalau summary_ar = 0',
-- jalankan baris ini:
--
--   UPDATE tbl_book_invoice_exim_export_h SET summary_ar = 0
--    WHERE id_book_invoice = @inv;
--
-- =====================================================================


-- =====================================================================
-- 4. Hasilnya - sekalian memperlihatkan angka yang saya butuhkan
-- =====================================================================
SELECT  b.no_invoice,
        h.summary_ar,
        ROUND(s.summary_tersimpan, 2) AS `kalau summary_ar = 1`,
        ROUND(u.lewat_urutan, 2)      AS `kalau summary_ar = 0`,
        ROUND(sj.total_sj, 2)         AS `total baris SJ`,
        ROUND(p.total, 2)             AS `pot total`,
        ROUND(p.discount, 2)          AS `pot discount`,
        ROUND(p.dp, 2)                AS `pot dp`,
        ROUND(p.dp_cbd, 2)            AS `pot advance`,
        ROUND(p.retur, 2)             AS `pot retur`,
        ROUND(p.vat, 2)               AS `pot vat`,
        ROUND(p.grand_total, 2)       AS `Net Invoice Total`
FROM tbl_book_invoice b
LEFT JOIN tbl_book_invoice_exim_export_h h ON h.id_book_invoice = b.id
LEFT JOIN (SELECT id_book_invoice,
                  SUM(IF(total_cm <> 0 AND disc < 100, total_cm / (1 - disc/100),
                         qty_invoiced * unit_cost_cm)) AS summary_tersimpan
             FROM tbl_book_invoice_exim_export_det GROUP BY id_book_invoice) s
       ON s.id_book_invoice = b.id
LEFT JOIN (SELECT d.id_book_invoice,
                  SUM(IFNULL(k.kotor,
                      IF(d.total_cm <> 0 AND d.disc < 100, d.total_cm / (1 - d.disc/100),
                         d.qty_invoiced * d.unit_cost_cm))) AS lewat_urutan
             FROM tbl_book_invoice_exim_export_det d
             LEFT JOIN (SELECT id_book_invoice, urutan_summary, SUM(total_price) AS kotor
                          FROM tbl_book_invoice_exim_det
                         GROUP BY id_book_invoice, urutan_summary) k
                    ON k.id_book_invoice = d.id_book_invoice AND k.urutan_summary = d.urutan
            GROUP BY d.id_book_invoice) u
       ON u.id_book_invoice = b.id
LEFT JOIN (SELECT id_book_invoice, SUM(total_price) AS total_sj
             FROM tbl_book_invoice_exim_det GROUP BY id_book_invoice) sj
       ON sj.id_book_invoice = b.id
LEFT JOIN tbl_invoice_pot p ON p.id_book_invoice = b.id
WHERE b.id = @inv;
