-- 20261207f - Baris invoice disamakan dengan isi SJ di BPPB (BPPB TIDAK
--             disentuh sama sekali).
--
-- Alternatif dari 20261207e. Pilih SALAH SATU, jangan dua-duanya.
--
-- KEJADIANNYA
-- Invoice 0012/L/NAG/1226 (id 26910), SJ FG/OUT/1226/08276, 2 Des 2026.
-- Waktu invoice dibuat, SJ itu punya 15 baris termasuk size 36-1 (60 pcs).
-- Sesudah invoice jadi, di sisi EXIM baris 36-1 dihapus dan 60 pcs-nya
-- dipindah ke baris 33-2 - baris 696338 sekarang qty-nya 540, bukan 480.
--
--   di BPPB sekarang : 14 baris, 4.080 pcs   (33-2 = 540, 36-1 tidak ada)
--   di invoice       : 15 baris, 4.080 pcs   (33-2 = 480, 36-1 = 60)
--                      baris 36-1 menunjuk bppb.id 696343 yang sudah hilang
--
-- YANG DIKERJAKAN
--   1. Baris invoice yang qty-nya beda dengan qty di BPPB disamakan
--      (33-2: 480 -> 540), total_price dihitung ulang dari unit_price.
--   2. Baris invoice yang BPPB-nya sudah tidak ada dihapus (36-1, 60 pcs).
--
-- JUMLAH DAN NILAI INVOICE TIDAK BERUBAH: tetap 4.080 pcs /
-- 307.997.323,20. Yang berubah cuma rincian size-nya. tbl_invoice_pot
-- tidak disentuh, jadi piutang, VAT dan grand total tetap.
--
-- Tiga penjaga, ketiganya harus terpenuhi:
--   1. SUM(tbl_invoice_detail.qty) harus SAMA dengan SUM(bppb.qty).
--      Kalau ini pengiriman sebagian, angkanya beda dan migrate ini diam.
--   2. Semua baris invoice itu harus satu harga. Dengan qty total tetap
--      dan harga seragam, nilai invoice DIJAMIN tidak bergeser.
--   3. Harus memang ada baris yang BPPB-nya hilang.
--
-- Aman dijalankan ulang: sesudah rapi, penjaga 3 tidak terpenuhi lagi.
--
-- PERHATIAN - BACA DULU SEBELUM DIJALANKAN
--
-- a. Migrate ini TIDAK mengubah angka di kartu "Sales Current Month
--    (Invoiced)". Kartu itu membaca bppb.total_invoice, dan bppb tidak
--    disentuh di sini. Supaya kartunya ikut benar, invoice-nya harus
--    di-Edit lalu disimpan lagi lewat aplikasi - waktu disimpan,
--    aplikasi sendiri yang menulis qty_invoice/total_invoice ke bppb dari
--    baris invoice ini. Konsekuensinya invoice kembali ke DRAFT dan harus
--    di-approve ulang.
--
-- b. Rincian size di kertas invoice ikut berubah: 33-2 jadi 540 dan 36-1
--    hilang. Invoice ini sudah SECOND APPROVED. Belum ada faktur pajak
--    (no_faktur masih kosong) dan belum ada pembayaran yang dialokasikan,
--    jadi secara teknis masih bisa - tapi kalau dokumennya sudah dikirim
--    ke customer, rinciannya jadi beda dengan yang mereka pegang.
--
-- c. Yang 480 + 60 itu justru keadaan ASLI waktu invoice dibuat - dua
--    sisi sepakat saat itu. Angka 540 adalah hasil perubahan di EXIM
--    SESUDAHNYA. Migrate ini membawa perubahan EXIM itu masuk ke dokumen
--    AR yang sudah terbit. Kalau yang benar justru 480 + 60, yang
--    semestinya diperbaiki adalah baris SJ di EXIM, bukan invoice ini.
--
-- MEMBATALKAN - baris aslinya disimpan di tbl_invoice_detail_bak_20261207:
--   DELETE FROM tbl_invoice_detail WHERE id_book_invoice = 26910;
--   INSERT INTO tbl_invoice_detail
--     SELECT id, id_book_invoice, so_number, bppb_number, sj_date,
--            shipp_number, ws, styleno, product_group, product_item, color,
--            size, curr, uom, qty, unit_price, disc, total_price, id_bppb,
--            stat_cancel
--       FROM tbl_invoice_detail_bak_20261207 WHERE id_book_invoice = 26910;

SET @inv = 26910;   -- 0012/L/NAG/1226


-- =====================================================================
-- BAGIAN 0 - LIHAT DULU (tidak mengubah apa pun)
-- =====================================================================
SELECT  d.id, d.shipp_number, d.size, d.id_bppb,
        d.qty                                   AS qty_sekarang,
        IFNULL(b.qty, 0)                        AS qty_di_bppb,
        d.unit_price,
        d.total_price                           AS nilai_sekarang,
        IF(b.id IS NULL, 0, ROUND(b.qty * d.unit_price, 4)) AS nilai_nanti,
        IF(b.id IS NULL, 'BARIS DIHAPUS - BPPB sudah tidak ada',
           IF(b.qty <> d.qty, 'qty disamakan dengan BPPB', 'tetap')) AS tindakan
FROM tbl_invoice_detail d
LEFT JOIN bppb b ON b.id = d.id_bppb
WHERE d.id_book_invoice = @inv
ORDER BY d.id_bppb;


-- =====================================================================
-- BAGIAN 1 - PENJAGANYA DIHITUNG DULU
-- =====================================================================
SET @qty_det   = (SELECT SUM(qty)         FROM tbl_invoice_detail WHERE id_book_invoice = @inv);
SET @nilai_det = (SELECT SUM(total_price) FROM tbl_invoice_detail WHERE id_book_invoice = @inv);
SET @qty_sj    = (SELECT SUM(qty)         FROM bppb              WHERE id_invoice_ar   = @inv);
SET @harga_jml = (SELECT COUNT(DISTINCT ROUND(unit_price, 4))
                    FROM tbl_invoice_detail WHERE id_book_invoice = @inv);
SET @yatim     = (SELECT COUNT(*) FROM tbl_invoice_detail d
                    LEFT JOIN bppb b ON b.id = d.id_bppb
                   WHERE d.id_book_invoice = @inv AND b.id IS NULL);

-- penjaga 1: isi SJ dan isi invoice jumlahnya memang sama
-- penjaga 2: satu harga saja, jadi nilai invoice dijamin tidak bergeser
-- penjaga 3: memang ada baris yang BPPB-nya hilang
SET @boleh = (@qty_det = @qty_sj AND @harga_jml = 1 AND @yatim > 0);


-- =====================================================================
-- BAGIAN 2 - SIMPAN DULU BARIS ASLINYA
-- =====================================================================
CREATE TABLE IF NOT EXISTS tbl_invoice_detail_bak_20261207
    LIKE tbl_invoice_detail;

INSERT INTO tbl_invoice_detail_bak_20261207
SELECT d.* FROM tbl_invoice_detail d
 LEFT JOIN tbl_invoice_detail_bak_20261207 k ON k.id = d.id
 WHERE d.id_book_invoice = @inv AND k.id IS NULL AND @boleh;


-- =====================================================================
-- BAGIAN 3 - QTY BARIS INVOICE DISAMAKAN DENGAN QTY DI BPPB
-- =====================================================================
UPDATE tbl_invoice_detail d
INNER JOIN bppb b ON b.id = d.id_bppb
   SET d.qty         = b.qty,
       d.total_price = ROUND(b.qty * d.unit_price, 4)
 WHERE d.id_book_invoice = @inv
   AND b.qty <> d.qty
   AND @boleh;


-- =====================================================================
-- BAGIAN 4 - BARIS YANG BPPB-NYA SUDAH TIDAK ADA DIHAPUS
-- =====================================================================
DELETE d FROM tbl_invoice_detail d
 LEFT JOIN bppb b ON b.id = d.id_bppb
 WHERE d.id_book_invoice = @inv
   AND b.id IS NULL
   AND @boleh;


-- =====================================================================
-- BAGIAN 5 - HASILNYA
--
-- qty_sesudah dan nilai_sesudah harus SAMA PERSIS dengan sebelumnya.
-- Kalau bergeser, batalkan pakai perintah di kepala berkas ini.
-- =====================================================================
SELECT  a.no_invoice, a.status,
        @qty_det                                 AS qty_sebelum,
        SUM(d.qty)                               AS qty_sesudah,
        ROUND(@nilai_det, 2)                     AS nilai_sebelum,
        ROUND(SUM(d.total_price), 2)             AS nilai_sesudah,
        ROUND(SUM(d.qty) - @qty_det, 4)          AS geser_qty,
        ROUND(SUM(d.total_price) - @nilai_det, 2) AS geser_nilai,
        COUNT(*)                                 AS jml_baris,
        ROUND(p.total, 2)                        AS nilai_di_invoice_pot
FROM tbl_book_invoice a
INNER JOIN tbl_invoice_detail d ON d.id_book_invoice = a.id
LEFT JOIN tbl_invoice_pot p ON p.id_book_invoice = a.id
WHERE a.id = @inv
GROUP BY a.no_invoice, a.status, p.total;

-- Pengingat: kartu dashboard BELUM berubah sampai invoice ini di-Edit dan
-- disimpan ulang lewat aplikasi (lihat catatan (a) di kepala berkas).
SELECT ROUND(SUM(total_invoice), 2) AS nilai_di_bppb_masih,
       SUM(qty_invoice)             AS qty_invoice_di_bppb_masih
  FROM bppb WHERE id_invoice_ar = @inv;
