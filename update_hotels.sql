-- Mise à jour : table hotels + liaison dans reservations
USE tunisie_booking;

CREATE TABLE IF NOT EXISTS hotels (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(120) NOT NULL,
  ville         VARCHAR(100) NOT NULL,
  etoiles       TINYINT UNSIGNED NOT NULL DEFAULT 3,
  prix_nuit     DECIMAL(8,2) NOT NULL,
  description   VARCHAR(255) NOT NULL,
  emoji         VARCHAR(8) NOT NULL DEFAULT '🏨',
  couleur       VARCHAR(7) NOT NULL DEFAULT '#0d6efd'
) ENGINE=InnoDB;

INSERT INTO hotels (nom, ville, etoiles, prix_nuit, description, emoji, couleur) VALUES
('Royal Medina',        'Tunis',    5, 320.00, 'Palace en pleine médina, spa et patio andalou.',          '🕌', '#0d6efd'),
('Les Orangers Beach',  'Hammamet', 4, 210.00, 'Resort les pieds dans l\'eau, jardins d\'orangers.',       '🍊', '#198754'),
('Sahara Palace',       'Tozeur',   4, 185.00, 'Architecture berbère au bord du désert, piscine oasis.',   '🐪', '#fd7e14'),
('Dar Djerba',          'Djerba',   3, 120.00, 'Maison d\'hôtes typique, à 5 min des plages de sable fin.','🏝️', '#20c997'),
('Marina Cap Monastir', 'Monastir', 4, 165.00, 'Vue sur la marina, idéal familles et plongée.',            '⛵', '#6f42c1'),
('Sousse Pearl',        'Sousse',   5, 260.00, 'Hôtel de luxe face à la plage Boujaafar, rooftop.',        '🌊', '#dc3545');

ALTER TABLE reservations
  ADD COLUMN hotel_id INT UNSIGNED NULL AFTER destination,
  ADD CONSTRAINT fk_res_hotel FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE SET NULL;
