-- Performance Indexes - jalankan di phpMyAdmin / MySQL
-- Database: login

-- Rencana: status + created_at (dashboard queries)
CREATE INDEX idx_rencana_status_created ON rencana(status, created_at);
CREATE INDEX idx_rencana_approved_at ON rencana(approved_at);

-- Penerimaan: status + created_at, tanggal_penerimaan
CREATE INDEX idx_penerimaan_status_created ON penerimaan(status, created_at);
CREATE INDEX idx_penerimaan_tanggal ON penerimaan(tanggal_penerimaan);

-- Penggunaan: status + created_at, jenis_penggunaan, completed_at
CREATE INDEX idx_penggunaan_status_created ON penggunaan(status, created_at);
CREATE INDEX idx_penggunaan_jenis ON penggunaan(jenis_penggunaan);
CREATE INDEX idx_penggunaan_completed_at ON penggunaan(completed_at);

-- Penggunaan Detail: is_inherited + master_bahan_id (jejak bahan filter)
CREATE INDEX idx_penggunaan_detail_inherited_bahan ON penggunaan_detail(is_inherited, master_bahan_id);

-- Notifikasi: role_target + sudah_dibaca + created_at (inbox query)
CREATE INDEX idx_notifikasi_role_read ON notifikasi(role_target, sudah_dibaca, created_at);

-- Master Bahan: is_active + kategori (stok & dashboard filter)
CREATE INDEX idx_master_bahan_active_kategori ON master_bahan(is_active, kategori);
