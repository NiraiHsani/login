-- ============================================
-- SILOGIN: Rename kolom user_id di semua tabel
-- ============================================

ALTER TABLE master_bahan CHANGE created_by user_id BIGINT UNSIGNED DEFAULT NULL;
ALTER TABLE penerimaan CHANGE dibuat_oleh user_id BIGINT UNSIGNED DEFAULT NULL;
ALTER TABLE penggunaan CHANGE dicatat_oleh user_id BIGINT UNSIGNED DEFAULT NULL;
ALTER TABLE rencana CHANGE dibuat_oleh user_id BIGINT UNSIGNED DEFAULT NULL;
ALTER TABLE retur CHANGE dibuat_oleh user_id BIGINT UNSIGNED DEFAULT NULL;
