-- =====================================================================
-- PT PEMA - Update database production
-- Tanggal : 11 Desember 2026
-- Fitur   : Foto profil (avatar) pengguna admin
-- Tabel   : users  -> kolom baru `avatar` (path file di storage/avatars/)
--
-- Hanya mengubah STRUKTUR tabel. Data akun / password / login TIDAK diubah.
--
-- Cara pakai: buka phpMyAdmin production > pilih database > tab SQL >
--             tempel seluruh isi file ini > Go / Kirim.
-- Aman dijalankan lebih dari sekali (dicek dulu sebelum menambah).
-- =====================================================================

-- 1) Tambah kolom avatar (hanya bila belum ada)
SET @ada := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'users'
      AND COLUMN_NAME  = 'avatar'
);
SET @sql := IF(@ada = 0,
    'ALTER TABLE `users` ADD COLUMN `avatar` VARCHAR(255) NULL DEFAULT NULL AFTER `email`',
    'SELECT ''Kolom avatar sudah ada, dilewati'' AS info');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2) Catat migration agar `php artisan migrate` tidak menjalankannya lagi
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_23_000001_add_avatar_to_users_table',
       COALESCE((SELECT MAX(m.batch) FROM `migrations` m), 0) + 1
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_11_23_000001_add_avatar_to_users_table'
);

-- 3) Cek hasil (harus muncul 1 baris: avatar | varchar | YES)
SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME   = 'users'
  AND COLUMN_NAME  = 'avatar';
