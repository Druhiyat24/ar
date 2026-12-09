-- 20261207e - Kartu "Sales Current Month (Invoiced)" NAG kurang
--             4.529.372,40 dari Sales Report: kolom invoice di BPPB
--             ketinggalan 60 pcs.
--
-- KEJADIANNYA
-- Invoice 0012/L/NAG/1226 (id 26910), PT BANDUNG SAKURA TEXTILE MILLS,
-- SJ FG/OUT/1226/08276 tanggal 2 Desember 2026.
--
--   invoice (tbl_invoice_detail)  : 15 baris, 4.080 pcs, 307.997.323,20
--   BPPB    (kolom *_invoice)     : 14 baris, 4.020 pcs, 303.467.950,80
--                                                 selisih 4.529.372,40
--
-- Baris invoice untuk size 36-1 (60 pcs x 75.489,54 = 4.529.372,40)
-- menunjuk bppb.id = 696343, dan baris itu sudah tidak ada lagi di tabel
-- bppb. Barangnya sendiri tidak hilang dari SJ: baris 696338 (size 33-2)
-- sekarang `qty`-nya 540, padahal `qty_invoice`/`total_invoice`-nya masih
-- 480 / 36.234.979,20. Jadi 60 pcs itu dipindahkan ke baris 33-2 di sisi
-- EXIM SESUDAH invoice dibuat, tapi kolom invoice di baris itu tidak ikut
-- diperbarui.
--
--   SUM(bppb.qty)                = 4.080  <- isi SJ, sudah benar
--   SUM(bppb.qty_invoice)        = 4.020  <- ketinggalan 60
--   SUM(tbl_invoice_detail.qty)  = 4.080  <- yang ditagih, sudah benar
--
-- Yang benar Sales Report. Invoice-nya 4.080 pcs / 307.997.323,20, dan
-- itu juga yang dibukukan di tbl_invoice_pot (VAT 33.879.705,55, grand
-- total 341.877.028,75). Yang kurang cuma catatan di BPPB, dan kartu
-- dashboard memang membaca dari situ.
--
-- YANG DIKERJAKAN
-- Baris BPPB milik invoice ini yang `qty_invoice`-nya lebih kecil dari
-- `qty`-nya disamakan dengan `qty`-nya, dan `total_invoice` dihitung ulang
-- dari qty x price_invoice. Harga tidak disentuh.
--
-- Tiga penjaga, ketiganya harus terpenuhi:
--   1. SUM(bppb.qty) harus SAMA dengan SUM(tbl_invoice_detail.qty)
--      -> memastikan seluruh isi SJ memang ditagih di invoice ini. Kalau
--         ini pengiriman sebagian (sengaja hanya sebagian yang ditagih),
--         angkanya tidak akan sama dan migrate ini tidak mengerjakan
--         apa-apa.
--   2. SUM(bppb.qty_invoice) masih lebih kecil dari qty invoice.
--   3. price_invoice baris itu terisi.
--
-- Aman dijalankan ulang: sesudah qty_invoice = qty, tidak ada lagi baris
-- yang memenuhi syarat, dan penjaga nomor 2 juga sudah tidak terpenuhi.
--
-- YANG SENGAJA TIDAK DISENTUH
-- Baris invoice size 36-1 tetap menunjuk bppb.id = 696343 yang sudah tidak
-- ada. Nilai dan qty invoice-nya sudah benar, jadi tidak ada yang perlu
-- dibetulkan di sisi AR - dan membelokkan id_bppb-nya ke baris 696338
-- malah membuat dua baris invoice menunjuk satu baris BPPB yang sama.
-- Rincian size di BPPB (33-2 jadi 540 pcs, 36-1 hilang) juga dibiarkan:
-- itu catatan pengiriman milik EXIM, bukan milik AR.
--
-- SESUDAH DIJALANKAN
-- Tekan Refresh di dashboard (atau CALL ar_get_data_dashboard();) supaya
-- kartunya membaca ulang. Migrate ini sengaja tidak memanggilnya sendiri.
--
-- MEMBATALKAN - nilai lamanya disimpan di bppb_bak_qty_invoice_20261207:
--   UPDATE bppb b INNER JOIN bppb_bak_qty_invoice_20261207 k ON k.id = b.id
--      SET b.qty_invoice   = k.qty_invoice_lama,
--          b.total_invoice = k.total_invoice_lama;

SET @inv = 26910;   -- 0012/L/NAG/1226


-- =====================================================================
-- BAGIAN 0 - LIHAT DULU (tidak mengubah apa pun)
-- =====================================================================
SELECT  a.no_invoice, a.status,
        i.qty_detail                                   AS qty_di_invoice,
        ROUND(i.nilai_detail, 2)                       AS nilai_di_invoice,
        g.qty_sj                                       AS qty_di_sj,
        g.qty_inv                                      AS qty_invoice_di_bppb,
        ROUND(g.nilai_bppb, 2)                         AS nilai_di_bppb,
        ROUND(i.nilai_detail - g.nilai_bppb, 2)        AS selisih,
        IF(g.qty_sj = i.qty_detail, 'ya', 'TIDAK - migrate tidak akan jalan')
                                                       AS seluruh_sj_ditagih
FROM tbl_book_invoice a
LEFT JOIN (SELECT d.id_book_invoice, SUM(d.qty) qty_detail,
                  SUM(d.total_price) nilai_detail
             FROM tbl_invoice_detail d
            WHERE d.id_book_invoice = @inv
            GROUP BY d.id_book_invoice) i ON i.id_book_invoice = a.id
LEFT JOIN (SELECT x.id_invoice_ar, SUM(x.qty) qty_sj,
                  SUM(x.qty_invoice) qty_inv, SUM(x.total_invoice) nilai_bppb
             FROM bppb x
            WHERE x.id_invoice_ar = @inv
            GROUP BY x.id_invoice_ar) g ON g.id_invoice_ar = a.id
WHERE a.id = @inv;

-- Baris BPPB yang akan disentuh.
SELECT  b.id, b.bppbno_int, b.bppbdate, b.qty AS qty_sj,
        b.qty_invoice      AS qty_invoice_sekarang,
        b.qty              AS qty_invoice_nanti,
        b.price_invoice,
        b.total_invoice    AS total_sekarang,
        ROUND(b.qty * b.price_invoice, 4) AS total_nanti,
        ROUND(b.qty * b.price_invoice - b.total_invoice, 2) AS bertambah
FROM bppb b
WHERE b.id_invoice_ar = @inv
  AND b.qty_invoice < b.qty
  AND b.price_invoice IS NOT NULL
ORDER BY b.id;


-- =====================================================================
-- BAGIAN 1 - PENJAGANYA DIHITUNG DULU
--
-- Dihitung SEBELUM apa pun diubah, dan dipakai bersama oleh Bagian 2
-- (cadangan) maupun Bagian 3 (perbaikan) - jadi yang dicadangkan persis
-- baris yang akan disentuh, tidak lebih. Kalau migrate ini dijalankan
-- untuk kedua kalinya, @qty_inv sudah sama dengan @qty_det dan tidak ada
-- yang dikerjakan.
-- =====================================================================
SET @qty_sj  = (SELECT SUM(qty)         FROM bppb WHERE id_invoice_ar = @inv);
SET @qty_inv = (SELECT SUM(qty_invoice) FROM bppb WHERE id_invoice_ar = @inv);
SET @qty_det = (SELECT SUM(qty) FROM tbl_invoice_detail WHERE id_book_invoice = @inv);

-- penjaga 1: seluruh isi SJ memang ditagih di invoice ini
-- penjaga 2: catatan di BPPB memang masih kurang
SET @boleh = (@qty_sj = @qty_det AND @qty_inv < @qty_det);


-- =====================================================================
-- BAGIAN 2 - SIMPAN DULU NILAI LAMANYA
-- =====================================================================
CREATE TABLE IF NOT EXISTS bppb_bak_qty_invoice_20261207 (
    id                       BIGINT      NOT NULL,
    id_invoice_ar            INT         NULL,
    no_invoice               VARCHAR(100) NULL,
    qty                      DOUBLE      NULL,
    qty_invoice_lama         DOUBLE      NULL,
    total_invoice_lama       DOUBLE      NULL,
    total_other_invoice_lama DOUBLE      NULL,
    disimpan_pada            DATETIME    NULL,
    PRIMARY KEY (id)
);

-- Baris yang sudah ada di sana TIDAK ditimpa, jadi isinya tetap keadaan
-- paling asli walau migrate ini dijalankan berkali-kali.
INSERT INTO bppb_bak_qty_invoice_20261207
    (id, id_invoice_ar, no_invoice, qty, qty_invoice_lama,
     total_invoice_lama, total_other_invoice_lama, disimpan_pada)
SELECT b.id, b.id_invoice_ar, a.no_invoice, b.qty, b.qty_invoice,
       b.total_invoice, b.total_other_invoice, NOW()
  FROM bppb b
  LEFT JOIN tbl_book_invoice a ON a.id = b.id_invoice_ar
  LEFT JOIN bppb_bak_qty_invoice_20261207 k ON k.id = b.id
 WHERE b.id_invoice_ar = @inv
   AND b.qty_invoice < b.qty
   AND b.price_invoice IS NOT NULL
   AND k.id IS NULL
   AND @boleh;


-- =====================================================================
-- BAGIAN 3 - BARU DIPERBAIKI
-- =====================================================================
UPDATE bppb b
   SET b.qty_invoice   = b.qty,
       b.total_invoice = ROUND(b.qty * b.price_invoice, 4)
 WHERE b.id_invoice_ar = @inv
   AND b.qty_invoice   < b.qty
   AND b.price_invoice IS NOT NULL
   AND @boleh;


-- =====================================================================
-- BAGIAN 4 - HASILNYA
--
-- sisa_selisih harus 0,00 dan qty_invoice_di_bppb harus sama dengan
-- qty_di_invoice. nilai_di_invoice_pot ikut ditampilkan sebagai
-- pembanding - angka itu TIDAK disentuh migrate ini.
-- =====================================================================
SELECT  a.no_invoice, a.status,
        i.qty_detail                            AS qty_di_invoice,
        g.qty_inv                               AS qty_invoice_di_bppb,
        ROUND(i.nilai_detail, 2)                AS nilai_di_invoice,
        ROUND(g.nilai_bppb, 2)                  AS nilai_di_bppb,
        ROUND(p.total, 2)                       AS nilai_di_invoice_pot,
        ROUND(i.nilai_detail - g.nilai_bppb, 2) AS sisa_selisih
FROM tbl_book_invoice a
LEFT JOIN (SELECT d.id_book_invoice, SUM(d.qty) qty_detail,
                  SUM(d.total_price) nilai_detail
             FROM tbl_invoice_detail d
            WHERE d.id_book_invoice = @inv
            GROUP BY d.id_book_invoice) i ON i.id_book_invoice = a.id
LEFT JOIN (SELECT x.id_invoice_ar, SUM(x.qty_invoice) qty_inv,
                  SUM(x.total_invoice) nilai_bppb
             FROM bppb x
            WHERE x.id_invoice_ar = @inv
            GROUP BY x.id_invoice_ar) g ON g.id_invoice_ar = a.id
LEFT JOIN tbl_invoice_pot p ON p.id_book_invoice = a.id
WHERE a.id = @inv;
