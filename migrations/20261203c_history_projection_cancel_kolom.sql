-- 20261203c - Tombol Cancel di History Projection Report: rapikan tabel
-- arsipnya (tbl_history_projection_*_cancel).
--
-- MASALAHNYA
-- Model_report::cancel_history_projection_report() menyalin dokumennya ke
-- tabel _cancel dulu dengan "INSERT IGNORE ... SELECT *". Tabel _cancel itu
-- dibuat SEKALI saja (CREATE TABLE IF NOT EXISTS ... LIKE ...), jadi kolom
-- yang menyusul ditambahkan ke tabel aslinya tidak pernah ikut ke sana:
--
--   tbl_history_projection_det         22 kolom (+ data_harian = 23)
--   tbl_history_projection_det_cancel  20 kolom  <- doc_type & bank_acc
--                                                   tidak ada
--
-- Begitu jumlah kolomnya beda, MySQL menolak seluruh perintahnya:
--   ERROR 1136 (21S01) Column count doesn't match value count at row 1
-- dan INSERT IGNORE pun tidak menolong - itu salah di perintahnya, bukan di
-- barisnya. Hasilnya tombol Cancel berhenti di pesan "Terjadi kesalahan
-- saat menghapus". Kabar baiknya: INSERT-nya mentok sebelum DELETE, jadi
-- tidak ada dokumen yang terhapus setengah.
--
-- Kodenya sudah diperbaiki - kolomnya sekarang disebut satu per satu
-- sebatas yang ada di kedua tabel - jadi tombolnya hidup walau migrate ini
-- belum dijalankan. Migrate ini dua urusan lain:
--
--   1. Menyamakan kolom tabel arsip dengan tabel aslinya, supaya dokumen
--      yang dibuang tersalin UTUH (termasuk doc_type, bank_acc dan
--      data_harian). Kolomnya ditambahkan di belakang; urutannya tidak
--      penting karena kodenya menyebut nama kolom.
--
--   2. Melonggarkan kunci unik doc_number di tbl_history_projection_h_cancel
--      jadi index biasa. Nomor PR/MMYY/NNNNN dulu dihitung dari
--      tbl_history_projection_h saja, jadi nomor yang pernah dibuang
--      TERPAKAI LAGI - di data yang ada sekarang mis. PR/0626/00001,
--      PR/0626/00003 dan PR/0626/00004 ada di tabel asli DAN di arsip.
--      Dengan kunci unik, dokumen bernomor begitu tidak akan pernah bisa
--      di-cancel. Penghitung nomornya juga sudah diperbaiki di kode (arsip
--      ikut dihitung), jadi mulai sekarang nomornya tidak berulang lagi.
--
-- Aman dijalankan ulang: yang sudah beres dilewati.

SET SESSION group_concat_max_len = 16384;


-- =====================================================================
-- 1. Samakan kolom arsip dengan tabel aslinya
-- =====================================================================

-- 1a. tbl_history_projection_det_cancel
SET @ada := (SELECT COUNT(*) FROM information_schema.TABLES
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME   = 'tbl_history_projection_det_cancel');

SET @sql := IF(@ada = 0, NULL, (
    SELECT CONCAT('ALTER TABLE tbl_history_projection_det_cancel ',
                  GROUP_CONCAT(CONCAT('ADD COLUMN `', s.COLUMN_NAME, '` ', s.COLUMN_TYPE,
                                      IF(s.IS_NULLABLE = 'YES', ' NULL', ' NOT NULL'))
                               ORDER BY s.ORDINAL_POSITION SEPARATOR ', '))
      FROM information_schema.COLUMNS s
     WHERE s.TABLE_SCHEMA = DATABASE()
       AND s.TABLE_NAME   = 'tbl_history_projection_det'
       AND NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS c
                        WHERE c.TABLE_SCHEMA = DATABASE()
                          AND c.TABLE_NAME   = 'tbl_history_projection_det_cancel'
                          AND c.COLUMN_NAME  = s.COLUMN_NAME)
));

SET @sql := IFNULL(@sql,
    'SELECT ''det_cancel: kolomnya sudah sama - tidak ada yang diubah'' AS catatan');
PREPARE p FROM @sql; EXECUTE p; DEALLOCATE PREPARE p;


-- 1b. tbl_history_projection_h_cancel
SET @ada := (SELECT COUNT(*) FROM information_schema.TABLES
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME   = 'tbl_history_projection_h_cancel');

SET @sql := IF(@ada = 0, NULL, (
    SELECT CONCAT('ALTER TABLE tbl_history_projection_h_cancel ',
                  GROUP_CONCAT(CONCAT('ADD COLUMN `', s.COLUMN_NAME, '` ', s.COLUMN_TYPE,
                                      IF(s.IS_NULLABLE = 'YES', ' NULL', ' NOT NULL'))
                               ORDER BY s.ORDINAL_POSITION SEPARATOR ', '))
      FROM information_schema.COLUMNS s
     WHERE s.TABLE_SCHEMA = DATABASE()
       AND s.TABLE_NAME   = 'tbl_history_projection_h'
       AND NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS c
                        WHERE c.TABLE_SCHEMA = DATABASE()
                          AND c.TABLE_NAME   = 'tbl_history_projection_h_cancel'
                          AND c.COLUMN_NAME  = s.COLUMN_NAME)
));

SET @sql := IFNULL(@sql,
    'SELECT ''h_cancel: kolomnya sudah sama - tidak ada yang diubah'' AS catatan');
PREPARE p FROM @sql; EXECUTE p; DEALLOCATE PREPARE p;


-- =====================================================================
-- 2. doc_number di arsip header: kunci unik -> index biasa
-- =====================================================================
SET @unik := (SELECT COUNT(*) FROM information_schema.STATISTICS
               WHERE TABLE_SCHEMA = DATABASE()
                 AND TABLE_NAME   = 'tbl_history_projection_h_cancel'
                 AND INDEX_NAME   = 'doc_number'
                 AND NON_UNIQUE   = 0);

SET @sql := IF(@unik > 0,
    'ALTER TABLE tbl_history_projection_h_cancel
        DROP INDEX doc_number, ADD INDEX doc_number (doc_number)',
    'SELECT ''h_cancel: doc_number sudah bukan kunci unik - tidak ada yang diubah'' AS catatan');
PREPARE p FROM @sql; EXECUTE p; DEALLOCATE PREPARE p;


-- =====================================================================
-- 3. Hasilnya
-- =====================================================================
SELECT TABLE_NAME, COUNT(*) AS jumlah_kolom
  FROM information_schema.COLUMNS
 WHERE TABLE_SCHEMA = DATABASE()
   AND TABLE_NAME IN ('tbl_history_projection_det', 'tbl_history_projection_det_cancel',
                      'tbl_history_projection_h',   'tbl_history_projection_h_cancel')
 GROUP BY TABLE_NAME
 ORDER BY TABLE_NAME;
