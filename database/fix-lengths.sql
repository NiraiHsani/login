-- ============================================
-- SILOGIN: Perbaikan Length Kolom (Realistis)
-- ============================================

-- 1. master_bahan: nama_bahan 100 → 50
ALTER TABLE master_bahan MODIFY nama_bahan varchar(50) NOT NULL;

-- 2. penerimaan: nomor_nota 100 → 50, status 100 → 20
ALTER TABLE penerimaan MODIFY nomor_nota varchar(50) DEFAULT NULL;
ALTER TABLE penerimaan MODIFY status varchar(20) DEFAULT 'draft';
ALTER TABLE penerimaan MODIFY foto_nota TEXT DEFAULT NULL;

-- 3. penerimaan_detail: keterangan 150 → 100, foto_baik/rusak → TEXT (utk JSON array)
ALTER TABLE penerimaan_detail MODIFY keterangan varchar(100) DEFAULT NULL;
ALTER TABLE penerimaan_detail MODIFY foto_baik TEXT DEFAULT NULL;
ALTER TABLE penerimaan_detail MODIFY foto_rusak TEXT DEFAULT NULL;

-- 4. penggunaan_detail: keterangan 99 → 100 (fix ganjil)
ALTER TABLE penggunaan_detail MODIFY keterangan varchar(100) DEFAULT NULL;

-- 5. rencana: no_nota 100 → 50, catatan_approval 150 → 100
ALTER TABLE rencana MODIFY no_nota varchar(50) DEFAULT NULL;
ALTER TABLE rencana MODIFY catatan_approval varchar(100) DEFAULT NULL;

-- 6. notifikasi: judul 200 → 100
ALTER TABLE notifikasi MODIFY judul varchar(100) NOT NULL;

-- 7. supplier: nama_supplier 100 → 50, kontak 100 → 30, alamat 150 → 100
ALTER TABLE supplier MODIFY nama_supplier varchar(50) NOT NULL;
ALTER TABLE supplier MODIFY kontak varchar(30) DEFAULT NULL;
ALTER TABLE supplier MODIFY alamat varchar(100) DEFAULT NULL;

-- 8. users: nama 100 → 50, username 100 → 30
ALTER TABLE users MODIFY nama varchar(50) NOT NULL;
ALTER TABLE users MODIFY username varchar(30) NOT NULL;

-- 9. retur: alasan 150 → 100
ALTER TABLE retur MODIFY alasan varchar(100) DEFAULT NULL;

-- 10. Tambah kolom foto_timbangan (utk item 6 nanti)
ALTER TABLE penerimaan_detail ADD COLUMN foto_timbangan TEXT DEFAULT NULL AFTER foto_rusak;
