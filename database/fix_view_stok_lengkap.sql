CREATE OR REPLACE VIEW `view_stok_lengkap` AS
SELECT
    `mb`.`master_bahan_id` AS `master_bahan_id`,
    `mb`.`nama_bahan` AS `nama_bahan`,
    `mb`.`stok_min_persen` AS `stok_min_persen`,
    (COALESCE(`p`.`total_masuk`, 0) - COALESCE(`u`.`total_keluar`, 0)) AS `stok_akhir`
FROM
    `master_bahan` `mb`
LEFT JOIN (
    SELECT
        `penerimaan_detail`.`master_bahan_id` AS `master_bahan_id`,
        SUM(`penerimaan_detail`.`jumlah_baik`) AS `total_masuk`
    FROM `penerimaan_detail`
    GROUP BY `penerimaan_detail`.`master_bahan_id`
) `p` ON (`p`.`master_bahan_id` = `mb`.`master_bahan_id`)
LEFT JOIN (
    SELECT
        `penggunaan_detail`.`master_bahan_id` AS `master_bahan_id`,
        SUM(`penggunaan_detail`.`jumlah_digunakan`) AS `total_keluar`
    FROM `penggunaan_detail`
    WHERE (`penggunaan_detail`.`is_inherited` = 0)
    GROUP BY `penggunaan_detail`.`master_bahan_id`
) `u` ON (`u`.`master_bahan_id` = `mb`.`master_bahan_id`);
