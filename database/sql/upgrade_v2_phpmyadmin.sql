-- ==========================================================================
-- SIPETA PA Gorontalo - Skrip Upgrade Database v2 (Khusus phpMyAdmin / MariaDB)
-- ==========================================================================
-- Cara pakai di cPanel -> phpMyAdmin:
--   1. Pilih database produksi (misal: pagoron1_sipeta).
--   2. WAJIB lakukan Export (Backup) database lama terlebih dahulu.
--   3. Buka tab "Import" (atau salin-tempel ke tab "SQL"), pilih file ini, lalu klik "Go / Kirim".
--
-- Aman & Non-Destruktif:
--   - Menggunakan CREATE TABLE IF NOT EXISTS dan INSERT IGNORE / NOT EXISTS (aman dijalankan ulang).
--   - TIDAK menghapus tabel lama; seluruh data historis tetap aman sebagai arsip.
--   - Memigrasikan otomatis seluruh tautan arsip lama ke tabel terpadu `laporan_tahun` & `laporan_dokumen`.
-- ==========================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- 1. Tabel Baru: api_tokens (Bearer Access Token REST API v1)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `api_tokens` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL DEFAULT 'api-client',
  `token_hash` char(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `user_id` (`user_id`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- 2. Tabel Baru: api_keys (Kunci Mitra X-API-Key, Hash SHA-256)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `api_keys` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `key_hash` char(64) NOT NULL,
  `key_prefix` varchar(16) NOT NULL,
  `rate_limit_per_min` int(5) UNSIGNED NOT NULL DEFAULT 300,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key_hash` (`key_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- 3. Tabel Baru Terpadu: laporan_tahun & laporan_dokumen (15 Kategori Laporan)
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `laporan_tahun` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_laporan` varchar(64) NOT NULL,
  `tahun` int(4) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_laporan_tahun_jenis_tahun` (`jenis_laporan`, `tahun`),
  KEY `idx_laporan_tahun_tahun` (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `laporan_dokumen` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_laporan_tahun` int(11) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `laporan` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_laporan_dokumen_tahun_id` (`id_laporan_tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------------------------
-- 4. Migrasi Otomatis Periode Tahun dari 12 Tabel Arsip Lama (Non-Destruktif)
-- --------------------------------------------------------------------------
INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'dipa', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `dipa` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'rkakl', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `rkakl` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'calk', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `calk` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'neraca', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `neraca` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'biaya-perkara', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `biaya_perkara` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'informasi-publik', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `informasi_publik` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'lhkpn', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `lhkpn` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'tahunan', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `tahunan` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'lkjip', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `lkjip` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'aset-inventaris', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `aset_inventaris` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'lhkasn', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `lhkasn` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

INSERT IGNORE INTO `laporan_tahun` (`jenis_laporan`, `tahun`, `created_at`, `updated_at`)
SELECT 'keuangan', CAST(`tahun` AS UNSIGNED), COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, `created_at`, NOW())
FROM `keuangan` WHERE CAST(`tahun` AS UNSIGNED) BETWEEN 2000 AND 2100;

-- --------------------------------------------------------------------------
-- 5. Migrasi Otomatis Seluruh Tautan Dokumen Lama ke `laporan_dokumen`
--    (Dengan konversi utf8mb4 agar aman terhadap tabel lama utf8mb3)
-- --------------------------------------------------------------------------

-- 5.1 DIPA
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `dipa_detail` d
INNER JOIN `dipa` p ON p.`id` = d.`id_dipa`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'dipa' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.2 RKA-KL
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('RKA-KL DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `rkakl_detail` d
INNER JOIN `rkakl` p ON p.`id` = d.`id_rkakl`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'rkakl' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('RKA-KL DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.3 CALK
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('CALK DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `calk_detail` d
INNER JOIN `calk` p ON p.`id` = d.`id_calk`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'calk' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('CALK DIPA ', TRIM(d.`dipa`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.4 Neraca Keuangan
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('Neraca DIPA ', TRIM(d.`dipa`), ' (', TRIM(d.`bulan`), ')') USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `neraca_detail` d
INNER JOIN `neraca` p ON p.`id` = d.`id_neraca`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'neraca' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('Neraca DIPA ', TRIM(d.`dipa`), ' (', TRIM(d.`bulan`), ')') USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.5 Biaya Perkara
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('Biaya Perkara Bulan ', TRIM(d.`bulan`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `biaya_perkara_detail` d
INNER JOIN `biaya_perkara` p ON p.`id` = d.`id_biaya_perkara`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'biaya-perkara' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('Biaya Perkara Bulan ', TRIM(d.`bulan`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.6 Informasi Publik (PPID)
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('Informasi Publik Bulan ', TRIM(d.`bulan`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `informasi_publik_detail` d
INNER JOIN `informasi_publik` p ON p.`id` = d.`id_informasi_publik`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'informasi-publik' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('Informasi Publik Bulan ', TRIM(d.`bulan`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.7 LHKPN
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CASE WHEN TRIM(COALESCE(d.`jabatan`, '')) <> '' THEN CONCAT(TRIM(d.`nama`), ' (', TRIM(d.`jabatan`), ')') ELSE TRIM(d.`nama`) END USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(d.`created_at`, NOW()), COALESCE(d.`updated_at`, d.`created_at`, NOW())
FROM `lhkpn_detail` d
INNER JOIN `lhkpn` p ON p.`id` = d.`id_lhkpn`
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'lhkpn' AND lt.`tahun` = CAST(p.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(d.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CASE WHEN TRIM(COALESCE(d.`jabatan`, '')) <> '' THEN CONCAT(TRIM(d.`nama`), ' (', TRIM(d.`jabatan`), ')') ELSE TRIM(d.`nama`) END USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(d.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.8 Laporan Tahunan
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(t.`created_at`, NOW()), COALESCE(t.`updated_at`, t.`created_at`, NOW())
FROM `tahunan` t
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'tahunan' AND lt.`tahun` = CAST(t.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(t.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.9 LKjIP (SAKIP)
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(t.`created_at`, NOW()), COALESCE(t.`updated_at`, t.`created_at`, NOW())
FROM `lkjip` t
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'lkjip' AND lt.`tahun` = CAST(t.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(t.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.10 Aset & Inventaris
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(t.`created_at`, NOW()), COALESCE(t.`updated_at`, t.`created_at`, NOW())
FROM `aset_inventaris` t
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'aset-inventaris' AND lt.`tahun` = CAST(t.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(t.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.11 LHKASN / LHK
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(t.`created_at`, NOW()), COALESCE(t.`updated_at`, t.`created_at`, NOW())
FROM `lhkasn` t
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'lhkasn' AND lt.`tahun` = CAST(t.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(t.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(TRIM(t.`nama`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- 5.12 Laporan Keuangan (Semesteran)
INSERT INTO `laporan_dokumen` (`id_laporan_tahun`, `nama`, `laporan`, `created_at`, `updated_at`)
SELECT lt.`id`,
       LEFT(CONVERT(CONCAT('Laporan Keuangan ', TRIM(t.`semester`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255),
       LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500),
       COALESCE(t.`created_at`, NOW()), COALESCE(t.`updated_at`, t.`created_at`, NOW())
FROM `keuangan` t
INNER JOIN `laporan_tahun` lt ON lt.`jenis_laporan` = 'keuangan' AND lt.`tahun` = CAST(t.`tahun` AS UNSIGNED)
WHERE TRIM(COALESCE(t.`laporan`, '')) <> ''
  AND NOT EXISTS (
    SELECT 1 FROM `laporan_dokumen` ld
    WHERE ld.`id_laporan_tahun` = lt.`id`
      AND ld.`nama` = LEFT(CONVERT(CONCAT('Laporan Keuangan ', TRIM(t.`semester`)) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 255)
      AND ld.`laporan` = LEFT(CONVERT(TRIM(t.`laporan`) USING utf8mb4) COLLATE utf8mb4_unicode_ci, 500)
  );

-- --------------------------------------------------------------------------
-- 6. Sinkronkan Tabel Tracking Migrasi CodeIgniter 4
-- --------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`version`, `class`, `group`, `namespace`, `time`, `batch`)
SELECT '2026-12-25-000001', 'App\\Database\\Migrations\\CreateInitialSipetaTables', 'default', 'App', UNIX_TIMESTAMP(), 1
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `version` = '2026-12-25-000001');

INSERT INTO `migrations` (`version`, `class`, `group`, `namespace`, `time`, `batch`)
SELECT '2026-12-25-000002', 'App\\Database\\Migrations\\AddPerformanceIndexesAndApiTables', 'default', 'App', UNIX_TIMESTAMP(), 1
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `version` = '2026-12-25-000002');

INSERT INTO `migrations` (`version`, `class`, `group`, `namespace`, `time`, `batch`)
SELECT '2026-12-25-000003', 'App\\Database\\Migrations\\UnifyReportsToYearlyDocumentModel', 'default', 'App', UNIX_TIMESTAMP(), 1
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `version` = '2026-12-25-000003');

COMMIT;
