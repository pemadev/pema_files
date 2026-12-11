-- =====================================================================
-- PT PEMA - Update database production
-- Tanggal : 10 Desember 2026
-- Fitur   : Kutipan Direktur Utama di Beranda (Admin > Profil > Sambutan)
-- Tabel   : profile_contents  -> kolom baru `home_quote`
--
-- Cara pakai: buka phpMyAdmin production > pilih database > tab SQL >
--             tempel seluruh isi file ini > Go / Kirim.
-- Aman dijalankan lebih dari sekali (dicek dulu sebelum menambah).
-- =====================================================================

-- 1) Tambah kolom home_quote (hanya bila belum ada)
SET @ada := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'profile_contents'
      AND COLUMN_NAME  = 'home_quote'
);
SET @sql := IF(@ada = 0,
    'ALTER TABLE `profile_contents` ADD COLUMN `home_quote` TEXT NULL DEFAULT NULL AFTER `additional_info`',
    'SELECT ''Kolom home_quote sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2) Catat migration agar `php artisan migrate` tidak menjalankannya lagi
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_10_000001_add_home_quote_to_profile_contents_table',
       COALESCE((SELECT MAX(m.batch) FROM `migrations` m), 0) + 1
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_10_000001_add_home_quote_to_profile_contents_table'
);

-- 3) Cek hasil (harus muncul 1 baris: home_quote | text | YES)
SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME   = 'profile_contents'
  AND COLUMN_NAME  = 'home_quote';

-- ---------------------------------------------------------------------
-- (Opsional) Isi kutipan awal sama dengan teks bawaan beranda.
-- Hapus tanda "-- " di depan 3 baris berikut bila ingin dijalankan.
-- ---------------------------------------------------------------------
-- UPDATE `profile_contents`
-- SET `home_quote` = 'PT PEMA hadir sebagai Badan Usaha Milik Aceh (BUMA) dengan kepemilikan saham penuh oleh Pemerintah Aceh. Sejak resmi berdiri pada 05 April 2019, PT PEMA mengemban mandat strategis untuk mengoptimalkan potensi dan sumber daya daerah.'
-- WHERE `type` = 'sambutan' AND (`home_quote` IS NULL OR `home_quote` = '');
