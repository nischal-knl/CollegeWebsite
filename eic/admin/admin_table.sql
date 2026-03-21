CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(191) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `admin` (`email`, `password`)
VALUES ('admin@eic.edu.np', '$2y$10$dbFSlqdws4xCDQ9S37fphuU8CoyG6KhS.MqJbfYki2EV9.YBcKKxS')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);
