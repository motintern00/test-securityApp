-- ============================================================
-- Absensi Security GPA — Setup Database MySQL
-- Proyek: Security App (Laravel)
-- Jalankan di HeidiSQL setelah Laragon MySQL aktif
-- ============================================================

CREATE DATABASE IF NOT EXISTS `security_absensi`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `security_absensi`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel lama (urutan: child → parent)
DROP TABLE IF EXISTS `attendances`;
DROP TABLE IF EXISTS `employees`;
DROP TABLE IF EXISTS `office_locations`;
DROP TABLE IF EXISTS `shifts`;
DROP TABLE IF EXISTS `departments`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- TABEL LARAVEL (INFRASTRUKTUR)
-- Diperlukan karena SESSION_DRIVER, CACHE_STORE, QUEUE = database
-- ============================================================

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL BISNIS — ABSENSI SECURITY GPA
-- ============================================================

CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shifts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `duration_hours` tinyint unsigned NOT NULL DEFAULT 7,
  `tolerance_minutes` smallint unsigned NOT NULL DEFAULT 15,
  `early_checkin_minutes` smallint unsigned NOT NULL DEFAULT 30,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `employees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `shift_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `employee_code` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employees_department_id_foreign` (`department_id`),
  KEY `employees_shift_id_foreign` (`shift_id`),
  CONSTRAINT `employees_department_id_foreign`
    FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `employees_shift_id_foreign`
    FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `office_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `radius_meters` smallint unsigned NOT NULL DEFAULT 100,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `shift_id` bigint unsigned NOT NULL,
  `check_in_at` datetime NOT NULL,
  `attendance_date` date NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `distance_meters` decimal(8,2) NOT NULL,
  `photo_path` varchar(255) NOT NULL,
  `status` enum('on_time','late') NOT NULL DEFAULT 'on_time',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_employee_id_attendance_date_unique` (`employee_id`, `attendance_date`),
  KEY `attendances_shift_id_foreign` (`shift_id`),
  CONSTRAINT `attendances_employee_id_foreign`
    FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendances_shift_id_foreign`
    FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA DUMMY — MASTER (sesuai AttendanceSeeder.php)
-- ============================================================

INSERT INTO `departments` (`id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Security GPA', 1, NOW(), NOW());

INSERT INTO `shifts` (`id`, `name`, `start_time`, `duration_hours`, `tolerance_minutes`, `early_checkin_minutes`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Shift Pagi',  '07:00:00', 7, 15, 30, 1, NOW(), NOW()),
(2, 'Shift Siang', '14:00:00', 7, 15, 30, 1, NOW(), NOW()),
(3, 'Shift Malam', '21:00:00', 7, 15, 30, 1, NOW(), NOW());

INSERT INTO `employees` (`id`, `department_id`, `shift_id`, `name`, `employee_code`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Budi Santoso',  'SEC-001', 1, NOW(), NOW()),
(2, 1, 1, 'Ahmad Wijaya',  'SEC-002', 1, NOW(), NOW()),
(3, 1, 2, 'Rudi Hartono',  'SEC-003', 1, NOW(), NOW()),
(4, 1, 2, 'Eko Prasetyo',  'SEC-004', 1, NOW(), NOW()),
(5, 1, 3, 'Joko Susilo',   'SEC-005', 1, NOW(), NOW()),
(6, 1, 3, 'Agus Setiawan', 'SEC-006', 1, NOW(), NOW());

-- Koordinat default: Jakarta. Ubah ke lokasi Anda untuk testing GPS lokal.
INSERT INTO `office_locations` (`id`, `name`, `latitude`, `longitude`, `radius_meters`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Kantor GPA Security', -6.2087634, 106.8455990, 100, 1, NOW(), NOW());

-- ============================================================
-- DATA DUMMY — RIWAYAT ABSENSI (contoh, opsional)
-- photo_path dummy; foto riil dibuat saat absen via aplikasi
-- ============================================================

INSERT INTO `attendances` (
  `employee_id`, `shift_id`, `check_in_at`, `attendance_date`,
  `latitude`, `longitude`, `distance_meters`, `photo_path`, `status`, `notes`,
  `created_at`, `updated_at`
) VALUES
(
  1, 1,
  DATE_SUB(CURDATE(), INTERVAL 1 DAY) + INTERVAL 7 HOUR + INTERVAL 2 MINUTE,
  DATE_SUB(CURDATE(), INTERVAL 1 DAY),
  -6.2087634, 106.8455990, 12.50,
  'attendances/dummy/sec-001-kemarin.jpg',
  'on_time', 'Contoh absensi tepat waktu',
  NOW(), NOW()
),
(
  3, 2,
  DATE_SUB(CURDATE(), INTERVAL 2 DAY) + INTERVAL 14 HOUR + INTERVAL 10 MINUTE,
  DATE_SUB(CURDATE(), INTERVAL 2 DAY),
  -6.2087634, 106.8455990, 28.75,
  'attendances/dummy/sec-003-kemarin.jpg',
  'late', 'Contoh absensi terlambat',
  NOW(), NOW()
);

-- Catat migrasi Laravel agar artisan tidak bentrok
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_06_22_000001_create_departments_table', 1),
('2026_06_22_000002_create_shifts_table', 1),
('2026_06_22_000003_create_employees_table', 1),
('2026_06_22_000004_create_office_locations_table', 1),
('2026_06_22_000005_create_attendances_table', 1);

-- ============================================================
-- VERIFIKASI
-- ============================================================

SELECT 'departments'      AS tabel, COUNT(*) AS jumlah FROM departments
UNION ALL SELECT 'shifts',           COUNT(*) FROM shifts
UNION ALL SELECT 'employees',        COUNT(*) FROM employees
UNION ALL SELECT 'office_locations', COUNT(*) FROM office_locations
UNION ALL SELECT 'attendances',      COUNT(*) FROM attendances;
