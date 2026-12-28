-- For a database created before 2026-12-28. New ones get this from the seed.
--
-- Unique emails: this stops with "Duplicate entry" and changes nothing while two
-- accounts share an email. To find them first:
--   SELECT email, COUNT(*) FROM login GROUP BY email HAVING COUNT(*) > 1;
--
-- To undo: remove the index login_email_unique and the table login_attempts.

ALTER TABLE `login` ADD UNIQUE KEY `login_email_unique` (`email`);

CREATE TABLE IF NOT EXISTS `login_attempts` (
  `email_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL COMMENT 'SHA-256 of the email',
  `attempts` tinyint unsigned NOT NULL,
  `last_attempt_at` datetime NOT NULL COMMENT 'UTC',
  PRIMARY KEY (`email_hash`),
  KEY `login_attempts_last_attempt_at_index` (`last_attempt_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
