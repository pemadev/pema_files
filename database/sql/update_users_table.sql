-- =====================================================================
-- Update tabel `users` (login admin) - database PRODUCTION website PT PEMA
-- Perubahan: tambah kolom `avatar` (foto profil admin, path di storage/app/public/avatars)
--
-- Aman dijalankan berulang kali: kolom hanya ditambah kalau belum ada.
-- Jalankan di phpMyAdmin (tab SQL) pada database website (bukan database PPID).
-- Disarankan Export / backup tabel `users` dulu.
-- =====================================================================

-- 1) Tambah kolom avatar setelah kolom email
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'avatar');
SET @sql := IF(@ada = 0,
    'ALTER TABLE `users` ADD COLUMN `avatar` VARCHAR(255) NULL DEFAULT NULL AFTER `email`',
    'SELECT ''Kolom users.avatar sudah ada, tidak ada perubahan'' AS info');
PREPARE st FROM @sql; EXECUTE st; DEALLOCATE PREPARE st;

-- 2) Catat migration agar `php artisan migrate` tidak menjalankannya lagi
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_23_000001_add_avatar_to_users_table', IFNULL(MAX(`batch`), 0) + 1 FROM `migrations`
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_23_000001_add_avatar_to_users_table');

-- 3) Cek hasil: struktur akhir tabel users
SHOW COLUMNS FROM `users`;

-- ---------------------------------------------------------------------
-- Struktur akhir yang diharapkan (sama dengan database lokal):
--   id, name, email, avatar, email_verified_at, password,
--   remember_token, created_at, updated_at
-- ---------------------------------------------------------------------
