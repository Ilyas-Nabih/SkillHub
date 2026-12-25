CREATE DATABASE IF NOT EXISTS skillhub_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE skillhub_db;

CREATE TABLE IF NOT EXISTS formations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('Developpement Web', 'Design', 'Marketing Digital', 'Data', 'Management') NOT NULL,
    formateur VARCHAR(50) NOT NULL,
    niveau ENUM('Debutant', 'Intermediaire', 'Avance') NOT NULL,
    duree_heures INT UNSIGNED NOT NULL,
    prix_DH DECIMAL(10, 2) UNSIGNED NOT NULL DEFAULT 0.00,
    date_debut DATE NOT NULL,
    places INT UNSIGNED NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    statut ENUM('Disponible', 'Complet', 'Annule') NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);