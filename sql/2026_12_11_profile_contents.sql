-- =====================================================================
-- PT PEMA - Update database production
-- Tanggal : 11 Desember 2026
-- Tabel   : profile_contents (Admin > Profil Perusahaan)
--
-- Menyamakan struktur tabel production dengan lokal. Kolom yang dicek:
--   image_left       VARCHAR(255)  foto Stakeholder
--   person_name      VARCHAR(255)  nama orang pada foto Stakeholder
--   person_position  VARCHAR(255)  jabatan orang pada foto Stakeholder
--   home_quote       TEXT          kutipan Direktur di Beranda (Sambutan)
--   deleted_at       TIMESTAMP     soft delete
--
-- Hanya mengubah STRUKTUR. Isi data profil yang sudah ada TIDAK diubah.
-- Sudah mencakup isi file 2026_12_10_home_quote_sambutan.sql.
--
-- Cara pakai: buka phpMyAdmin production > pilih database > tab SQL >
--             tempel seluruh isi file ini > Go / Kirim.
-- Aman dijalankan lebih dari sekali (tiap kolom dicek dulu).
-- =====================================================================

-- 1) image_left
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'image_left');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `image_left` VARCHAR(255) NULL DEFAULT NULL AFTER `image`',
    'SELECT ''image_left sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) person_name
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'person_name');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `person_name` VARCHAR(255) NULL DEFAULT NULL AFTER `image_left`',
    'SELECT ''person_name sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3) person_position
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'person_position');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `person_position` VARCHAR(255) NULL DEFAULT NULL AFTER `person_name`',
    'SELECT ''person_position sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 4) home_quote
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'home_quote');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `home_quote` TEXT NULL DEFAULT NULL AFTER `additional_info`',
    'SELECT ''home_quote sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 5) deleted_at (soft delete)
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'profile_contents' AND COLUMN_NAME = 'deleted_at');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL',
    'SELECT ''deleted_at sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 6) Catat migration agar `php artisan migrate` tidak menjalankannya lagi
--    (migration soft delete tidak dicatat karena juga mengubah tabel lain)
SET @batch := COALESCE((SELECT MAX(batch) FROM `migrations`), 0) + 1;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_08_10_144508_add_image_left_to_profile_contents_table', @batch FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_08_10_144508_add_image_left_to_profile_contents_table');

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_24_000001_add_person_to_profile_contents_table', @batch FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_24_000001_add_person_to_profile_contents_table');

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_10_000001_add_home_quote_to_profile_contents_table', @batch FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_10_000001_add_home_quote_to_profile_contents_table');

-- 7) Cek hasil (harus muncul 5 baris)
SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME   = 'profile_contents'
  AND COLUMN_NAME IN ('image_left', 'person_name', 'person_position', 'home_quote', 'deleted_at')
ORDER BY ORDINAL_POSITION;

-- ---------------------------------------------------------------------
-- (Opsional) Isi kutipan Beranda awal sama dengan teks bawaan.
-- Hapus tanda "-- " di depan 3 baris berikut bila ingin dijalankan.
-- ---------------------------------------------------------------------
-- UPDATE `profile_contents`
-- SET `home_quote` = 'PT PEMA hadir sebagai Badan Usaha Milik Aceh (BUMA) dengan kepemilikan saham penuh oleh Pemerintah Aceh. Sejak resmi berdiri pada 05 April 2019, PT PEMA mengemban mandat strategis untuk mengoptimalkan potensi dan sumber daya daerah.'
-- WHERE `type` = 'sambutan' AND (`home_quote` IS NULL OR `home_quote` = '');
