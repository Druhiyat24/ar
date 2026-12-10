-- =============================================================================
-- Koreksi jurnal penjualan greige knitting - invoice November 2026
-- =============================================================================
--
-- MASALAH
-- 6 invoice NAK bulan November yang surat jalannya GG/OUT (penjualan kain
-- GREIGE) terlanjur dijurnal ke 4.16.01 PENJUALAN KAIN MATANG LOKAL PIHAK
-- BERELASI - A GRADE. Seharusnya 4.14.01 PENJUALAN KAIN GREIGE LOKAL PIHAK
-- BERELASI - A GRADE.
--
-- Sebabnya mapping di mastercoa_v2 (inv_type = 'NAK_credit') cuma punya kunci
-- shipp_tipe / so_tipe / cus_ctg / grade - tidak ada kunci jenis kain. Jadi
-- Local + FOB + Pihak Berelasi + grade A selalu jatuh ke 4.16.01, baik SJ-nya
-- GG/OUT (greige) maupun OFC/OUT (matang).
--
-- Berkas ini HANYA merapikan 6 baris jurnal November. Perbaikan akar
-- masalahnya (menambah dimensi jenis kain ke mapping) ada di berkas migrate
-- terpisah + perubahan kode AR.
--
-- PRESEDEN
-- 7 invoice Oktober dengan masalah yang sama (0175, 0176, 0177, 0344, 0348,
-- 0349, 0350 /L/NAK/1026, total 412.079.472,88) sudah pernah dikoreksi dengan
-- cara yang sama antara 2 dan 18 November 2026 - terlihat dari snapshot
-- fs_saldo_tb: tanggal 2 Nov nilai itu masih di 4.16.01, tanggal 18 Nov sudah
-- pindah ke 4.14.01.
--
-- CATATAN PENTING soal sb_list_journal
-- Waktu invoice di-approve, AR menulis jurnalnya ke DUA tabel:
-- tbl_list_journal dan sb_list_journal. Koreksi Oktober dulu HANYA menyentuh
-- tbl_list_journal - sampai sekarang sb_list_journal masih mencatat ketujuh
-- invoice Oktober itu di 4.16.01.
--
-- Trial Balance / Financial Statement membaca tbl_list_journal, jadi BAGIAN 1
-- sudah cukup untuk laporan keuangan. BAGIAN 2 (sb_list_journal) disediakan
-- kalau memang kedua buku mau disamakan - dan kalau BAGIAN 2 dipakai,
-- sebaiknya BAGIAN 3 (sb_list_journal untuk Oktober) ikut dijalankan supaya
-- Oktober dan November konsisten.
--
-- Jalankan di: signalbit_erp
-- Dibuat     : 2026-12-10
-- =============================================================================


-- -----------------------------------------------------------------------------
-- LANGKAH 0 - lihat dulu barisnya sebelum diubah (harus keluar 6 baris)
-- -----------------------------------------------------------------------------
SELECT id, no_journal, tgl_journal, no_coa, nama_coa, credit, status
  FROM tbl_list_journal
 WHERE no_journal IN ('0081/L/NAK/1126','0082/L/NAK/1126','0083/L/NAK/1126',
                      '0084/L/NAK/1126','0447/L/NAK/1126','0448/L/NAK/1126')
   AND no_coa = '4.16.01'
 ORDER BY no_journal;


-- -----------------------------------------------------------------------------
-- BAGIAN 1 - tbl_list_journal (WAJIB - ini yang dibaca Trial Balance & FS)
-- -----------------------------------------------------------------------------
START TRANSACTION;

UPDATE tbl_list_journal
   SET no_coa   = '4.14.01',
       nama_coa = 'PENJUALAN KAIN GREIGE LOKAL PIHAK BERELASI - A GRADE'
 WHERE no_journal IN ('0081/L/NAK/1126','0082/L/NAK/1126','0083/L/NAK/1126',
                      '0084/L/NAK/1126','0447/L/NAK/1126','0448/L/NAK/1126')
   AND no_coa = '4.16.01';
-- harus kena TEPAT 6 baris. Kalau bukan 6, ROLLBACK dan cek dulu.

COMMIT;
-- kalau jumlahnya tidak 6, ganti baris di atas jadi: ROLLBACK;


-- -----------------------------------------------------------------------------
-- BAGIAN 2 - sb_list_journal untuk November (OPSIONAL, lihat catatan di atas)
--            MyISAM, jadi tidak ikut transaksi - tidak bisa di-rollback.
-- -----------------------------------------------------------------------------
-- UPDATE sb_list_journal
--    SET no_coa   = '4.14.01',
--        nama_coa = 'PENJUALAN KAIN GREIGE LOKAL PIHAK BERELASI - A GRADE'
--  WHERE no_journal IN ('0081/L/NAK/1126','0082/L/NAK/1126','0083/L/NAK/1126',
--                       '0084/L/NAK/1126','0447/L/NAK/1126','0448/L/NAK/1126')
--    AND no_coa = '4.16.01';
-- -- harus kena 6 baris


-- -----------------------------------------------------------------------------
-- BAGIAN 3 - sb_list_journal untuk Oktober (OPSIONAL, hanya kalau BAGIAN 2
--            dijalankan - menyusulkan koreksi Oktober yang dulu terlewat)
-- -----------------------------------------------------------------------------
-- UPDATE sb_list_journal
--    SET no_coa   = '4.14.01',
--        nama_coa = 'PENJUALAN KAIN GREIGE LOKAL PIHAK BERELASI - A GRADE'
--  WHERE no_journal IN ('0175/L/NAK/1026','0176/L/NAK/1026','0177/L/NAK/1026',
--                       '0344/L/NAK/1026','0348/L/NAK/1026','0349/L/NAK/1026',
--                       '0350/L/NAK/1026')
--    AND no_coa = '4.16.01';
-- -- harus kena 7 baris


-- -----------------------------------------------------------------------------
-- LANGKAH AKHIR - periksa hasilnya
-- -----------------------------------------------------------------------------
-- 4.16.01 harus sudah 0 baris, 4.14.01 jadi 13 baris / 716.201.825,12
SELECT no_coa, COUNT(*) jml_baris, SUM(credit) total_credit
  FROM tbl_list_journal
 WHERE no_coa IN ('4.14.01','4.16.01')
 GROUP BY no_coa;
