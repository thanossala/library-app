-- =====================================================================
-- CN5006 - Δημοτική Βιβλιοθήκη - Βάση δεδομένων library_db
-- Εισαγωγή: phpMyAdmin -> Import (δημιουργεί τη βάση και τους πίνακες)
-- Ο σχεδιασμός ακολουθεί το Helpdesk του μαθήματος: πίνακες με id,
-- ξένα κλειδιά, lookup table καταστάσεων και password ως hash.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS `library_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `library_db`;
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `reservation_states`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
SET FOREIGN_KEY_CHECKS = 1;

-- Ρόλοι: 1 = μέλος, 2 = βιβλιοθηκονόμος
CREATE TABLE `roles` (
  `id`   TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `roles` (`id`, `name`) VALUES (1, 'member'), (2, 'librarian');

-- Χρήστες: το password αποθηκεύεται ΜΟΝΟ ως hash (password_hash)
CREATE TABLE `users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id`       TINYINT UNSIGNED NOT NULL,
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Βιβλία: κάθε εγγραφή είναι ΕΝΑ αντίτυπο
CREATE TABLE `books` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(200) NOT NULL,
  `author`     VARCHAR(120) NOT NULL,
  `category`   VARCHAR(60)  DEFAULT NULL,
  `pub_year`   SMALLINT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_books_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Lookup table καταστάσεων κράτησης (όπως το ticket_states του μαθήματος)
CREATE TABLE `reservation_states` (
  `code`        VARCHAR(12)  NOT NULL,
  `label`       VARCHAR(70)  NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `reservation_states` (`code`, `label`, `description`) VALUES
  ('active',    'Ενεργή',           'Το βιβλίο είναι κρατημένο και περιμένει παραλαβή.'),
  ('cancelled', 'Ακυρώθηκε',        'Το μέλος ακύρωσε την κράτηση.'),
  ('fulfilled', 'Έγινε δανεισμός',  'Ο βιβλιοθηκονόμος κατέγραψε δανεισμό από αυτή την κράτηση.');

-- Κρατήσεις
CREATE TABLE `reservations` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id`    INT UNSIGNED NOT NULL,
  `user_id`    INT UNSIGNED NOT NULL,
  `state_code` VARCHAR(12)  NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_res_book` (`book_id`),
  KEY `idx_res_user` (`user_id`),
  CONSTRAINT `fk_res_book`  FOREIGN KEY (`book_id`)    REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_user`  FOREIGN KEY (`user_id`)    REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_state` FOREIGN KEY (`state_code`) REFERENCES `reservation_states` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Δανεισμοί: return_date = NULL σημαίνει ότι το βιβλίο δεν έχει επιστραφεί
CREATE TABLE `loans` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id`        INT UNSIGNED NOT NULL,
  `user_id`        INT UNSIGNED NOT NULL,
  `reservation_id` INT UNSIGNED DEFAULT NULL,
  `loan_date`      DATE NOT NULL,
  `due_date`       DATE NOT NULL,
  `return_date`    DATE DEFAULT NULL,
  `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_loans_book` (`book_id`),
  KEY `idx_loans_user` (`user_id`),
  CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_loans_res`  FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Δείγμα βιβλίων για δοκιμές
INSERT INTO `books` (`title`, `author`, `category`, `pub_year`) VALUES
  ('Ο Φόνος του Ρότζερ Άκροϋντ', 'Άγκαθα Κρίστι', 'Αστυνομικό', 1926),
  ('1984', 'Τζορτζ Όργουελ', 'Δυστοπία', 1949),
  ('Ο Μικρός Πρίγκιπας', 'Αντουάν ντε Σαιν-Εξυπερύ', 'Παραμύθι', 1943),
  ('Ζορμπάς', 'Νίκος Καζαντζάκης', 'Μυθιστόρημα', 1946),
  ('Το Όνομα του Ρόδου', 'Ουμπέρτο Έκο', 'Ιστορικό', 1980),
  ('Clean Code', 'Robert C. Martin', 'Πληροφορική', 2008),
  ('Η Μεγάλη Χίμαιρα', 'Καρκαβίτσας', 'Μυθιστόρημα', 1901),
  ('Sapiens', 'Yuval Noah Harari', 'Ιστορία', 2011);
