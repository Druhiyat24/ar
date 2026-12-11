-- ============================================================================
-- Supporting document Debit Note: tandai ASAL berkasnya
-- ============================================================================
-- Dijalankan MANUAL di database produksi (signalbit_erp).
--
-- LATAR BELAKANG
-- Lampiran Debit Note sampai sekarang cuma bisa diunggah tangan satu per satu
-- lewat layar Create DN, padahal dua sumber barisnya SUDAH punya lampiran
-- sendiri:
--
--   Request DN  req_dn_dok   berkas di  <ap>/module/AP/file_pdf/
--   Memo        memo_file    berkas di  <erp>/pages/shp/upload/
--
-- Mulai sekarang AR menyalin berkas itu ke folder uploads/debitnote/ miliknya
-- sendiri begitu DN tersimpan (lihat Arnag::tarik_dn_doc). Yang disalin
-- BERKAS FISIKNYA, bukan tautan - kalau berkas di AP/ERP dihapus atau
-- foldernya dibersihkan, lampiran DN-nya tetap utuh.
--
-- Tiga kolom di bawah mencatat dari mana satu baris lampiran berasal. Gunanya
-- dua: (1) berkas yang sama tidak tersalin dua kali kalau penarikannya diulang,
-- dan (2) kelihatan mana lampiran yang ditarik otomatis dan mana yang memang
-- diunggah orang.
--
--   sumber      'REQDN' / 'MEMO'. KOSONG (NULL) = unggahan manual seperti
--               selama ini - itu sebabnya kolomnya boleh NULL dan tidak
--               diisi mundur untuk 9 baris yang sudah ada.
--   sumber_ref  nomornya, supaya terbaca orang: no_req atau nm_memo.
--   sumber_id   req_dn_dok.id atau memo_file.id - INI kunci anti-dobelnya.
--
-- Indeksnya (id_dn, sumber, sumber_id) dipakai pengecekan "sudah pernah
-- ditarik belum" tiap kali DN disimpan.
--
-- AMAN DIJALANKAN DULUAN sebelum kodenya naik: kolom baru yang tidak ada yang
-- membaca tidak mengubah perilaku apa pun. Urutannya memang HARUS begitu -
-- kodenya yang menulis kolom ini.
-- ============================================================================

ALTER TABLE tbl_debitnote_doc
    ADD COLUMN IF NOT EXISTS sumber     VARCHAR(20)  NULL DEFAULT NULL AFTER uploaded_at,
    ADD COLUMN IF NOT EXISTS sumber_ref VARCHAR(120) NULL DEFAULT NULL AFTER sumber,
    ADD COLUMN IF NOT EXISTS sumber_id  VARCHAR(50)  NULL DEFAULT NULL AFTER sumber_ref;

-- MariaDB tidak punya "ADD INDEX IF NOT EXISTS" di semua versi, jadi dicek dulu.
SET @ada := (
    SELECT COUNT(*) FROM information_schema.statistics
     WHERE table_schema = DATABASE()
       AND table_name   = 'tbl_debitnote_doc'
       AND index_name   = 'idx_dn_doc_sumber'
);
SET @sql := IF(@ada > 0,
    'SELECT ''indeks idx_dn_doc_sumber sudah ada, dilewati'' AS catatan',
    'ALTER TABLE tbl_debitnote_doc ADD INDEX idx_dn_doc_sumber (id_dn, sumber, sumber_id)');
PREPARE j FROM @sql;
EXECUTE j;
DEALLOCATE PREPARE j;

-- ---------------------------------------------------------------------------
-- PEMERIKSAAN - ketiga kolom harus muncul, dan baris lama harus tetap NULL
-- ---------------------------------------------------------------------------
SELECT column_name, column_type, is_nullable
  FROM information_schema.columns
 WHERE table_schema = DATABASE()
   AND table_name   = 'tbl_debitnote_doc'
   AND column_name IN ('sumber', 'sumber_ref', 'sumber_id')
 ORDER BY ordinal_position;

SELECT COUNT(*) AS total_lampiran,
       SUM(sumber IS NULL) AS unggahan_manual,
       SUM(sumber IS NOT NULL) AS ditarik_otomatis
  FROM tbl_debitnote_doc;
