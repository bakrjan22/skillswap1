CREATE DATABASE IF NOT EXISTS skillswap;
USE skillswap;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('membre', 'administrateur') NOT NULL DEFAULT 'membre',
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE)
);

CREATE TABLE IF NOT EXISTS ateliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    date_heure DATETIME NOT NULL,
    lieu VARCHAR(255) NOT NULL,
    places INT NOT NULL CHECK (places > 0),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    animateur_id INT NOT NULL,
    CONSTRAINT fk_ateliers_utilisateurs FOREIGN KEY (animateur_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL UNIQUE,
    domaine VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS ateliers_competences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    competence_id INT NOT NULL,
    atelier_id INT NOT NULL,
    CONSTRAINT fk_ateliers_competences_competences FOREIGN KEY (competence_id) REFERENCES competences(id) ON DELETE CASCADE,
    CONSTRAINT fk_ateliers_competences_ateliers FOREIGN KEY (atelier_id) REFERENCES ateliers(id) ON DELETE CASCADE
);