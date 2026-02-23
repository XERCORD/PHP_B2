-- ============================================
-- Base de données - Application Cinéma MVC
-- ============================================

CREATE DATABASE IF NOT EXISTS cinema_reservation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinema_reservation;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    remember_token VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des films
CREATE TABLE IF NOT EXISTS films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    duree INT NOT NULL,
    image VARCHAR(500) NULL,
    date_sortie DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_date_sortie (date_sortie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des salles
CREATE TABLE IF NOT EXISTS salles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    capacite INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des séances
CREATE TABLE IF NOT EXISTS seances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    film_id INT NOT NULL,
    salle_id INT NOT NULL,
    date_heure DATETIME NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    places_disponibles INT NOT NULL,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE,
    INDEX idx_film (film_id),
    INDEX idx_date_heure (date_heure)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des réservations
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    seance_id INT NOT NULL,
    nombre_places INT NOT NULL,
    date_reservation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('confirmee', 'annulee') DEFAULT 'confirmee',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (seance_id) REFERENCES seances(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_seance (seance_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des places (bonus - choix précis de la place)
CREATE TABLE IF NOT EXISTS places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    salle_id INT NOT NULL,
    numero_rangee VARCHAR(10) NOT NULL,
    numero_place INT NOT NULL,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE,
    UNIQUE KEY unique_place (salle_id, numero_rangee, numero_place)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison réservation-places (bonus)
CREATE TABLE IF NOT EXISTS reservation_places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    place_id INT NOT NULL,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE CASCADE,
    UNIQUE KEY unique_reservation_place (reservation_id, place_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DONNÉES DE TEST
-- ============================================

-- Admin : admin@cinema.com / admin123
INSERT INTO users (email, password, nom, prenom, role) VALUES
('admin@cinema.com', '$2y$12$RXuXFiga2/d6GYW4SQsBmOn.EolRVXUNT3aAtiwOf0TabTk0MySfO', 'Dupont', 'Admin', 'admin');

-- Utilisateur test : user@cinema.com / user123
INSERT INTO users (email, password, nom, prenom, role) VALUES
('user@cinema.com', '$2y$12$RXuXFiga2/d6GYW4SQsBmOn.EolRVXUNT3aAtiwOf0TabTk0MySfO', 'Martin', 'Jean', 'user');

-- Salles
INSERT INTO salles (nom, capacite) VALUES
('Salle 1 - IMAX', 200),
('Salle 2 - Standard', 150),
('Salle 3 - VIP', 80),
('Salle 4 - Standard', 120);

-- Films
INSERT INTO films (titre, description, duree, date_sortie) VALUES
('Interstellar 2', 'La suite tant attendue du chef-d\'oeuvre de Christopher Nolan. Un nouveau voyage à travers l\'espace et le temps pour sauver l\'humanité.', 165, '2026-01-15'),
('La Grande Aventure', 'Une comédie familiale pleine de rebondissements qui séduira petits et grands. Partez à la découverte d\'un monde merveilleux.', 95, '2026-02-01'),
('Ombre et Lumière', 'Un thriller psychologique haletant. Rien n\'est ce qu\'il semble être dans ce film qui vous tiendra en haleine jusqu\'à la dernière seconde.', 118, '2026-01-20'),
('Le Dernier Samouraï 2', 'Épopée historique spectaculaire au coeur du Japon féodal. Une histoire de courage, d\'honneur et de sacrifice.', 142, '2026-02-05'),
('Rire et Compagnie', 'Le meilleur de l\'humour français réuni dans un film déjanté. Fous rires garantis !', 88, '2026-01-10');

-- Séances (toutes dans le futur)
INSERT INTO seances (film_id, salle_id, date_heure, prix, places_disponibles) VALUES
-- Interstellar 2
(1, 1, '2026-03-01 14:00:00', 14.50, 200),
(1, 1, '2026-03-01 18:00:00', 14.50, 200),
(1, 1, '2026-03-01 21:00:00', 14.50, 200),
(1, 2, '2026-03-02 17:00:00', 12.00, 150),
-- La Grande Aventure
(2, 2, '2026-03-01 14:30:00', 10.00, 150),
(2, 3, '2026-03-01 16:00:00', 15.00, 80),
(2, 2, '2026-03-02 14:30:00', 10.00, 150),
-- Ombre et Lumière
(3, 3, '2026-03-01 20:30:00', 13.00, 80),
(3, 4, '2026-03-02 21:00:00', 11.50, 120),
-- Le Dernier Samouraï 2
(4, 1, '2026-03-02 14:00:00', 14.50, 200),
(4, 1, '2026-03-02 20:30:00', 14.50, 200),
-- Rire et Compagnie
(5, 4, '2026-03-01 19:00:00', 10.00, 120),
(5, 4, '2026-03-02 19:00:00', 10.00, 120);
