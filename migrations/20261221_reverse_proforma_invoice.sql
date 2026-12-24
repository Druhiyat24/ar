-- ============================================================================
-- Reverse Document: tambah jenis dokumen "Proforma Invoice"
-- ============================================================================
-- Dijalankan MANUAL di database produksi (signalbit_erp).
--
-- LATAR BELAKANG
-- Layar /arnag/reverse_document sampai sekarang cuma melayani empat jenis
-- dokumen: Invoice (INV), Invoice Manual (INM), Kwitansi (KWT) dan Debit Note
-- (DBN). Daftar jenisnya TIDAK ditulis di kode - dibaca dari tbl_pilihan_ar
-- (lihat Model_nag::get_pilihan_reverse), jadi menambah jenis baru selalu
-- berarti menambah satu baris di tabel ini.
--
-- Proforma Invoice yang sudah FIRST/SECOND APPROVED tidak bisa dibatalkan lagi
-- dari layar List Proforma Invoice - di situ yang boleh cuma yang masih POST.
-- Satu-satunya jalan membatalkan persetujuannya adalah Reverse Document, dan
-- itu yang dibuka oleh baris ini.
--
--   kode_pilihan  'PRI'  dipakai dua tempat:
--                 - jadi potongan tengah nomor reversenya (RVS/PRI/1226/00001),
--                   lihat updateReversePrefix() di templates/footer.php
--                 - dikirim ke cari_data_doc_reverse() sebagai penanda cabang
--                   mana yang harus dijalankan
--   nama_pilihan  'Proforma Invoice'  yang tampil di layar DAN yang disimpan
--                 ke tbl_reverse_h.type_doc - jadi tulisannya harus persis
--                 sama dengan yang ada di prefixMap footer.php.
--
-- AMAN DIJALANKAN DULUAN sebelum kodenya naik: tanpa cabang PRI di model,
-- pilihannya cuma akan menghasilkan daftar dokumen kosong - tidak ada yang
-- rusak. Sebaliknya juga aman: kode yang sudah naik tanpa baris ini cuma
-- berarti pilihannya belum muncul di layar.
--
-- BISA DIULANG: baris yang sudah ada tidak digandakan.
-- ============================================================================

INSERT INTO tbl_pilihan_ar (kode_pilihan, nama_pilihan, ctg_pilihan, status)
SELECT 'PRI', 'Proforma Invoice', 'reverse', 'Y'
  FROM DUAL
 WHERE NOT EXISTS (
       SELECT 1 FROM tbl_pilihan_ar
        WHERE ctg_pilihan = 'reverse'
          AND (kode_pilihan = 'PRI' OR nama_pilihan = 'Proforma Invoice')
 );

-- ---------------------------------------------------------------------------
-- PEMERIKSAAN - harus muncul 5 baris, salah satunya PRI / Proforma Invoice
-- ---------------------------------------------------------------------------
SELECT id, kode_pilihan, nama_pilihan, status
  FROM tbl_pilihan_ar
 WHERE ctg_pilihan = 'reverse'
 ORDER BY id;
