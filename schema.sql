-- Schéma de la base TunisieBooking
CREATE DATABASE IF NOT EXISTS tunisie_booking
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tunisie_booking;

CREATE TABLE IF NOT EXISTS reservations (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL,
  telephone     VARCHAR(30)  NOT NULL,
  destination   VARCHAR(100) NOT NULL,
  date_arrivee  DATE NOT NULL,
  date_depart   DATE NOT NULL,
  nb_personnes  TINYINT UNSIGNED NOT NULL,
  message       TEXT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
