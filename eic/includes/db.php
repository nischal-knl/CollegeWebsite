<?php
/**
 * Shared DB connection for public-site form submissions.
 */

if (!function_exists('eic_get_pdo')) {
    function eic_get_pdo(): PDO
    {
        static $pdo = null;

        if ($pdo instanceof PDO) {
            return $pdo;
        }

        $dsn = 'mysql:host=127.0.0.1;port=3306;dbname=eic;charset=utf8mb4';
        $pdo = new PDO($dsn, 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return $pdo;
    }
}

if (!function_exists('eic_ensure_submission_tables')) {
    function eic_ensure_submission_tables(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS `contact_messages` (
              `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
              `full_name` VARCHAR(120) NOT NULL,
              `phone` VARCHAR(20) NOT NULL,
              `email` VARCHAR(191) DEFAULT NULL,
              `subject` VARCHAR(120) DEFAULT NULL,
              `message` TEXT NOT NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_contact_created_at` (`created_at`),
              KEY `idx_contact_email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS `admission_inquiries` (
              `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
              `full_name` VARCHAR(120) NOT NULL,
              `phone` VARCHAR(20) NOT NULL,
              `email` VARCHAR(191) DEFAULT NULL,
              `program` VARCHAR(80) NOT NULL,
              `message` TEXT DEFAULT NULL,
              `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_inquiry_created_at` (`created_at`),
              KEY `idx_inquiry_program` (`program`),
              KEY `idx_inquiry_email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }
}

if (!function_exists('eic_form_db_error_message')) {
    function eic_form_db_error_message(Throwable $e): string
    {
        $isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
        if ($isLocal) {
            return 'Database error: ' . $e->getMessage();
        }
        return 'We could not submit your request right now. Please try again later.';
    }
}
