-- 20261203b - History Projection Report: simpan nilai kolom hariannya.
--
-- Kolom tanggal di Projection Report dihitung DUA aturan di SQL-nya:
--   1. jatuh tempo invoicenya (duedate_update) persis di tanggal itu -
--      nilai tagihan yang diproyeksikan masuk, dan
--   2. jatuh temponya DI LUAR periode - yang dipakai alokasi yang
--      BENAR-BENAR diterima di tanggal itu (tbl_alokasi).
--
-- tbl_history_projection_det tidak pernah menyimpan angka hariannya; waktu
-- dokumennya dibuka, tampilan history menghitung ulang dari duedate_update
-- saja. Aturan 2 tidak ada di situ - sumbernya tbl_alokasi, bukan baris
-- proyeksinya - jadi bagian itu lenyap:
--
--   PR/1226/00001   laporan            dokumen tersimpan
--   1 Des 2026      8.204.417.287,50   kosong
--   2 Des 2026        423.879.885,63   415.602.957,63  (kurang 8.276.928,00)
--
-- Kolom ini menyimpan potret angkanya waktu dokumennya dibuat, bentuknya
-- JSON {"2026-12-01":8204417287.5, ...} dan yang nol tidak ikut ditulis -
-- sama caranya dengan doc_type & bank_acc yang juga disalin, bukan dibaca
-- ulang. Dokumen LAMA kolomnya kosong dan tetap ditampilkan dengan cara
-- lama, jadi tidak ada yang berubah mendadak.
--
-- Aman dijalankan ulang: kalau kolomnya sudah ada, tidak ada yang diubah.

SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME   = 'tbl_history_projection_det'
                AND COLUMN_NAME  = 'data_harian');

SET @sql := IF(@ada = 0,
    'ALTER TABLE tbl_history_projection_det ADD COLUMN data_harian TEXT NULL AFTER collection_amount',
    'SELECT ''kolom data_harian sudah ada - tidak ada yang diubah'' AS catatan');

PREPARE p FROM @sql;
EXECUTE p;
DEALLOCATE PREPARE p;
