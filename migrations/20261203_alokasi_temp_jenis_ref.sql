-- 20261203 - Alokasi: simpan jenis dokumen barisnya (PI atau invoice).
--
-- Deret nomor Proforma Invoice dan deret nomor invoice jalan sendiri-
-- sendiri dan sama-sama mulai dari 0001 tiap bulan, jadi satu nomor -
-- mis. 0001/L/NAG/1126 - lazim dipakai dua dokumen yang tidak ada
-- hubungannya. Bahkan satu customer bisa punya dua-duanya sekaligus.
--
-- tbl_alokasi_temp cuma menyimpan nomornya, jadi begitu barisnya dipilih
-- bedanya hilang: baris invoice biasa ikut terbaca sebagai PI NON SO dan
-- COA-nya berubah jadi COA uang muka (2.40.01 UANG MUKA PENJUALAN LOKAL)
-- padahal mestinya piutang - jurnal alokasinya salah akun.
--
-- Kolom ini menyimpan pilihan layarnya apa adanya:
--   'PI'      - barisnya diambil dari daftar Proforma Invoice
--   'INVOICE' - barisnya invoice / DN / saldo awal
--   kosong    - baris lama, diperlakukan seperti sebelum ada kolom ini
--
-- tbl_alokasi_temp itu tabel kerja sementara - isinya dibuang tiap kali
-- layar Alokasi dipakai, jadi menambah kolom di sini tidak menyentuh data
-- transaksi mana pun. Aman dijalankan ulang: kalau kolomnya sudah ada,
-- tidak ada yang diubah.

SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
              WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME   = 'tbl_alokasi_temp'
                AND COLUMN_NAME  = 'jenis_ref');

SET @sql := IF(@ada = 0,
    'ALTER TABLE tbl_alokasi_temp ADD COLUMN jenis_ref VARCHAR(20) NULL AFTER ref_number',
    'SELECT ''kolom jenis_ref sudah ada - tidak ada yang diubah'' AS catatan');

PREPARE p FROM @sql;
EXECUTE p;
DEALLOCATE PREPARE p;
